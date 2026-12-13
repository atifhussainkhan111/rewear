<?php

require __DIR__ . '/includes/bootstrap.php';
verify_post();
$action = field('action');

try {

    if ($action === 'logout') {
        $_SESSION = [];
        session_regenerate_id(true);
        flash('You have signed out.');
        go('index.php');
    }

    if ($action === 'register') {
        $name = field('name');
        $email = strtolower(field('email'));
        $password = (string)($_POST['password'] ?? '');
        if (!$name || strlen($name) > 100 || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 150 || strlen($password) < 8 || strlen($password) > 72 || $password !== ($_POST['confirm'] ?? '')) fail('Check your name, email and matching passwords (8–72 bytes).', 'register.php');
        if (one('SELECT user_id FROM users WHERE email=?', [$email])) fail('This email is already registered.', 'register.php');
        $applyAdmin = field('account_type') === 'admin';
        try {
            db()->beginTransaction();
            run('INSERT INTO users(full_name,email,password) VALUES(?,?,?)', [$name, $email, password_hash($password, PASSWORD_DEFAULT)]);
            $newId = (int) db()->lastInsertId();
            if ($applyAdmin) {
                run('INSERT INTO admin_applications(user_id) VALUES(?)', [$newId]);
            }
            db()->commit();
        } catch (PDOException $ex) {
            if (db()->inTransaction()) db()->rollBack();
            fail('Account could not be created. Please try another email.', 'register.php');
        }
        session_regenerate_id(true);
        $_SESSION['user_id'] = $newId;
        unset($_SESSION['csrf']);
        flash($applyAdmin ? 'Your administrator application is pending main administrator approval. You may use your customer account meanwhile.' : 'Welcome to ReWear, ' . $name . '!');
        go(field('next') === 'sell' ? 'sell.php' : 'dashboard.php');
    }

    if ($action === 'login') {
        $admin = field('admin') === '1';
        $url = $admin ? 'admin-login.php' : 'login.php';
        if (field('next') === 'item') {
            $url .= '?next=item&id=' . (int) field('id');
        } elseif (field('next') === 'sell') {
            $url .= '?next=sell';
        }
        if (($_SESSION['login_block_until'] ?? 0) > time()) fail('Too many sign-in attempts. Try again in one minute.', $url);
        $u = one('SELECT * FROM users WHERE email=? AND active=1', [strtolower(field('email'))]);
        if (!$u || !password_verify((string)($_POST['password'] ?? ''), $u['password']) || ($admin && $u['role'] !== 'admin')) {
            $_SESSION['login_failures'] = ($_SESSION['login_failures'] ?? 0) + 1;
            if ($_SESSION['login_failures'] >= 5) {
                $_SESSION['login_block_until'] = time() + 60;
                $_SESSION['login_failures'] = 0;
            }
            fail('Invalid sign-in details or account not authorized.', $url);
        }
        unset($_SESSION['login_failures'], $_SESSION['login_block_until']);
        session_regenerate_id(true);
        $_SESSION['user_id'] = $u['user_id'];
        unset($_SESSION['csrf']);
        flash('Welcome back, ' . $u['full_name'] . '.');
        if ($admin || $u['role'] === 'admin') {
            go('admin.php');
        }
        if (field('next') === 'item') {
            go('item.php?id=' . (int) field('id'));
        }
        go(field('next') === 'sell' ? 'sell.php' : 'dashboard.php');
    }

    if ($action === 'contact') {
        $name = field('name');
        $email = field('email');
        $subject = field('subject');
        $message = field('message');
        if (!$name || strlen($name) > 100 || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 150 || !$subject || strlen($subject) > 150 || !$message || strlen($message) > 2000) fail('Please complete the form correctly.', 'contact.php');
        run('INSERT INTO contact_messages(full_name,email,subject,message) VALUES(?,?,?,?)', [$name, $email, $subject, $message]);
        flash('Your message has been saved for the ReWear team.');
        go('contact.php');
    }
    $u = require_user();
    $uid = (int) $u['user_id'];
    $id = (int) field('id');

    if ($action === 'change_password') {
        $current = (string) ($_POST['current_password'] ?? '');
        $new = (string) ($_POST['new_password'] ?? '');
        $confirm = (string) ($_POST['confirm'] ?? '');
        $record = one('SELECT password FROM users WHERE user_id=?', [$uid]);
        if (!$record || !password_verify($current, $record['password'])) {
            fail('Your current password is incorrect.', 'account.php');
        }
        if (strlen($new) < 8 || strlen($new) > 72 || $new !== $confirm) {
            fail('Use matching passwords of 8–72 bytes.', 'account.php');
        }
        run('UPDATE users SET password=? WHERE user_id=?', [password_hash($new, PASSWORD_DEFAULT), $uid]);
        session_regenerate_id(true);
        unset($_SESSION['csrf']);
        flash('Your password has been changed.');
        go('account.php');
    }

    if ($action === 'save_listing') {
        $back = 'sell.php' . ($id ? '?id=' . $id : '');
        $old = $id ? listing($id) : null;
        if ($id && (!$old || $old['seller_id'] != $uid)) fail('You cannot edit this listing.', 'dashboard.php');
        if ($old && $old['availability'] !== 'Available') fail('Make the item available before editing it.', 'dashboard.php');
        $name = field('name');
        $desc = field('description');
        $cat = (int) field('category');
        $type = field('type');
        $size = field('size');
        $condition = field('condition');
        $price = field('price');
        if (!$name || strlen($name) > 150 || !$desc || strlen($desc) > 2000 || !one('SELECT category_id FROM categories WHERE category_id=? AND name IN (\'Fancy\',\'Formal\',\'Casual\')', [$cat]) || !in_array($type, ['Sale', 'Rent', 'Exchange'], true) || !in_array($size, ['XS', 'Small', 'Medium', 'Large', 'XL', 'One size'], true) || !in_array($condition, ['Like new', 'Good', 'Fair'], true) || !is_numeric($price) || $price < 0 || $price > 99999999 || ($type !== 'Exchange' && $price <= 0)) fail('Check all item details. Sale and rental prices must be greater than zero.', $back);
        if ($id && one("SELECT request_id FROM item_requests WHERE (listing_id=? OR offered_listing_id=?) AND request_status='Pending'", [$id, $id])) fail('Resolve pending requests before editing this piece.', 'dashboard.php');
        try {
            $photo = save_photo();
        } catch (Exception $ex) {
            fail($ex->getMessage(), $back);
        }
        $photo = $photo ?: ($old['photo'] ?? '');
        if ($photo === '') {
            fail('Please upload a photo of your clothing.', $back);
        }
        $price = $type === 'Exchange' ? 0 : $price;
        if ($id) run("UPDATE listings SET category_id=?,item_name=?,description=?,listing_type=?,item_size=?,item_condition=?,price=?,photo=?,moderation='Pending' WHERE listing_id=? AND seller_id=?", [$cat, $name, $desc, $type, $size, $condition, $price, $photo, $id, $uid]);
        else run('INSERT INTO listings(seller_id,category_id,item_name,description,listing_type,item_size,item_condition,price,photo) VALUES(?,?,?,?,?,?,?,?,?)', [$uid, $cat, $name, $desc, $type, $size, $condition, $price, $photo]);
        flash('Listing submitted. It will appear in the wardrobe after admin approval.');
        go('dashboard.php');
    }

    if ($action === 'availability') {
        $item = listing($id);
        $value = field('value');
        if (!$item || $item['seller_id'] != $uid || !in_array($value, ['Available', 'Unavailable'], true) || $item['availability'] === 'Sold Out') fail('This listing cannot be changed.', 'dashboard.php');
        if ($value === 'Available' && $item['listing_type'] !== 'Rent' && one("SELECT request_id FROM item_requests WHERE (listing_id=? OR offered_listing_id=?) AND request_status='Accepted'", [$id, $id])) fail('A completed sale or exchange cannot be relisted.', 'dashboard.php');
        db()->beginTransaction();
        run('UPDATE listings SET availability=? WHERE listing_id=? AND seller_id=?', [$value, $id, $uid]);
        if ($value === 'Unavailable') run("UPDATE item_requests SET request_status='Rejected' WHERE (listing_id=? OR offered_listing_id=?) AND request_status='Pending'", [$id, $id]);
        db()->commit();
        flash('Availability updated.');
        go('dashboard.php');
    }

    if ($action === 'request') {
        $back = 'item.php?id=' . $id;
        $note = field('note');
        $offer = (int) field('offer');
        if (strlen($note) > 500) fail('Keep the note under 500 characters.', $back);
        db()->beginTransaction();
        $item = one('SELECT l.*,u.active FROM listings l JOIN users u ON u.user_id=l.seller_id WHERE l.listing_id=? FOR UPDATE', [$id]);
        if (!$item || $item['seller_id'] == $uid || $item['moderation'] !== 'Approved' || $item['availability'] !== 'Available' || !$item['active']) {
            db()->rollBack();
            fail('This item cannot be requested.', $back);
        }
        if (one("SELECT request_id FROM item_requests WHERE listing_id=? AND requester_id=? AND request_status='Pending'", [$id, $uid])) {
            db()->rollBack();
            fail('You already have a pending request.', $back);
        }
        if ($item['listing_type'] === 'Exchange') {
            $o = one("SELECT listing_id FROM listings WHERE listing_id=? AND seller_id=? AND listing_type='Exchange' AND moderation='Approved' AND availability='Available' FOR UPDATE", [$offer, $uid]);
            if (!$o) {
                db()->rollBack();
                fail('Choose an available, approved exchange listing you own.', $back);
            }
        } else $offer = null;
        run('INSERT INTO item_requests(listing_id,requester_id,request_type,offered_listing_id,note) VALUES(?,?,?,?,?)', [$id, $uid, $item['listing_type'], $offer, $note]);
        db()->commit();
        flash('Request sent to the owner.');
        go('requests.php');
    }

    if ($action === 'request_status') {
        $status = field('value');
        db()->beginTransaction();
        $r = one('SELECT r.*,l.seller_id,l.availability,l.moderation,u.active AS requester_active FROM item_requests r JOIN listings l ON l.listing_id=r.listing_id JOIN users u ON u.user_id=r.requester_id WHERE r.request_id=? FOR UPDATE', [$id]);
        if (!$r || $r['request_status'] !== 'Pending' || !(($r['seller_id'] == $uid && in_array($status, ['Accepted', 'Rejected'], true)) || ($r['requester_id'] == $uid && $status === 'Cancelled'))) {
            db()->rollBack();
            fail('Request cannot be changed.', 'requests.php');
        }
        if ($status === 'Accepted') {
            if ($r['availability'] !== 'Available' || $r['moderation'] !== 'Approved' || !$r['requester_active']) {
                db()->rollBack();
                fail('The item or requester is no longer available.', 'requests.php');
            }
            if ($r['request_type'] === 'Exchange') {
                $o = one("SELECT listing_id FROM listings WHERE listing_id=? AND seller_id=? AND listing_type='Exchange' AND availability='Available' AND moderation='Approved' FOR UPDATE", [$r['offered_listing_id'], $r['requester_id']]);
                if (!$o) {
                    db()->rollBack();
                    fail('The offered exchange item is no longer available.', 'requests.php');
                }
                run("UPDATE listings SET availability='Sold Out' WHERE listing_id=?", [$r['offered_listing_id']]);
                run("UPDATE item_requests SET request_status='Rejected' WHERE (listing_id=? OR offered_listing_id=?) AND request_id<>? AND request_status='Pending'", [$r['offered_listing_id'], $r['offered_listing_id'], $id]);
            }
            run('UPDATE listings SET availability=? WHERE listing_id=?', [$r['request_type'] === 'Rent' ? 'Unavailable' : 'Sold Out', $r['listing_id']]);
            run("UPDATE item_requests SET request_status='Rejected' WHERE (listing_id=? OR offered_listing_id=?) AND request_id<>? AND request_status='Pending'", [$r['listing_id'], $r['listing_id'], $id]);
        }
        run('UPDATE item_requests SET request_status=? WHERE request_id=?', [$status, $id]);
        db()->commit();
        flash('Request ' . $status . '.');
        go('requests.php');
    }

    if ($action === 'report') {
        $item = listing($id);
        $reason = field('reason');
        if (!$item || $item['seller_id'] == $uid || $item['moderation'] !== 'Approved' || !$reason || strlen($reason) > 500) fail('Enter a valid report.', 'browse.php');
        run('INSERT INTO reports(reporter_id,listing_id,reason) VALUES(?,?,?)', [$uid, $id, $reason]);
        flash('Report submitted for administrator review.');
        go('item.php?id=' . $id);
    }

    if ($action === 'message') {
        $other = (int) field('with');
        $message = field('message');
        $item = listing($id);
        $back = 'messages.php?item=' . $id . '&with=' . $other;
        if (!$item || $other === $uid || !one('SELECT user_id FROM users WHERE user_id=? AND active=1', [$other]) || !$message || strlen($message) > 1000 || ($item['seller_id'] != $uid && $item['seller_id'] != $other)) fail('Message could not be sent.', 'messages.php');
        $customer = $item['seller_id'] == $uid ? $other : $uid;
        $existing = one('SELECT message_id FROM messages WHERE listing_id=? AND ((sender_id=? AND receiver_id=?) OR (sender_id=? AND receiver_id=?))', [$id, $uid, $other, $other, $uid]);
        $request = one('SELECT request_id FROM item_requests WHERE listing_id=? AND requester_id=?', [$id, $customer]);
        if (!$existing && !$request && ($item['seller_id'] == $uid || $item['moderation'] !== 'Approved')) {
            fail('Start a conversation from an approved item, or reply to an interested user.', 'messages.php');
        }
        run('INSERT INTO messages(sender_id,receiver_id,listing_id,message) VALUES(?,?,?,?)', [$uid, $other, $id, $message]);
        go($back);
    }
    if (strpos($action, 'admin_') === 0) {
        require_admin();
        $value = field('value');
        if ($action === 'admin_listing' && in_array($value, ['Approved', 'Rejected'], true)) {
            db()->beginTransaction();
            run('UPDATE listings SET moderation=? WHERE listing_id=?', [$value, $id]);
            if ($value === 'Rejected') run("UPDATE item_requests SET request_status='Rejected' WHERE (listing_id=? OR offered_listing_id=?) AND request_status='Pending'", [$id, $id]);
            db()->commit();
        } elseif ($action === 'admin_user' && in_array($value, ['0', '1'], true)) {
            db()->beginTransaction();
            run("UPDATE users SET active=? WHERE user_id=? AND role='user'", [(int) $value, $id]);
            if ($value === '0') run("UPDATE item_requests r JOIN listings l ON l.listing_id=r.listing_id SET r.request_status='Rejected' WHERE (r.requester_id=? OR l.seller_id=?) AND r.request_status='Pending'", [$id, $id]);
            db()->commit();
        } elseif ($action === 'admin_report' && in_array($value, ['Pending', 'Reviewed', 'Resolved'], true) && strlen(field('note')) <= 500) {
            run('UPDATE reports SET status=?,admin_note=? WHERE report_id=?', [$value, field('note'), $id]);
        } elseif ($action === 'admin_application' && in_array($value, ['Approved', 'Rejected'], true)) {
            if (!is_main_admin($u)) fail('Only the main administrator can review applications.', 'admin.php');
            db()->beginTransaction();
            $application = one("SELECT a.user_id FROM admin_applications a JOIN users u ON u.user_id=a.user_id WHERE a.user_id=? AND a.status='Pending' AND u.role='user' AND u.active=1 FOR UPDATE", [$id]);
            if (!$application) {
                db()->rollBack();
                fail('Application is no longer eligible for review.', 'admin.php#applications');
            }
            if ($value === 'Approved') {
                run("UPDATE users SET role='admin' WHERE user_id=?", [$id]);
            }
            run('UPDATE admin_applications SET status=?,reviewed_at=NOW(),reviewed_by=? WHERE user_id=?', [$value,$uid,$id]);
            db()->commit();
        } else fail('Invalid administrative action.', 'admin.php');
        flash('Admin changes saved.');
        go($action === 'admin_listing' ? 'admin.php#listings' : 'admin.php');
    }
    http_response_code(400);
    echo 'Unknown action.';
} catch (PDOException $error) {
    if (db()->inTransaction()) {
        db()->rollBack();
    }
    error_log('REWEAR database operation failed: ' . $error->getCode());
    flash('The operation could not be saved. Please try again.', 'error');
    go('index.php');
}

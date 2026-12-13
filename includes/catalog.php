<?php

const CATALOG = "SELECT l.*,c.name AS category,u.full_name AS seller FROM listings l JOIN categories c ON c.category_id=l.category_id JOIN users u ON u.user_id=l.seller_id WHERE l.moderation='Approved' AND l.availability='Available' AND u.active=1 AND " . COLLECTION_FILTER;

<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Product Studio</title><link rel="stylesheet" href="css/style.css">
</head>
<body><?php if(!Auth::check()):?><main class="auth-page"><section class="auth-card"><div class="auth-brand">Product Studio</div><?php if(!empty($_SESSION['flash'])):?><div class="flash"><?=h($_SESSION['flash'])?></div><?php unset($_SESSION['flash']);endif;?><?=$content?></section></main><?php else:?><div class="shell">
<aside class="sidebar">
<a class="brand" href="index.php?r=products"><span class="brand-mark">P</span><span>Product Studio</span></a>
<nav>
<a class="<?=($_GET['r']??'products')==='products'?'active':''?>" href="index.php?r=products"><span class="nav-icon">P</span> Products</a>
<a class="<?=($_GET['r']??'')==='categories'?'active':''?>" href="index.php?r=categories"><span class="nav-icon">C</span> Categories</a>
<a href="index.php?r=user">Profile</a><a href="index.php?r=user&a=password">Change password</a><form method="post" action="index.php?r=auth&a=logout" class="logout-form"><input type="hidden" name="csrf" value="<?=h($_SESSION['csrf'])?>"><button type="submit">Sign out</button></form></nav>
</aside>
<main class="main"><header><h1>Inventory</h1><span><?=h($_SESSION['username'])?></span></header>
<?php if(!empty($_SESSION['flash'])):?><div class="flash"><?=h($_SESSION['flash'])?></div><?php unset($_SESSION['flash']);endif;?>
<?=$content?>
</main></div><?php endif;?></body></html>
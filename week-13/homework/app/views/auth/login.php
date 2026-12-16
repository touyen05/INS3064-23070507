<h1>Sign in</h1>
<?php if($error):?><div class="error"><?=h($error)?></div><?php endif;?>
<form method="post" class="account-form"><input type="hidden" name="csrf" value="<?=h($_SESSION['csrf'])?>"><label>Username or email<input name="identity" value="<?=h($identity)?>" required autocomplete="username"></label><label>Password<input type="password" name="password" required autocomplete="current-password"></label><label class="remember"><input type="checkbox" name="remember"> Remember me</label><button class="btn primary" type="submit">Sign in</button></form>
<p class="account-link">New account? <a href="index.php?r=auth&a=register">Register</a></p>

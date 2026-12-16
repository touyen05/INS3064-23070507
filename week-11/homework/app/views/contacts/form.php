<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title><?=e($title)?></title><link rel="stylesheet" href="css/style.css"></head><body><div class="container"><header><h1><?=e($title)?></h1></header><div class="card form-card">
<?php foreach($errors as $error): ?><div class="flash error"><?=e($error)?></div><?php endforeach; ?>
<form method="post" action="?action=<?=e($action)?>">
<label>Name *</label><input name="name" required maxlength="100" value="<?=e($contact['name'])?>">
<label>Email *</label><input type="email" name="email" required maxlength="150" value="<?=e($contact['email'])?>">
<label>Phone</label><input name="phone" maxlength="20" value="<?=e($contact['phone'])?>">
<label>Group</label><select name="group_name"><?php foreach($groups as $g): ?><option value="<?=e($g)?>" <?=$contact['group_name']===$g?'selected':''?>><?=e($g)?></option><?php endforeach; ?></select>
<label>Notes</label><textarea name="notes" rows="4"><?=e($contact['notes'])?></textarea>
<div class="form-actions"><a class="btn btn-light" href="index.php">Cancel</a><button class="btn" type="submit"><?=$title==='Add New Contact'?'Save Contact':'Update Contact'?></button></div></form></div></div></body></html>

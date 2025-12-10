<form action="/complex/edit/<?=$complex['id']?>" method="post">
    <input type="text" placeholder="name" name="name" value="<?=$complex['name']?>">
    <input type="text" placeholder="address" name="address" value="<?=$complex['address']?>">
    <input type="text" placeholder="coordinates" name="coordinates" value="<?=$complex['coordinates']?>">
    <input type="submit">
</form>
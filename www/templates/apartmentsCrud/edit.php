<form action="/apartments/edit/<?=$apartments['id']?>" method="post">
    <input type="text" placeholder="Количество комнат" name="roomCount" value="<?=$apartments['room_count']?>">
    <input type="number" placeholder="Этаж" name="floor" value="<?=$apartments['floor']?>">
    <input type="number" placeholder="Цена" name="price" value="<?=$apartments['price']?>">
    <input type="file" placeholder="" name="img" value="<?=$apartments['img']?>">
    <input type="submit">
</form>
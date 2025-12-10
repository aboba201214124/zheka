<form action="/apartments/edit/<?=$apartment['id']?>" method="post" enctype="multipart/form-data">
    <input type="text" placeholder="Количество комнат" name="roomCount" value="<?=$apartment['room_count']?>">
    <input type="number" placeholder="Этаж" name="floor" value="<?=$apartment['floor']?>">
    <input type="number" placeholder="Цена" name="price" value="<?=$apartment['price']?>">
    <input type="file" placeholder="" name="img">
    <select name="build_id" id="">
        <?php foreach($builds as $build):?>
            <option value="<?=$build['id']?>"><?=$build['name']?></option>
        <?php endforeach;?>
    </select>
    <input type="submit">
</form>
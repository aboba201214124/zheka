<form action="/apartments/create" method="post" enctype="multipart/form-data">
    <input type="text" placeholder="Количество комнат" name="roomCount">
    <input type="number" placeholder="Этаж" name="floor">
    <input type="number" placeholder="Цена" name="price">
    <input type="file" placeholder="" name="img">
    <select name="build_id" id="">
        <?php foreach($builds as $build):?>
            <option value="<?=$build['id']?>"><?=$build['name']?></option>
        <?php endforeach;?>
    </select>
    <input type="submit">
</form>
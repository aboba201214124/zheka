<form action="/builds/edit/<?=$builds['id']?>" method="post">
    <input type="text" placeholder="Название" name="name" value="<?=$builds['name']?>">
    <input type="text" placeholder="Количество этажей" name="floorCounts" value="<?=$builds['floor_count']?>">
    <input type="text" placeholder="день сдачи" name="datePass" value="<?=$builds['date_pass']?>">
    <select name="complexId" id="">
        <?php foreach($complexs as $complex):?>
            <option value="<?=$complex['id']?>"><?=$complex['name']?></option>
        <?php endforeach?>
    </select>
    <input type="submit">
</form>
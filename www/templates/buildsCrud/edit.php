<form action="/builds/edit/<?=$builds['id']?>" method="post">
    <input type="text" placeholder="Название" name="name" value="<?=$builds['name']?>">
    <input type="text" placeholder="Количество этажей" name="floorCounts" value="<?=$builds['floor_counts']?>">
    <input type="text" placeholder="день сдачи" name="datePass" value="<?=$builds['date_pass']?>">
    <input type="submit">
</form>
<form action="/builds/create" method="post">
    <input type="text" placeholder="Название" name="name">
    <input type="number" placeholder="Количество этажей" name="floorCounts">
    <input type="date" placeholder="день сдачи" name="datePass">
    <label for="">Жк</label>
    <select name="complexId" id="">
        <?php foreach($complexs as $complex):?>
        <option value="<?=$complex['id']?>"><?=$complex['name']?></option>
        <?php endforeach?>
    </select>
    <input type="submit">
</form>

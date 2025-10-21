<?php

require_once 'header.php';

?>


<div class="container" style ="max-width: 600px; margin: 2rem auto; background: white; padding: 2rem; border-radius: 8px;">
    <h1>Otobüs Arama</h1>
    <form class="search-form" action="/trips.php" methot="GET">
        <div class = "form-group">
            <label for = "departure">Kalkış Yeri</label>
            <input type ="text" id = "departure" name ="departure_city" placeholder = "Örn: Ankara">
</div>
<div class = "form-group">
    <label for = "destination">Varış Yeri</label>
    <input type = "text" id = "destination" name = "destination_city" placeholder = "Örn: Giresun">
</div>
<button type ="submit">Seferleri Ara</button>
</form>
</div>


<?php

require_once 'footer.php';

?>
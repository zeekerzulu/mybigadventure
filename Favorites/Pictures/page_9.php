<center>
<p>
<?php
	include 'titlemap.php';
	$picarray = array("5212","5213","5214","5215","5216","5217","5218","5219","5219_1","5220","5221","5222","5223","5223_1","5224","5225","5226","5227","5228","5228_1","5229","5230","5231","5232","5233","5234","5234_1","5234_2","5235","5237","5238","5239","5240","5240_1","5240_2","5240_3","5241");
	$arraylen = count($picarray);
	for ($index = 0; $index < $arraylen; $index++) {
		echo "<a href='index.php?action=Pics&name=Favorites/Pictures/" . $picarray[$index] . ".JPG&storylink=" . $titlemap[$picarray[$index]][1] . "#Ref1'><img src=Pics/Favorites/Pictures/Small/" . $picarray[$index] . ".jpg  alt='" . $titlemap[$picarray[$index]][2] . "'></a>" . Chr(10);
	}
?>
<p>
<hr><span class='PgPrev'><a href="index.php?action=FavoritePictures&page=8" title="Prev Page"><<<</a></span>&nbsp;&nbsp;
<b>Page</b>
<span class='PgNums'>
<a href="index.php?action=FavoritePictures&page=1">1</a>
<a href="index.php?action=FavoritePictures&page=2">2</a>
<a href="index.php?action=FavoritePictures&page=3">3</a>
<a href="index.php?action=FavoritePictures&page=4">4</a>
<a href="index.php?action=FavoritePictures&page=5">5</a>
<a href="index.php?action=FavoritePictures&page=6">6</a>
<a href="index.php?action=FavoritePictures&page=7">7</a>
<a href="index.php?action=FavoritePictures&page=8">8</a>
<b>9</b>
<a href="index.php?action=FavoritePictures&page=10">10</a>
<a href="index.php?action=FavoritePictures&page=11">11</a>
<a href="index.php?action=FavoritePictures&page=12">12</a>
<a href="index.php?action=FavoritePictures&page=13">13</a>
</span>
&nbsp;&nbsp;<span class='PgNext'><a href="index.php?action=FavoritePictures&page=10" title="Next Page">>>></a></span>
<hr>
</center>
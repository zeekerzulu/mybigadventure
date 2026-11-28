<center>
<p>
<?php
	include 'titlemap.php';
	$picarray = array("5108","5108_1","5109","5110","5111","5111_1","5112","5113","5114","5115","5116","5116_1","5116_2","5117","5118","5119","5119_1","5120","5121","5122","5122_1","5123","5123_1","5123_2","5123_3","5124","5124_1","5124_2","5125","5126","5127","5127_1","5127_2","5128","5129");
	$arraylen = count($picarray);
	for ($index = 0; $index < $arraylen; $index++) {
		echo "<a href='index.php?action=Pics&name=Favorites/Pictures/" . $picarray[$index] . ".JPG&storylink=" . $titlemap[$picarray[$index]][1] . "#Ref1'><img src=Pics/Favorites/Pictures/Small/" . $picarray[$index] . ".jpg  alt='" . $titlemap[$picarray[$index]][2] . "'></a>" . Chr(10);
	}
?>
<p>
<hr><span class='PgPrev'><a href="index.php?action=FavoritePictures&page=4" title="Prev Page"><<<</a></span>&nbsp;&nbsp;
<b>Page</b>
<span class='PgNums'>
<a href="index.php?action=FavoritePictures&page=1">1</a>
<a href="index.php?action=FavoritePictures&page=2">2</a>
<a href="index.php?action=FavoritePictures&page=3">3</a>
<a href="index.php?action=FavoritePictures&page=4">4</a>
<b>5</b>
<a href="index.php?action=FavoritePictures&page=6">6</a>
<a href="index.php?action=FavoritePictures&page=7">7</a>
<a href="index.php?action=FavoritePictures&page=8">8</a>
<a href="index.php?action=FavoritePictures&page=9">9</a>
<a href="index.php?action=FavoritePictures&page=10">10</a>
<a href="index.php?action=FavoritePictures&page=11">11</a>
<a href="index.php?action=FavoritePictures&page=12">12</a>
<a href="index.php?action=FavoritePictures&page=13">13</a>
</span>
&nbsp;&nbsp;<span class='PgNext'><a href="index.php?action=FavoritePictures&page=6" title="Next Page">>>></a></span>
<hr>
</center>
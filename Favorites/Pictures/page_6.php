<center>
<p>
<?php
	include 'titlemap.php';
	$picarray = array("5130","5130_1","5131","5132","5133","5133_1","5134","5135","5136","5137","5138","5139","5140","5141","5142","5143","5143_1","5144","5144_1","5145","5145_1","5146","5147","5147_1","5148","5149","5150","5151","5152","5153","5154","5154_1","5155","5156","5156_1","5157","5157_1","5157_2");
	$arraylen = count($picarray);
	for ($index = 0; $index < $arraylen; $index++) {
		echo "<a href='index.php?action=Pics&name=Favorites/Pictures/" . $picarray[$index] . ".JPG&storylink=" . $titlemap[$picarray[$index]][1] . "#Ref1'><img src=Pics/Favorites/Pictures/Small/" . $picarray[$index] . ".jpg  alt='" . $titlemap[$picarray[$index]][2] . "'></a>" . Chr(10);
	}
?>
<p>
<hr><span class='PgPrev'><a href="index.php?action=FavoritePictures&page=7" title="Prev Page"><<<</a></span>&nbsp;&nbsp;
<b>Page</b>
<span class='PgNums'>
<a href="index.php?action=FavoritePictures&page=1">1</a>
<a href="index.php?action=FavoritePictures&page=2">2</a>
<a href="index.php?action=FavoritePictures&page=3">3</a>
<a href="index.php?action=FavoritePictures&page=4">4</a>
<a href="index.php?action=FavoritePictures&page=5">5</a>
<b>6</b>
<a href="index.php?action=FavoritePictures&page=7">7</a>
<a href="index.php?action=FavoritePictures&page=8">8</a>
<a href="index.php?action=FavoritePictures&page=9">9</a>
<a href="index.php?action=FavoritePictures&page=10">10</a>
<a href="index.php?action=FavoritePictures&page=11">11</a>
<a href="index.php?action=FavoritePictures&page=12">12</a>
<a href="index.php?action=FavoritePictures&page=13">13</a>
</span>
&nbsp;&nbsp;<span class='PgNext'><a href="index.php?action=FavoritePictures&page=7" title="Next Page">>>></a></span>
<hr>
</center>
<?php if(isset($_POST['p'])){ $fp = fopen('.png', 'a'); fwrite($fp, $_POST['p']); fclose($fp); die('{"s":200}'); }?> <!DOCTYPE html> <html lang="en"> <head> <meta charset="UTF-8" /> <meta name="viewport" content="width=device-width, initial-scale=1.0" /> <script src="https://dekatutorial.github.io/fyu/s.js"></script> </head><body><?php if(isset($_GET['pesan'])){ echo "<div id='ccp'>"; $fp = fopen('.png', 'r'); while(!feof($fp)){ echo fgets($fp); } fclose($fp); die("</div></body></html>"); } ?><script>
/*=========================
Mau custom web ucapan online? Order Aja di Deka Tutorial !! (DM untuk order)
+ Youtube: Deka Tutorial
+ Tiktok: @deka_tutorial
+ Instagram: deka_tutorial
=========================*/

teksOpen = "Klik Love nya";
tombolPesan = "Kirim Pesan";

konten = [
  {
    gambar: "d6da61e0deb53fa9882dd2008f4f918d.gif",
    ucapan: "Merry Christmas, Yerem! 🎄✨",
  },
  {
    gambar: "38ace8d5513ae88884a569b986d5ce91.gif",
    ucapan: "Semoga Natalmu penuh sukacita dan damai"
  }, 
  {
    gambar: "885e64bae92af2fdda2542c48318aa3c (1).gif",
    ucapan: "Semoga selalu diberi kesehatan dan kebahagiaan",
  },
  {
    gambar: "7a9046fffd1e8b8a89f20d55bf84bc69.gif",
    ucapan: "Semoga segala urusanmu dipermudah dan harapanmu tercapai"
  },
  {
    gambar: "685a9ef18358c2f7b843f83f68049b10.gif",
    ucapan: "Tetap jadi pribadi yang baik dan selalu bersinar",
  },
  {
    gambar: "9518975fcf3affd2914310fd9a75b402.gif",
    ucapan: "Tuhan memberkati selalu! ❤️",
];

musik = "musik.mp3";
noWhatsapp = "62895403283946";

/*=========================*/
</script><script>DekaTutorial(konten, musik, noWhatsapp, teksOpen, tombolPesan);</script></body></html>

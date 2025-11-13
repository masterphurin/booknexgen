<?php 
include("bookclass.php");

class Conttact  {
        public array $contacts = [];

public function __construct()
{
  $this->intializeContacts();
}
public function intializeContacts()
{
    $this->contacts[] = new Bookclass(1, "ภูรินทร์ จิตปิติปราโมทย์", "063-305-9593", "654245007@mcru.ac.th", "ราชบุรี");
    $this->contacts[] = new Bookclass(2, "วิชัย ชัยนาญ",   "093-355-9594", "wichay@gmail.com", "กรุงเทพมหานคร");
    $this->contacts[] = new Bookclass(3, "สมชาย ใจดี",    "083-405-9595", "somchai@gmail.com", "เชียงใหม่");
    $this->contacts[] = new Bookclass(4,"นันท์นลิน ช่วยรอด", "083-505-9596", "nantnalin@gmail.com", "นครราชสีมา");
    $this->contacts[] = new Bookclass(5,"สำรวย ดวงใจ",   "093-605-9597", "samruay@gmail.com", "ขอนแก่น");
    $this->contacts[] = new Bookclass(6,"อ่อนนุช มากล้น", "083-705-9598", "onnuch@gmail.com", "สงขลา");
    $this->contacts[] = new Bookclass(7,"สุดารัตน์ แก้วใส", "063-805-9599", "sudarat@gmail.com", "ภูเก็ต");
    $this->contacts[] = new Bookclass(8,"ประวินชัย ส่วนดี", "063-587-9654", "pravinchai@gmail.com", "นนทบุรี");
    $this->contacts[] = new Bookclass(9,"กิตติศักดิ์ มากมี", "093-685-9655", "kittisak@gmail.com", "ชลบุรี");
    $this->contacts[] = new Bookclass(10,"อนุสรณ์ ใจงาม", "083-785-9656", "anusorn@gmail.com", "นครศรีธรรมราช");
    $this->contacts[] = new Bookclass(11,"ธนาวิน ดีมาก", "063-885-9657", "thanawin@gmail.com", "สมุทรปราการ");
    $this->contacts[] = new Bookclass(12,"ปรีชา แสนสุข", "093-985-9658", "pricha@gmail.com", "อุบลราชธานี");
    $this->contacts[] = new Bookclass(13,"สิทธิ์ชัย ใจแข็ง", "083-085-9659", "sitchai@gmail.com", "นครปฐม");
    $this->contacts[] = new Bookclass(14,"วิทยา มากมี", "063-185-9660", "witaya@gmail.com", "สมุทรสาคร");
    $this->contacts[] = new Bookclass(15,"สิทธิพล ดีเยี่ยม", "093-285-9661", "sitthipol@gmail.com", "ระยอง");
}
}
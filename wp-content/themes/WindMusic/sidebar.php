 <div class="side">
 <img src="<?php echo get_template_directory_uri(); ?>/assets/bak.jpg" alt="bak" class="responsive-image" />
     <div class="bar">
         <img src="<?php echo get_template_directory_uri(); ?>/assets/gray.gif" alt="gray" width="12" height="12" />
         <span>|||咖啡小筑|||</span>
     </div>
     <div class="intro">
         <p>姓名：  冰封尘·Phoenix</p>
         <p>生日：  03月26日</p>
         <p>職業：  自由職業者</p>
         <p>愛好：  睡覺，攝影，寫作</p>
         <p>QQ：     9213238</p>
         <p>MSN：   IceMaple77@MSN.COM</p>
         <p>URL：    <a href="https://www.chenyun.org/">https://www.chenyun.org/</a></p>
         <p>E-mail：<a href="mailto:IceMaple7@gmail.com">IceMaple7@gmail.com</a></p>
     </div>
     <div class="bar">
         <img src="<?php echo get_template_directory_uri(); ?>/assets/gray.gif" alt="gray" width="12" height="12" />
         <span>&gt;&gt;迎風花的聲音&lt;&lt;</span>
     </div>
     <img src="<?php echo get_template_directory_uri(); ?>/assets/horsegirl.jpg" alt="horsegirl"/>
     <div class="intro">
    <p>人的一生注定会遇到两个人</p>
    <p>一个惊艳了时光</p>
    <p>一个温柔了岁月</p>
     <!-- <audio controls style="width: 200px; height: 30px; border-radius: 0;">
        <source src="<?php echo get_template_directory_uri(); ?>/assets/back.mp3" type="audio/mpeg">
        Your browser does not support the audio element.
    </audio> -->
     </div>
     <div class="bar">
         <img src="<?php echo get_template_directory_uri(); ?>/assets/gray.gif" alt="gray" width="12" height="12" />
         <span>*心靈暢想*</span>
     </div>
     <div class="intro"><?php get_search_form();?></div>
     <div class="bar">
         <img src="<?php echo get_template_directory_uri(); ?>/assets/gray.gif" alt="gray" width="12" height="12" />
         <span>@傾聽大地@</span> 
     </div>

     <div class="music-container">
     <?php
// 在主页上显示音乐播放列表
display_music_playlist();
?></div>

<div>
    <audio controls class="audio-controls">
        <source src="" type="audio/mp3" id="audio-source-mp3">
        <source src="" type="audio/mp4" id="audio-source-m4a">
    </audio>
</div>

<script>
    // 点击音乐链接时，更新 audio 控件的源文件
    var musicLinks = document.querySelectorAll('ul li a');
    var audioSourceMP3 = document.getElementById('audio-source-mp3');
    var audioSourceM4A = document.getElementById('audio-source-m4a');
    musicLinks.forEach(function(link) {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            audioSourceMP3.src = link.href;
            audioSourceM4A.src = link.href;
            audioSourceMP3.parentElement.load();
            audioSourceM4A.parentElement.load();
            audioSourceMP3.parentElement.play();
            audioSourceM4A.parentElement.play();
        });
    });
</script>


    
     <div class="intro"> <?php dynamic_sidebar('custom-side-bar');?></div>
     <div class="bar">
         <img src="<?php echo get_template_directory_uri(); ?>/assets/gray.gif" alt="gray" width="12" height="12" />
         <span>$$灰色足迹$$</span>
     </div>
     <div class="photo"><?php display_image_loop();?></div>
     <div class="bar">
         <img src="<?php echo get_template_directory_uri(); ?>/assets/gray.gif" alt="gray" width="12" height="12" />
         <span>@_@刻骨铭心@_@</span>
     </div>
     <div class="intro">
         <p>2003-2010,这条线蔓延了7年。</p>
         <p>爱和写字是我最持久的两个动作。</p>
         <p>终于，我长成了你期望的样子，眼神淡定，笑容和煦。</p>
         <p>但还是执念于那些旧人旧事，不可自拔。</p>
         <p>
             我是如此的迷恋你，以至于看到一个眉眼像你的人就彻底沉溺了下去。
         </p>
         <p>这天空依旧清澈，只为你......</p>
     </div>
     <div class="bar">
         <img src="<?php echo get_template_directory_uri(); ?>/assets/gray.gif" alt="gray" width="12" height="12" />
         <span>::雪過無痕::</span>
     </div>
     <div class="intro">
        <?php
$text = "在这人来人往的机场,告诉一个即将在你生命里消失的人，你实际上有多爱他，更像是一种满怀目的性的煽情。在这种时候决口不提比千言万语好！我要尽量笑得云淡风轻！
            所有短暂而浪漫的镜头，都可能是日后的致命伤。
            人们总是喜欢用如果去勾勒一些莫须有的奇迹，可大部分如果都不可兑现，不过是从希望到绝望的一个缓冲地带！
            用投入产出比较接近极限的差事来形容自己找到了一份不错的工作！
            吕克贝松说：电影不是济世灵药，只是一片阿斯匹林！
            在我长大成人的过程中，我目睹了周围的艺术青年进行了一次次的分化，
            他们中的一部分坚信文学可以拯救世界，可最终却相继沦为抒情小甜点，
            和下半身艳史的生产者及消费者，
            一部分人化为各类先锋艺术的拥戴者，不过他们追赶先锋的速度总是比不上被先锋抛弃的速度！
            哲学就是把不太明显的胡说变成明显的胡说，我忽然发现娱记的工作和伟大的哲人更异曲同工一些！
            像我这么一个老听别人讲故事的人，会慢慢失去讲自己故事的能力，因为听来听去你会发现所有的故事听起来都差不多:不是A爱B，B不爱A;就是A爱B，B也爱A，可是两个人却怎么都到不了一块；要不就是A不爱B，B也不爱A，两个人却不得不在一块凑合呆着，我还需要说什么呢？！总是听别人的故事还有一个副作用：就是你会反复想起自己的故事。有人说回忆是人变老的标志，可是连80年代的人都在拼命回忆，所以我说：回忆不是一个人变老的标志，反复回忆才是！
            当你对一个人从想念变成想起，这说明你已经心甘情愿的在他的生活中蒸发掉了，至于到底是你蒸发了他，还是他蒸发了你，这是两个几率几乎相等的可能性！就像是投掷一枚硬币，结果是哪一面都不意外！
            哭并不说明什么，有时只是当事人一种抒情和自我缅怀的需要！
            我是个懒惰的人，而维持一种习惯总要比改变一种习惯要省力气！
            慢慢的我习惯了用烟来量度时间，看一集电视剧需要5支；写一封信需要6支；看一张碟需要10支；听某人在电话里唠叨，需要一支到十几支不等！
            可能大部分电影都是男人拍得，这些男人总是让电影里的女人为他们哭天抹泪舍生忘死，可是现实永远不会这样，现实里的A离开了B，会照样活下去，总有一天她会忘掉B，遇到C,D，甚至是F。
            所有聚会到最后都会无一例外的变得很无聊很没劲，明明所有人都是跑来寻开心的，却没有一个是真正开心的。可是明天聚会还是会照样开场，大家还是会乐此不疲。也许聚会也像吃水煮鱼和香辣蟹一样，能让人上瘾吧！
            人的想象总是会和愿望无限靠近!
            有人计算过，每个人的一生平均有八分之一的时间在寻找，不知道又有多少时间被人用来等待，我想人生用于等待的时间远比寻找长得多，因为等待的时间可以和其他任何时间粘在一起，你可能正在做一件事，但是却在等待另一件事；你可能和一个人泡在一起，但同时却等待另一个人！
            小白告诉我他出生在矿区，一心以为自己这辈子要干的事就是找矿，可是有一天他发现自己要找的根本不是矿，至于要找什么，他也不知道，他说他觉得自己就像苍蝇，一头撞在玻璃上，前途是光明的，道路是没有的！
            没有天长地久的爱情，也就没有天长地久的等待！
            可供选择的答案永远是那么少，而且是这么的不能称心如意，我对自己说：这是世界上大多数人的命运，你只能在一个可遇的范围内选择一条看起来还凑合的出路！";

if (strlen($text) > 100) {
    $truncated_text = substr($text, 0, 520); // 截断文字为100个字符
    echo '<span class="truncated-text">' . $truncated_text . '</span>';
    echo '<span class="full-text">.......More</span>';
    echo '<span class="full-text-content" style="display: none;">' . $text . '</span>';
} else {
    echo $text;
}
?>

        <script>
            document.addEventListener('DOMContentLoaded', function() {
            var truncatedText = document.querySelector('.truncated-text');
            var fullText = document.querySelector('.full-text');
            var fullTextContent = document.querySelector('.full-text-content');

            fullText.addEventListener('click', function() {
                truncatedText.innerHTML = fullTextContent.innerHTML; // 替换为完整的文字
                fullText.style.display = 'none'; // 隐藏更多链接
            });
            });
        </script>


         <p>

         </p>
     </div>
     <div class="bar">
         <img src="<?php echo get_template_directory_uri(); ?>/assets/gray.gif" alt="gray" width="12" height="12" />
         <span>^.^靈魂歸宿^.^</span>
     </div>
     <div class="intro">
         <img alt="image" src="<?php echo get_template_directory_uri(); ?>/assets/LOGO1.JPG" border="0" /><a
             href="<?php echo get_template_directory_uri(); ?>/assets/LOGO1.JPG" alt="gray" target="_blank">﹎﹎點擊索取logo</a>
     </div>
     <div class="intro">
         <img alt="image" src="<?php echo get_template_directory_uri(); ?>/assets/LOGO2.JPG" border="0" /><a
             href="<?php echo get_template_directory_uri(); ?>/assets/LOGO2.JPG" alt="gray" target="_blank">﹎﹎點擊索取logo</a>
     </div>
     <div class="intro">
         <img alt="image" src="<?php echo get_template_directory_uri(); ?>/assets/LOGO3.JPG" border="0" /><a
             href="<?php echo get_template_directory_uri(); ?>/assets/LOGO3.JPG" alt="gray" target="_blank">﹎﹎點擊索取logo</a>
     </div>
     <div class="intro">
         <img alt="image" src="<?php echo get_template_directory_uri(); ?>/assets/LOGO4.JPG" border="0" /><a
             href="<?php echo get_template_directory_uri(); ?>/assets/LOGO4.JPG" target="_blank">﹎﹎點擊索取logo</a>
     </div>
     <div class="bar">
         <img src="<?php echo get_template_directory_uri(); ?>/assets/gray.gif" alt="gray" width="12"  height="12" />
         <span>~關注中...</span>
     </div>
     <div class="visits"><?php display_site_visits();?>

</div>
<div>
  <img alt="image" src="<?php echo get_template_directory_uri(); ?>/assets/rss-logo.png" alt="gray" border="0" />
  <a href="<?php bloginfo('rss2_url'); ?>" target="_blank">订阅 RSS</a>
</div>

 </div>
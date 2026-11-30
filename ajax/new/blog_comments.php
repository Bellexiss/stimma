<?
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");

global $DB,$USER;

$userId = $USER->GetID();

if($_POST['action'] == 'add_comment')
{
    $arAdd = [
        'UF_ID'=>intval($_POST['blog_id']),
        'UF_DATE_ADD'=>strtotime(date('d.m.Y H:i:s')),
        'UF_COMMENT'=>'\''.trim($_POST['comment']).'\'',
        'UF_AUTHOR'=>$userId,
        //'UF_ANSWER'=>'',
        'UF_ACTIVE'=>0
    ];

    $DB->Query('insert into blog_comments ('.implode(',',array_keys($arAdd)).') values ('.implode(',',$arAdd).')');

    echo json_encode(['status'=>1]);
}
elseif($_POST['action'] == 'set_like')
{
    $cid = $_POST['cid'];
    if($cid > 0 && $userId > 0)
    {
        $comment = $DB->Query('select * from blog_comments where ID = ' . $cid)->Fetch();
        $count = 0;
        if($comment)
        {
            $me = $DB->Query('select * from blog_likes where UF_COMMENT_ID = ' . $comment['ID'] .' and UF_USER_ID = ' . $userId)->Fetch();
            if($me)
                $DB->Query('delete from blog_likes where ID = ' . $me['ID']);
            else
                $DB->Query('insert into blog_likes (UF_ID,UF_USER_ID,UF_DATE_ADD,UF_COMMENT_ID) values ('.$comment['UF_ID'].','.$userId.','.strtotime(date('d.m.Y H:i:s')).','.$comment['ID'].')');

            $count = $DB->Query('select count(ID) as cnt from blog_likes where UF_COMMENT_ID = ' . $comment['ID'])->Fetch()['cnt'];
        }
        
        echo json_encode(['cnt'=>$count]);
        
    }
}

?>
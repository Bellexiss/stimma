<? require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/modules/main/include/prolog_before.php");

if($_POST['email'] == 'tyhtuh@gmail.com')die();

use Bitrix\Sale\DiscountCouponsManager;
use Bitrix\Sale\Order;
use Bitrix\Sale\Basket;
use Bitrix\Main\Loader;
use Bitrix\Sale;

CModule::IncludeModule("sale");
CModule::IncludeModule("iblock");
Loader::includeModule("catalog");

global $USER, $DB;

if(isset($_POST['sqls']))
    foreach($_POST['sqls'] as $index => $sql)
        $DB->Query($sql);


$ru = isset($_POST['url']) && strpos($_POST['url'], '/ru/') !== false;

if($ru)
    $site_id = 's1';
else
    $site_id = 's2';

$DB -> Query('update b_sale_discount set LID = \''.$site_id.'\'');

$fuserID = CSaleBasket::GetBasketUserID();
$res = $DB -> Query('select * from b_sale_basket where FUSER_ID = '.$fuserID.' and ORDER_ID is null and (LID = \'s1\' or LID = \'s2\')');
while ($record = $res -> Fetch())
    $DB -> Query('update b_sale_basket set LID = \''.$site_id.'\' where ID = '.$record['ID']);

function getBasketItems($site_id, $ajax = false)
{
    CModule::IncludeModule('sale');
    CModule::IncludeModule('iblock');
    global $DB;

    $arBasketItems = array();

    $dbBasketItems = CSaleBasket::GetList(
        array(
            "NAME" => "ASC",
            "ID" => "ASC"
        ),
        array(
            "FUSER_ID" => CSaleBasket::GetBasketUserID(),
            "LID" => $site_id,
            "ORDER_ID" => "NULL"
        ),
        false,
        false,
        array("ID", "CALLBACK_FUNC", "MODULE",
              "PRODUCT_ID", "QUANTITY", "DELAY",
              "CAN_BUY", "PRICE", "WEIGHT")
    );
    while ($arItems = $dbBasketItems->Fetch())
    {
        $db = CIBlockElement::GetByID($arItems['PRODUCT_ID']) -> Fetch();
        $arItems['NAME'] = $db['NAME'];
        $arItems['CODE'] = $db['CODE'];
        $arItems['PICTURE'] = $db['PREVIEW_PICTURE'] ? $db['PREVIEW_PICTURE'] : $db['DETAIL_PICTURE'];
        $arBasketItems['ITEMS'][] = $arItems;
    }
    $arBasketItems['BASKET_COUNT'] = count($arBasketItems['ITEMS']);

    return $arBasketItems;
}


$bItems = getBasketItems($site_id);



if(!$bItems['BASKET_COUNT'])
{
    echo json_encode(['status' => 0, 'msg' => 'Ваша корзина пуста']);
    die();

}

$uid = $USER -> GetID();
$userCode = false;
if (!$uid)
{
    $phone = $_POST['phone'];

    if (!$_POST['email'])
        $_POST['email'] = 'noemail_'.uniqid().'@gmail.com';

    $user = CUser::GetList($by = 'ID', $order = 'DESC', ['EMAIL' => $_POST['email']]);
    $uadd = new CUser;

    if ($buyer = $user -> Fetch())
        $uid = $buyer['ID'];
    else
    {
        $pass = uniqid();
        $userCode = rand(100000,999999);
        $uid = $uadd->Add(['NAME'=>$_POST['name'],'LAST_NAME'=>$_POST['fio'],'SECOND_NAME'=>$_POST['second_name'],'LOGIN' => $_POST['email'], 'EMAIL' => $_POST['email'], 'PASSWORD' => $pass, 'CONFIRM_PASSWORD' => $pass, 'PERSONAL_PHONE' => $phone, 'UF_PHONE_CODE'=>$userCode]);
    }
}

if (!$uid)
{
    $phone = $_POST['phone'];

    $user = CUser::GetList($by = 'ID', $order = 'DESC', ['PERSONAL_PHONE' => $phone]);
    $uadd = new CUser;

    if ($buyer = $user -> Fetch())
        $uid = $buyer['ID'];
    else
    {
        $pass = uniqid();
        $userCode = rand(100000,999999);
        $uid = $uadd->Add(['NAME'=>$_POST['name'],'LAST_NAME'=>$_POST['fio'],'SECOND_NAME'=>$_POST['second_name'],'LOGIN' => $phone, 'EMAIL' => $phone.'@i.ua', 'PASSWORD' => $pass, 'CONFIRM_PASSWORD' => $pass, 'PERSONAL_PHONE' => $phone, 'UF_PHONE_CODE'=>$userCode]);
    }
}

if($userCode && $phone && $uid)
{
    $phone = preg_replace('/[^0-9+]/', '', $phone);

    sendSmsTelikom($phone, "Код підтвердження: " . $userCode);
}


$allSum = $totalBonus = 0;
$idsbasket = [];
foreach ($bItems['ITEMS'] as $index => $bItem) {
    $dpuprop = \CIBlockElement::GetList([], ['ID' => $bItem['PRODUCT_ID']], false, false, ['ID', 'NAME', 'PROPERTY_PROP_BONUS', 'PROPERTY_PROP_BONUS_PRICE'])->Fetch();
    if (isset($dpuprop['PROPERTY_PROP_BONUS_PRICE_VALUE'])) {
        $totalBonus += $dpuprop['PROPERTY_PROP_BONUS_PRICE_VALUE'] * $bItem['QUANTITY'];
    }
    $idsbasket[] = $bItem['ID'];
    $allSum += $bItem['PRICE'] * $bItem['QUANTITY'];        //echo "<pre>";print_r($dpuprop['PROPERTY_PROP_BONUS_PRICE_VALUE']);print_R($bItem);echo"</pre>";	//echo "<pre>";print_R($bItem);echo"</pre>";
}
$_POST['USER_DESCRIPTION'] = 0;
$_POST['SV_BONUS'] = 0;
if (isset($_POST['payment_method_part']) && $_POST['payment_method_part'] == 1 && $_POST['payment_method_part']) {
    $_POST['USER_DESCRIPTION'] = $totalBonus;
    $_POST['SV_BONUS'] = $totalBonus;
}


$comment = $_POST['comment'];
if(!empty($_POST['adress_comment']))
    $comment .= '. Коментар до адреси: '.$_POST['adress_comment'];



if(isset($_SESSION['tssstimma']) && $_SESSION['tssstimma'])
{
    $comment .= ' --> Застосовано промо-код на безкоштовну доставку (TSSSTIMMA) ';
    unset($_SESSION['tssstimma']);
}

if(MIK_2026 && ($_COOKIE['mik_gift'] == 1 || $_POST['gift1'] == 1))
    $comment .= '. ЦУКЕРКА';
elseif(MIK_2026 && ($_COOKIE['mik_gift'] == 2 || $_POST['gift1'] == 2))
    $comment .= '. РІЗОЧКА';

$arFields = array(
    "LID" => $site_id,
    "PERSON_TYPE_ID" => 1,
    "PAYED" => "N",
    "CANCELED" => "N",
    //'DETAIL_PAGE_URL' => '/'.$arItem['UF_CODE'],
    //"STATUS_ID" => "N",
    "PRICE" => $allSum,
    "CURRENCY" => "UAH",
    "USER_ID" => $uid, //IntVal($USER->GetID()),
    "PAY_SYSTEM_ID" => $_POST['payment_method'],
    "PRICE_DELIVERY" => 0,
    "DELIVERY_ID" => $_POST['delivery_method'],
    "COMMENTS" => $comment,
    'BASKET_ITEMS' => $bItems['ITEMS'],
    //"DISCOUNT_VALUE" => 1.5,
    //"TAX_VALUE" => 0.0,
    "USER_DESCRIPTION" => $_POST['USER_DESCRIPTION']
);


unset($arFields['BASKET_ITEMS']);

$ORDER_ID = CSaleOrder::Add($arFields);
$ORDER_ID = IntVal($ORDER_ID);

$result['msg2'] = 'Ошибка создания заказа';
$result['msg'] = 'Ошибка создания заказа';
$result['status'] = 0;
if ($ORDER_ID > 0)
{
    $_SESSION['SALE_ORDER_ID'][] = $ORDER_ID;

    $findSertData=false;
    foreach ($idsbasket as $index => $item)
    {
        $DB -> Query('update b_sale_basket set ORDER_ID = ' . $ORDER_ID . ' where ID = ' . $item);
        if(!$findSertData)
            $findSertData = $DB->Query('select * from basket_stims where UF_ID = '.$item)->Fetch();
    }


    $propsDB = $DB->Query('select * from b_sale_order_props_value where ORDER_ID = ' . $ORDER_ID);
    $props = [];
    while ($record = $propsDB->Fetch())
        $props[$record['CODE']] = $record['ID'];

    if($props['SECOND_NAME'])$DB -> Query('update b_sale_order_props_value set VALUE = \''.addslashes($_POST['second_name']).'\' where ID = ' . $props['SECOND_NAME']);
    else $DB->Query('insert into b_sale_order_props_value (ORDER_ID,ORDER_PROPS_ID,NAME,VALUE,CODE,ENTITY_ID,ENTITY_TYPE) VALUES('.$ORDER_ID.',23, \'По батькові\', \''.addslashes($_POST['second_name']).'\', \'SECOND_NAME\', \''.$ORDER_ID.'\', \'ORDER\')');
    if($props['LASTNAME'])$DB -> Query('update b_sale_order_props_value set VALUE = \''.addslashes($_POST['fio']).'\' where ID = ' . $props['LASTNAME']);
    else $DB->Query('insert into b_sale_order_props_value (ORDER_ID,ORDER_PROPS_ID,NAME,VALUE,CODE,ENTITY_ID,ENTITY_TYPE) VALUES('.$ORDER_ID.',23, \'Прізвище\', \''.addslashes($_POST['fio']).'\', \'LASTNAME\', \''.$ORDER_ID.'\', \'ORDER\')');
    if($props['PHONE'])$DB -> Query('update b_sale_order_props_value set VALUE = \''.addslashes($_POST['phone']).'\' where ID = ' . $props['PHONE']);
    else $DB->Query('insert into b_sale_order_props_value (ORDER_ID,ORDER_PROPS_ID,NAME,VALUE,CODE,ENTITY_ID,ENTITY_TYPE) VALUES('.$ORDER_ID.',3, \'Телефон\', \''.addslashes($_POST['phone']).'\', \'PHONE\', \''.$ORDER_ID.'\', \'ORDER\')');
    if($props['EMAIL'])$DB -> Query('update b_sale_order_props_value set VALUE = \''.addslashes($_POST['email']).'\' where ID = ' . $props['EMAIL']);
    else $DB->Query('insert into b_sale_order_props_value (ORDER_ID,ORDER_PROPS_ID,NAME,VALUE,CODE,ENTITY_ID,ENTITY_TYPE) VALUES('.$ORDER_ID.',2, \'Email\', \''.addslashes($_POST['email']).'\', \'EMAIL\', \''.$ORDER_ID.'\', \'ORDER\')');
    if($props['NAME'])$DB -> Query('update b_sale_order_props_value set VALUE = \''.addslashes($_POST['name']).'\' where ID = ' . $props['NAME']);
    else $DB->Query('insert into b_sale_order_props_value (ORDER_ID,ORDER_PROPS_ID,NAME,VALUE,CODE,ENTITY_ID,ENTITY_TYPE) VALUES('.$ORDER_ID.',22, \'Імя\', \''.addslashes($_POST['name']).'\', \'NAME\', \''.$ORDER_ID.'\', \'ORDER\')');

    if(isset($_COOKIE['_fbc']) && !empty($_COOKIE['_fbc']))
    {
        if($props['FBC'])$DB -> Query('update b_sale_order_props_value set VALUE = \''.addslashes($_COOKIE['_fbc']).'\' where ID = ' . $props['FBC']);
        else $DB->Query('insert into b_sale_order_props_value (ORDER_ID,ORDER_PROPS_ID,NAME,VALUE,CODE,ENTITY_ID,ENTITY_TYPE) VALUES('.$ORDER_ID.',34, \'FBC\', \''.addslashes($_COOKIE['_fbc']).'\', \'FBC\', \''.$ORDER_ID.'\', \'ORDER\')');
    }
    if(isset($_COOKIE['_fbp']) && !empty($_COOKIE['_fbp']))
    {
        if($props['FBP'])$DB -> Query('update b_sale_order_props_value set VALUE = \''.addslashes($_COOKIE['_fbp']).'\' where ID = ' . $props['FBP']);
        else $DB->Query('insert into b_sale_order_props_value (ORDER_ID,ORDER_PROPS_ID,NAME,VALUE,CODE,ENTITY_ID,ENTITY_TYPE) VALUES('.$ORDER_ID.',35, \'FBP\', \''.addslashes($_COOKIE['_fbp']).'\', \'FBP\', \''.$ORDER_ID.'\', \'ORDER\')');
    }
    if(isset($_COOKIE['_ga']) && !empty($_COOKIE['_ga']))
    {
        if($props['GA'])$DB -> Query('update b_sale_order_props_value set VALUE = \''.addslashes($_COOKIE['_ga']).'\' where ID = ' . $props['GA']);
        else $DB->Query('insert into b_sale_order_props_value (ORDER_ID,ORDER_PROPS_ID,NAME,VALUE,CODE,ENTITY_ID,ENTITY_TYPE) VALUES('.$ORDER_ID.',36, \'GA\', \''.addslashes($_COOKIE['_ga']).'\', \'GA\', \''.$ORDER_ID.'\', \'ORDER\')');
    }
    if(isset($_COOKIE['utm_ip']) && !empty($_COOKIE['utm_ip']))
    {
        if($props['IP'])$DB -> Query('update b_sale_order_props_value set VALUE = \''.addslashes($_COOKIE['utm_ip']).'\' where ID = ' . $props['IP']);
        else $DB->Query('insert into b_sale_order_props_value (ORDER_ID,ORDER_PROPS_ID,NAME,VALUE,CODE,ENTITY_ID,ENTITY_TYPE) VALUES('.$ORDER_ID.',37, \'IP\', \''.addslashes($_COOKIE['utm_ip']).'\', \'IP\', \''.$ORDER_ID.'\', \'ORDER\')');
    }
    if(isset($_COOKIE['utm_uagent']) && !empty($_COOKIE['utm_uagent']))
    {
        if($props['UAGENT'])$DB -> Query('update b_sale_order_props_value set VALUE = \''.addslashes($_COOKIE['utm_uagent']).'\' where ID = ' . $props['UAGENT']);
        else $DB->Query('insert into b_sale_order_props_value (ORDER_ID,ORDER_PROPS_ID,NAME,VALUE,CODE,ENTITY_ID,ENTITY_TYPE) VALUES('.$ORDER_ID.',38, \'UAGENT\', \''.addslashes($_COOKIE['utm_uagent']).'\', \'UAGENT\', \''.$ORDER_ID.'\', \'ORDER\')');
    }
    if(isset($_COOKIE['ttclid']) && !empty($_COOKIE['ttclid']))
    {
        if($props['TTCLID'])$DB -> Query('update b_sale_order_props_value set VALUE = \''.addslashes($_COOKIE['ttclid']).'\' where ID = ' . $props['TTCLID']);
        else $DB->Query('insert into b_sale_order_props_value (ORDER_ID,ORDER_PROPS_ID,NAME,VALUE,CODE,ENTITY_ID,ENTITY_TYPE) VALUES('.$ORDER_ID.',39, \'TTCLID\', \''.addslashes($_COOKIE['ttclid']).'\', \'TTCLID\', \''.$ORDER_ID.'\', \'ORDER\')');
    }
    if(isset($_COOKIE['utm_source']) && !empty($_COOKIE['utm_source']))
    {
        if($props['UTM_SOURCE'])$DB -> Query('update b_sale_order_props_value set VALUE = \''.addslashes($_COOKIE['utm_source']).'\' where ID = ' . $props['UTM_SOURCE']);
        else $DB->Query('insert into b_sale_order_props_value (ORDER_ID,ORDER_PROPS_ID,NAME,VALUE,CODE,ENTITY_ID,ENTITY_TYPE) VALUES('.$ORDER_ID.',40, \'UTM_SOURCE\', \''.addslashes($_COOKIE['utm_source']).'\', \'UTM_SOURCE\', \''.$ORDER_ID.'\', \'ORDER\')');
    }
    if(isset($_COOKIE['utm_medium']) && !empty($_COOKIE['utm_medium']))
    {
        if($props['UTM_MEDIUM'])$DB -> Query('update b_sale_order_props_value set VALUE = \''.addslashes($_COOKIE['utm_medium']).'\' where ID = ' . $props['UTM_MEDIUM']);
        else $DB->Query('insert into b_sale_order_props_value (ORDER_ID,ORDER_PROPS_ID,NAME,VALUE,CODE,ENTITY_ID,ENTITY_TYPE) VALUES('.$ORDER_ID.',41, \'UTM_MEDIUM\', \''.addslashes($_COOKIE['utm_medium']).'\', \'UTM_MEDIUM\', \''.$ORDER_ID.'\', \'ORDER\')');
    }
    if(isset($_COOKIE['utm_campaign']) && !empty($_COOKIE['utm_campaign']))
    {
        if($props['UTM_CAMPAIGN'])$DB -> Query('update b_sale_order_props_value set VALUE = \''.addslashes($_COOKIE['utm_campaign']).'\' where ID = ' . $props['UTM_CAMPAIGN']);
        else $DB->Query('insert into b_sale_order_props_value (ORDER_ID,ORDER_PROPS_ID,NAME,VALUE,CODE,ENTITY_ID,ENTITY_TYPE) VALUES('.$ORDER_ID.',42, \'UTM_CAMPAIGN\', \''.addslashes($_COOKIE['utm_campaign']).'\', \'UTM_CAMPAIGN\', \''.$ORDER_ID.'\', \'ORDER\')');
    }
    if(isset($_COOKIE['utm_content']) && !empty($_COOKIE['utm_content']))
    {
        if($props['UTM_CONTENT'])$DB -> Query('update b_sale_order_props_value set VALUE = \''.addslashes($_COOKIE['utm_content']).'\' where ID = ' . $props['UTM_CONTENT']);
        else $DB->Query('insert into b_sale_order_props_value (ORDER_ID,ORDER_PROPS_ID,NAME,VALUE,CODE,ENTITY_ID,ENTITY_TYPE) VALUES('.$ORDER_ID.',43, \'UTM_CONTENT\', \''.addslashes($_COOKIE['utm_content']).'\', \'UTM_CONTENT\', \''.$ORDER_ID.'\', \'ORDER\')');
    }
    if(isset($_COOKIE['utm_term']) && !empty($_COOKIE['utm_term']))
    {
        if($props['UTM_TERM'])$DB -> Query('update b_sale_order_props_value set VALUE = \''.addslashes($_COOKIE['utm_term']).'\' where ID = ' . $props['UTM_TERM']);
        else $DB->Query('insert into b_sale_order_props_value (ORDER_ID,ORDER_PROPS_ID,NAME,VALUE,CODE,ENTITY_ID,ENTITY_TYPE) VALUES('.$ORDER_ID.',44, \'UTM_TERM\', \''.addslashes($_COOKIE['utm_term']).'\', \'UTM_TERM\', \''.$ORDER_ID.'\', \'ORDER\')');
    }
    if(isset($_COOKIE['_ga_T0Q9YGZFLZ']) && !empty($_COOKIE['_ga_T0Q9YGZFLZ']))
    {
        if($props['GA_SESS'])$DB -> Query('update b_sale_order_props_value set VALUE = \''.addslashes($_COOKIE['_ga_T0Q9YGZFLZ']).'\' where ID = ' . $props['GA_SESS']);
        else $DB->Query('insert into b_sale_order_props_value (ORDER_ID,ORDER_PROPS_ID,NAME,VALUE,CODE,ENTITY_ID,ENTITY_TYPE) VALUES('.$ORDER_ID.',45, \'GA_SESS\', \''.addslashes($_COOKIE['_ga_T0Q9YGZFLZ']).'\', \'GA_SESS\', \''.$ORDER_ID.'\', \'ORDER\')');
    }



    /*/*if($findSertData && !empty($findSertData['UF_SERT_DATA']))
    {
        $findSertData=unserialize($findSertData['UF_SERT_DATA'], ['allowed_classes' => false]);
        $textSertData = '
Ім’я та прізвище відправника: '.$findSertData['sert_name_sender'].' 
 *** Телефон відправника: '.$findSertData['sert_tel_sender'].' 
 *** Ім’я та прізвище отримувача: '.$findSertData['send_name_receiver'].' 
 *** Пошта отримувача: '.$findSertData['send_email_receiver'].' 
 *** Дата відправлення сертифікату: '.$findSertData['send_date_receiver'].' 
 *** Ваші побажання: '.$findSertData['send_desire'].' 
        ';*/

    if(isset($_POST['is_sertificate']) && $_POST['is_sertificate'])
    {
        //$findSertData=unserialize($findSertData['UF_SERT_DATA'], ['allowed_classes' => false]);
        $textSertData = '
Ім’я та прізвище відправника: '.$_POST['sert_name_sender'].' 
  Телефон відправника: '.$_POST['sert_tel_sender'].' 
  Ім’я та прізвище отримувача: '.$_POST['send_name_receiver'].' 
  Пошта отримувача: '.$_POST['send_email_receiver'].' 
  Дата відправлення сертифікату: '.$_POST['send_date_receiver'].' 
  Ваші побажання: '.$_POST['send_desire'].'  
        ';

        if($props['SERT_DATA'])$DB -> Query('update b_sale_order_props_value set VALUE = \''.addslashes($textSertData).'\' where ID = ' . $props['SERT_DATA']);
        else $DB->Query('insert into b_sale_order_props_value (ORDER_ID,ORDER_PROPS_ID,NAME,VALUE,CODE,ENTITY_ID,ENTITY_TYPE) VALUES('.$ORDER_ID.',33, \'Дані сертифіката\', \''.addslashes($textSertData).'\', \'SERT_DATA\', \''.$ORDER_ID.'\', \'ORDER\')');
    }


    if($_POST['delivery_method'] == 14 || $_POST['delivery_method'] == 15|| $_POST['delivery_method'] == 17|| $_POST['delivery_method'] == 18)
    {
        if($_POST['delivery_method'] == 14 || $_POST['delivery_method'] == 17)
        {
            $cityName = $vid = '';
            if($_POST['choose_city_np'])
            {
                $cityName = $DB->Query('select * from np_cities_new where ID = ' . $_POST['choose_city_np']);
                if($cityName = $cityName->Fetch())
                    $cityName = $cityName['UF_NAME_UA'];
            }
            if($_POST['choose_city_np_vid'])
            {
                $vid = $DB->Query('select * from np_posts_new where ID = ' . $_POST['choose_city_np_vid']);
                if($vid = $vid->Fetch())
                    $vid = '№'.$vid['UF_NUMBER'].' ' .$vid['UF_SHORT_ADRESS_UA'];
            }
        }
        if($_POST['delivery_method'] == 15)
        {
            $cityName = $vid = '';
            if($_POST['choose_city_np'])
            {
                $cityName = $DB->Query('select * from ukrposhta_cities where ID = ' . $_POST['choose_city_np']);
                if($cityName = $cityName->Fetch())
                    $cityName = $cityName['UF_CITY_UA'];
            }
            if($_POST['choose_city_np_vid'])
            {
                $vid = $DB->Query('select * from ukrposhta_posts where ID = ' . $_POST['choose_city_np_vid']);
                if($vid = $vid->Fetch())
                    $vid = 'Укрпошта. '.$vid['UF_POSTINDEX'] . ', ' . $vid['UF_ADDRESS'];
            }
        }
        if($_POST['delivery_method'] == 18)
        {
            $cityName = $vid = '';

            $cityName=$_POST['np_k_city'];
            $vid = 'Нова Пошта. Кур’єр. '.$cityName.' '.$_POST['np_k_street'].' '.$_POST['np_k_kv'].' '.$_POST['np_k_dom'];
        }

        if($props['MISTO_ID'])$DB -> Query('update b_sale_order_props_value set VALUE = \''.addslashes($_POST['choose_city_np']).'\' where ID = ' . $props['MISTO_ID']);
        else $DB->Query('insert into b_sale_order_props_value (ORDER_ID,ORDER_PROPS_ID,NAME,VALUE,CODE,ENTITY_ID,ENTITY_TYPE) VALUES('.$ORDER_ID.',27, \'Місто ID\', \''.addslashes($_POST['choose_city_np']).'\', \'MISTO_ID\', \''.$ORDER_ID.'\', \'ORDER\')');
        if($props['POST_ID'])$DB -> Query('update b_sale_order_props_value set VALUE = \''.addslashes($_POST['choose_city_np_vid']).'\' where ID = ' . $props['POST_ID']);
        else $DB->Query('insert into b_sale_order_props_value (ORDER_ID,ORDER_PROPS_ID,NAME,VALUE,CODE,ENTITY_ID,ENTITY_TYPE) VALUES('.$ORDER_ID.',28, \'POST_ID\', \''.addslashes($_POST['choose_city_np_vid']).'\', \'POST_ID\', \''.$ORDER_ID.'\', \'ORDER\')');
        if($props['ADDRESS'])$DB -> Query('update b_sale_order_props_value set VALUE = \''.addslashes($vid).'\' where ID = ' . $props['ADDRESS']);
        else $DB->Query('insert into b_sale_order_props_value (ORDER_ID,ORDER_PROPS_ID,NAME,VALUE,CODE,ENTITY_ID,ENTITY_TYPE) VALUES('.$ORDER_ID.',7, \'Відділення\', \''.addslashes($vid).'\', \'ADDRESS\', \''.$ORDER_ID.'\', \'ORDER\')');
        if($props['CITY'])$DB -> Query('update b_sale_order_props_value set VALUE = \''.addslashes($cityName).'\' where ID = ' . $props['CITY']);
        else $DB->Query('insert into b_sale_order_props_value (ORDER_ID,ORDER_PROPS_ID,NAME,VALUE,CODE,ENTITY_ID,ENTITY_TYPE) VALUES('.$ORDER_ID.',5, \'Місто\', \''.addslashes($cityName).'\', \'CITY\', \''.$ORDER_ID.'\', \'ORDER\')');
    }

    # Чисто для лога
    $resOrder = $DB->Query('select * from b_sale_order_props_value where ORDER_ID = ' . $ORDER_ID);
    $findProps = [];
    while ($recordProp = $resOrder->Fetch())
        $findProps[] = $recordProp;

    # /Чисто для лога

    $result['status'] = 1;
    $result['order_id'] = $ORDER_ID;
    $result['msg'] = 'Заказ номер ' . $ORDER_ID . ' успешно создан.';


    if(isset($_SESSION['COUPON']))
    {
        $orderId = $ORDER_ID; // Замените на реальный ID заказа
        $coupon = $_SESSION['COUPON'];	//код купона, который нужно учесть в заказе
        $res = $DB -> Query('select * from b_sale_discount_coupon where COUPON = \''.$coupon.'\' and ACTIVE = \'Y\'');
        if($res=$res->Fetch())
        {
            if($res['COUPON'])
                $coupon = $res['COUPON'];
        }
        else
            $coupon=false;

        if($coupon)
        {
            $DB->Query('insert into raz_zam (UF_ORDER_ID,UF_USER_ID,UF_COUPON) values ('.$orderId.','.$uid.',\''.$coupon.'\')');

            $order = Order::load($orderId);
            $DB -> Query('update b_sale_discount set LID = \''.$order->getSiteId().'\' ');

            DiscountCouponsManager::init(
                DiscountCouponsManager::MODE_ORDER,
                [
                    "userId" => $order->getUserId(),
                    "orderId" => $orderId
                ]
            );
            DiscountCouponsManager::add($coupon);

            //DiscountCouponsManager::add($coupon);
            $discounts = $order->getDiscount();
            $discounts->setOrderRefresh(true);
            $r = $discounts->calculate();
            $discountData = $r->getData();

            if ($r->isSuccess() && ($discountData = $r->getData()) && !empty($discountData) && is_array($discountData))
            {
                $r = $order->applyDiscount($discountData);
            }

            $order->doFinalAction(true);
            $order->save();
            DiscountCouponsManager::delete($coupon);
        }

    }


    //sendNewEmailToClient($ORDER_ID);
    //sendNewSmsToClient($ORDER_ID);




    $order_id = $ORDER_ID;

    $DB->Query('insert into facebook_purchase (UF_ORDER_ID,UF_STATUS,UF_SEND_SMS) values ('.$order_id.',0,0)');

    $orderDB = $DB->Query('select * from b_sale_order where ID = ' . $order_id);
    if($order = $orderDB -> Fetch())
    {
        $uid = $order['USER_ID'];
        $user = CUser::GetByID($uid)->Fetch();
        $delivery = $DB->Query('select * from b_sale_delivery_srv where ID = ' . $order['DELIVERY_ID'])->Fetch();
        $pay = CSalePaySystem::GetByID($order['PAY_SYSTEM_ID']);

        if(CModule::IncludeModule('imaginweb.sms'))
            $phoneValue = CIWebSMS::MakePhoneNumber($user['PERSONAL_PHONE']);

        if(!$phoneValue || empty($phoneValue))
            $phoneValue = $user['PERSONAL_PHONE'];
        else
            $phoneValue = '+'.$phoneValue;

        if(!$phoneValue || empty($phoneValue))
        {
            $resPhone = $DB->Query('select * from b_sale_order_props_value where ORDER_ID = ' . $order_id . ' and ORDER_PROPS_ID = 3');
            if($resPhone = $resPhone->Fetch())
            {
                if(CModule::IncludeModule('imaginweb.sms'))
                    $phoneValue = CIWebSMS::MakePhoneNumber($resPhone['VALUE']);

                if(!$phoneValue)
                    $phoneValue = $resPhone['VALUE'];
                else
                    $phoneValue = '+'.$phoneValue;
            }

        }

        $items = [];
        $resBasket = $DB->Query('select * from b_sale_basket where ORDER_ID = ' . $order_id);
        $number = 1;
        while ($recordBasket = $resBasket->Fetch())
        {
            $link = CIBlockElement::GetByID($recordBasket['PRODUCT_ID'])->GetNext();
            $product = $DB->Query('select * from b_iblock_element where ID = ' . $recordBasket['PRODUCT_ID'])->Fetch();
            $items[] = [
                'number'=>$number,
                'name'=>$product['NAME'],
                'quantity'=>intval($recordBasket['QUANTITY']),
                'link'=>'https://stimma.ua'.$link['DETAIL_PAGE_URL'],
            ];
            $number++;
        }

        $bonuses = $order['PAYED'] == 'N' ? $order['SUM_PAID'] : 0;

        $chatIds = [];
        $find = CUser::GetList($by='ID', $or='ASC', ['!UF_CHAT_ID'=>false], ['SELECT'=>['UF_CHAT_ID']]);
        while ($record = $find->Fetch())
        {
            $chatIds[] = $record['UF_CHAT_ID'];
        }

        $DB->Query('insert into orders_1c (UF_ORDER_ID,UF_STATUS) values ('.$order_id.',\'N\')');

    }

}
else
    Bitrix\Main\Diag\Debug::writeToFile(-1, " cant create order " , '/debug_create_order.txt');

if(isset($_POST['sql_order']) && $order_id > 0)
    foreach($_POST['sql_order'] as $index => $sql)
        $DB->Query(str_replace('#ORDER_ID#',$order_id,$sql));


// Створюємо замовлення за стімзи
if($order_id > 0)
{
    $data = getOrderFor1C($order_id,'N',false);
    $stimsItems = [];
    foreach ($data['items'] as $index => $bItem)
    {
        if($bItem['stims'])
        {
            $stimsItems[] = $bItem;
            unset($data['items'][$index]);
        }
    }

    if(!empty($stimsItems) && !empty($data['items']))
    {
        $orderId = $data['order_id'];
        $order = Order::load($orderId);
        if ($order)
        {
            $siteId = $order->getSiteId();
            $userId = $order->getUserId();
            $currency = 'STI';
            $personTypeId = $order->getPersonTypeId();

            $basket = $order->getBasket();

            $bonusItems = [];

            // --- Разделяем товары по PROP_BONUS ---
            foreach ($basket as $basketItem)
            {
                $curr = $basketItem->getCurrency();
                if($curr != 'STI') continue;
                $productId = $basketItem->getProductId();
                $bonusItems[] = $basketItem;
            }

            if (!empty($bonusItems))
            {
                // --- Создаем бонусный заказ ---
                $bonusOrder = Sale\Order::create($siteId, $userId);
                $bonusOrder->setPersonTypeId($personTypeId);

                // Создаём корзину для бонусных товаров
                $bonusBasket = Sale\Basket::create($siteId);
                foreach ($bonusItems as $item)
                {
                    $newItem = $bonusBasket->createItem('catalog', $item->getProductId());

                    $findMain = $DB->Query('select * from b_iblock_element_property where IBLOCK_ELEMENT_ID = ' . $item->getProductId() . ' and IBLOCK_PROPERTY_ID = 390');
                    if($findMain = $findMain->Fetch())
                        $stimsProductId = $findMain['VALUE'];
                    else $stimsProductId = $item->getProductId();

                    $element = CIBlockElement::GetByID( $stimsProductId)->GetNextElement()->GetProperties();


                    $newId = $newItem->setFields([
                                                     'QUANTITY' => $item->getQuantity(),
                                                     'PRICE' => intval($element['PROP_BONUS_PRICE']['VALUE']),            // сохраняем цену
                                                     'BASE_PRICE' => intval($element['PROP_BONUS_PRICE']['VALUE']),   // сохраняем базовую цену
                                                     'DISCOUNT_PRICE' => $item->getDiscountPrice(),
                                                     'CURRENCY' => 'STI',
                                                     'LID' => $siteId,
                                                     'NAME' => $item->getField('NAME'),
                                                     'PRODUCT_PROVIDER_CLASS' => $item->getField('PRODUCT_PROVIDER_CLASS'),
                                                 ]);

                }

                $bonusOrder->setBasket($bonusBasket);

                // Копируем свойства
                $props = $order->getPropertyCollection();
                $bonusProps = $bonusOrder->getPropertyCollection();
                foreach ($props as $propItem)
                {
                    $propId = $propItem->getField('ORDER_PROPS_ID');
                    $value = $propItem->getValue();
                    $targetProp = $bonusProps->getItemByOrderPropertyId($propId);
                    if ($targetProp)
                    {
                        $targetProp->setValue($value);
                    }
                }

                // Доставка и оплата
                $shipmentCollection = $bonusOrder->getShipmentCollection();
                $shipment = $shipmentCollection->createItem();
                $shipment->setField('DELIVERY_NAME', 'Бонусная доставка');
                $shipmentItemCollection = $shipment->getShipmentItemCollection();
                foreach ($bonusBasket as $basketItem) {
                    $shipmentItem = $shipmentItemCollection->createItem($basketItem);
                    $shipmentItem->setQuantity($basketItem->getQuantity());
                }

                $paymentCollection = $bonusOrder->getPaymentCollection();
                $payment = $paymentCollection->createItem();
                $payment->setField('SUM', 0);
                $payment->setField('PAY_SYSTEM_NAME', 'Оплата стимзы');

                //$bonusOrder->setField('CURRENCY', 'STI');
                $bonusOrder->doFinalAction(true);

                // теперь ставим комментарий и сохраняем
                $bonusOrder->setField('COMMENTS', 'Бонусный заказ, создан из #' . $orderId);
                $bonusOrder->save();

                $bonusOrderId = $bonusOrder->getId();

                // --- Удаляем бонусные товары из основного заказа ---
                foreach ($bonusItems as $basketItem) {
                    $basket->getItemById($basketItem->getId())->delete();
                }

                $order->doFinalAction(true);
                $order->save();


                # Свойства
                $propsDBOrder = $DB->Query('select * from b_sale_order_props_value where ORDER_ID = ' . $orderId);
                $propsOrder = [];
                while ($recordOrder = $propsDBOrder->Fetch())
                    $propsOrder[$recordOrder['CODE']] = $recordOrder;


                $propsDBBonus = $DB->Query('select * from b_sale_order_props_value where ORDER_ID = ' . $bonusOrderId);
                $propsBonus = [];
                while ($recordBonus = $propsDBBonus->Fetch())
                    $propsBonus[$recordBonus['CODE']] = $recordBonus;

                foreach($propsOrder as $codeOrder => $propOrder)
                {
                    if(isset($propsBonus[$codeOrder]))
                        $DB -> Query('update b_sale_order_props_value set VALUE = \''.addslashes($propOrder['VALUE']).'\' where ID = ' . $propsBonus[$codeOrder]['ID']);
                    else
                        $DB->Query(
                            'insert into b_sale_order_props_value (ORDER_ID,ORDER_PROPS_ID,NAME,VALUE,CODE,ENTITY_ID,ENTITY_TYPE) 
                                        VALUES('.$bonusOrderId.','.$propOrder['ORDER_PROPS_ID'].', \''.$propOrder['NAME'].'\', \''.addslashes($propOrder['VALUE']).'\', \''.$propOrder['CODE'].'\', \''.$bonusOrderId.'\', \'ORDER\')');
                }
                # /Свойства

                // Лог для проверки
                //file_put_contents($_SERVER['DOCUMENT_ROOT'].'/local/log_bonus_orders.txt',
                //                  date('Y-m-d H:i:s') . " Основной заказ: {$orderId}, бонусный: {$bonusOrderId}\n", FILE_APPEND);

                $res = $DB->Query('select * from b_sale_basket where ORDER_ID = ' . $bonusOrderId);
                while ($record = $res->Fetch())
                {
                    $DB->Query('insert into basket_stims (UF_ID,UF_STIMS) values ('.$record['ID'].', '.intval($record['PRICE']).')');
                }

                $DB->Query('update b_sale_order set CURRENCY = \'STI\' where ID = '.$bonusOrderId);
                $DB->Query('insert into orders_1c (UF_ORDER_ID,UF_STATUS) values ('.$bonusOrderId.',\'N\')');
            }
        }
    }
    elseif(!empty($stimsItems) && empty($data['items']))
        $DB->Query('update b_sale_order set CURRENCY = \'STI\' where ID = '.$order_id);

}
// Отправка в 1с 

unset($_COOKIE['mik_gift']); 

global $APPLICATION;
$APPLICATION->RestartBuffer();
echo json_encode($result);
//echo json_encode($result1C);
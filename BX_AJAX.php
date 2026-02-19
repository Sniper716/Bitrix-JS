<?
// Подключаем пролог ядра Битрикс - обязательный файл для работы всех функций CMS
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
// Устанавливаем заголовок текущей страницы
$APPLICATION->SetTitle("AJAX");

   // Инициализируем JavaScript-библиотеку 'ajax' из ядра Битрикс
   CJSCore::Init(array('ajax'));
   // Уникальный идентификатор для нашего AJAX-запроса (защита от подделки)
   $sidAjax = 'testAjax';
   
// Проверяем, пришел ли AJAX-запрос с правильным идентификатором
if(isset($_REQUEST['ajax_form']) && $_REQUEST['ajax_form'] == $sidAjax){
   // Очищаем стандартный вывод буфера, чтобы отправить только наши данные (без шаблона сайта)
   $GLOBALS['APPLICATION']->RestartBuffer();
   // Преобразуем PHP-массив в JSON-объект для JavaScript и выводим его
   echo CUtil::PhpToJSObject(array(
            'RESULT' => 'HELLO',  // Данные, которые вернутся на страницу
            'ERROR' => ''          // Пустая строка, если ошибок нет
   ));
   // Завершаем выполнение скрипта, чтобы не подключать футер
   die();
}

?>
<!-- HTML-разметка для отображения результатов AJAX -->
<div class="group">
   <!-- Блок, в который будет выводиться результат (изначально скрыт) -->
   <div id="block"></div >
   <!-- Блок индикатора загрузки (показывается во время выполнения AJAX) -->
   <div id="process">wait ... </div >
</div>

<script>
   // Включаем режим отладки для BX.debug()
   window.BXDEBUG = true;
   
/**
 * Функция выполнения AJAX-запроса
 * Скрывает блок результата, показывает индикатор загрузки и отправляет запрос
 */
function DEMOLoad(){
   // Скрываем блок с результатом (если был виден)
   BX.hide(BX("block"));
   // Показываем индикатор загрузки
   BX.show(BX("process"));
   // Выполняем AJAX-запрос и ожидаем ответ в формате JSON
   BX.ajax.loadJSON(
      // Формируем URL текущей страницы с параметром ajax_form
      '<?=$APPLICATION->GetCurPage()?>?ajax_form=<?=$sidAjax?>',
      // Указываем функцию-обработчик ответа
      DEMOResponse
   );
}

/**
 * Функция-обработчик ответа от сервера
 * @param {Object} data - данные, полученные с сервера в формате JSON
 */
function DEMOResponse (data){
   // Выводим отладочную информацию в консоль браузера
   BX.debug('AJAX-DEMOResponse ', data);
   // Вставляем полученный текст (HELLO) в блок с id="block"
   BX("block").innerHTML = data.RESULT;
   // Показываем блок с результатом
   BX.show(BX("block"));
   // Скрываем индикатор загрузки
   BX.hide(BX("process"));
   
   // Генерируем пользовательское событие 'DEMOUpdate' для блока с результатом
   BX.onCustomEvent(
      BX(BX("block")),  // Элемент, для которого генерируется событие
      'DEMOUpdate'       // Название события
   );
}

// Выполняется после полной загрузки DOM-дерева
BX.ready(function(){
   /*
   // Закомментированный код: при событии DEMOUpdate выполнялась бы перезагрузка страницы
   BX.addCustomEvent(BX("block"), 'DEMOUpdate', function(){
      window.location.href = window.location.href;
   });
   */
   
   // Изначально скрываем оба блока: результат и индикатор загрузки
   BX.hide(BX("block"));
   BX.hide(BX("process"));
   
   // Назначаем обработчик клика для всех элементов с классом 'css_ajax'
   // Делегирование событий - обработчик вешается на document.body, но срабатывает только для элементов с классом 'css_ajax'
   BX.bindDelegate(
      document.body,          // Родительский элемент
      'click',                // Тип события
      {className: 'css_ajax'},// Селектор для фильтрации элементов
      function(e){            // Функция-обработчик
         // Кроссбраузерное получение объекта события
         if(!e)
            e = window.event;
         
         // Вызываем функцию AJAX-запроса
         DEMOLoad();
         // Отменяем стандартное действие браузера (например, переход по ссылке)
         return BX.PreventDefault(e);
      }
   );
   
});

</script>
<!-- Элемент, по которому нужно кликнуть для выполнения AJAX-запроса -->
<div class="css_ajax">click Me</div>

<?
// Подключаем эпилог ядра Битрикс - завершаем формирование страницы
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");
?>

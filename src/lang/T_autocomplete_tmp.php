<?php
class T {
	/**
	 * MainPage
	 * 
	 * @return string "Main page"
	 * @return string "Главная страница"
	 */
	public static function MainPage(...$argv): string { return ''; }

	/**
	 * Status_Title
	 * 
	 * @return string "Status"
	 * @return string "Статус"
	 */
	public static function Status_Title(...$argv): string { return ''; }

	/**
	 * Status_Success
	 * 
	 * @return string "Success"
	 * @return string "Успешно"
	 */
	public static function Status_Success(...$argv): string { return ''; }

	/**
	 * Status_Error
	 * 
	 * @return string "Error"
	 * @return string "Ошибка"
	 */
	public static function Status_Error(...$argv): string { return ''; }

	/**
	 * Status_Warning
	 * 
	 * @return string "Warning"
	 * @return string "Предупреждение"
	 */
	public static function Status_Warning(...$argv): string { return ''; }

	/**
	 * Status_Unknown
	 * 
	 * @return string "Unknown"
	 * @return string "Неизвестно"
	 */
	public static function Status_Unknown(...$argv): string { return ''; }

	/**
	 * Status_Maintenance
	 * 
	 * @return string "Maintenance"
	 * @return string "Тех. работы"
	 */
	public static function Status_Maintenance(...$argv): string { return ''; }

	/**
	 * Menu_Home
	 * 
	 * @return string "Home"
	 * @return string "Главная"
	 */
	public static function Menu_Home(...$argv): string { return ''; }

	/**
	 * Menu_ApiTokens
	 * 
	 * @return string "API"
	 * @return string "API"
	 */
	public static function Menu_ApiTokens(...$argv): string { return ''; }

	/**
	 * Menu_Maintenances
	 * 
	 * @return string "Maintenances"
	 * @return string ""
	 */
	public static function Menu_Maintenances(...$argv): string { return ''; }

	/**
	 * Menu_Events
	 * 
	 * @return string "Events"
	 * @return string "События"
	 */
	public static function Menu_Events(...$argv): string { return ''; }

	/**
	 * Worker_Menu
	 * 
	 * @return string "Workers"
	 * @return string "Обработчики"
	 */
	public static function Worker_Menu(...$argv): string { return ''; }

	/**
	 * Worker_PageTitle
	 * 
	 * @return string "Workers"
	 * @return string "Обработчики"
	 */
	public static function Worker_PageTitle(...$argv): string { return ''; }

	/**
	 * Worker_Permissions_Access
	 * 
	 * @return string "Access"
	 * @return string "Доступ"
	 */
	public static function Worker_Permissions_Access(...$argv): string { return ''; }

	/**
	 * Worker_Permissions_Secret
	 * 
	 * @return string "Worker key hash"
	 * @return string "Ключ обработчика"
	 */
	public static function Worker_Permissions_Secret(...$argv): string { return ''; }

	/**
	 * Worker_Permissions_Create
	 * 
	 * @return string "Create worker"
	 * @return string "Создание обработчика"
	 */
	public static function Worker_Permissions_Create(...$argv): string { return ''; }

	/**
	 * Worker_Table_Title
	 * 
	 * @return string "Title"
	 * @return string "Название"
	 */
	public static function Worker_Table_Title(...$argv): string { return ''; }

	/**
	 * Worker_Table_LastActiveTime
	 * 
	 * @return string "Last active time"
	 * @return string "Время последнего обращения"
	 */
	public static function Worker_Table_LastActiveTime(...$argv): string { return ''; }

	/**
	 * Worker_Table_CreateTime
	 * 
	 * @return string "Create time"
	 * @return string "Время создания"
	 */
	public static function Worker_Table_CreateTime(...$argv): string { return ''; }

	/**
	 * Worker_Table_UpdateTime
	 * 
	 * @return string "Update time"
	 * @return string "Время обновления"
	 */
	public static function Worker_Table_UpdateTime(...$argv): string { return ''; }

	/**
	 * Worker_Table_ProtocolVersion
	 * 
	 * @return string "Protocol version"
	 * @return string "Версия протокола"
	 */
	public static function Worker_Table_ProtocolVersion(...$argv): string { return ''; }

	/**
	 * Worker_Table_WorkerVersion
	 * 
	 * @return string "Worker version"
	 * @return string "Версия обработчика"
	 */
	public static function Worker_Table_WorkerVersion(...$argv): string { return ''; }

	/**
	 * Worker_Table_Actions
	 * 
	 * @return string "Actions"
	 * @return string "Действия"
	 */
	public static function Worker_Table_Actions(...$argv): string { return ''; }

	/**
	 * Worker_Table_Delete
	 * 
	 * @return string "Delete"
	 * @return string "Удалить"
	 */
	public static function Worker_Table_Delete(...$argv): string { return ''; }

	/**
	 * Worker_Delete_Title
	 * 
	 * @return string "Removing the worker"
	 * @return string "Удаление обработчика"
	 */
	public static function Worker_Delete_Title(...$argv): string { return ''; }

	/**
	 * Worker_Delete_Confirmation
	 * 
	 * @return string "Are you sure you want to delete the worker {title}?"
	 * @return string "Вы уверены, что хотите удалить обработчик {title}?"
	 */
	public static function Worker_Delete_Confirmation(...$argv): string { return ''; }

	/**
	 * Worker_Delete_WorkerNotFound
	 * 
	 * @return string "Worker not found"
	 * @return string "Обработчик не найден"
	 */
	public static function Worker_Delete_WorkerNotFound(...$argv): string { return ''; }

	/**
	 * Worker_Delete_PermissionDenied
	 * 
	 * @return string "You don\'t have permission to delete this worker"
	 * @return string "У вас нет прав на удаление этого обработчика"
	 */
	public static function Worker_Delete_PermissionDenied(...$argv): string { return ''; }

	/**
	 * Worker_Edit_CreateTitle
	 * 
	 * @return string "Create worker"
	 * @return string "Создание обработчика"
	 */
	public static function Worker_Edit_CreateTitle(...$argv): string { return ''; }

	/**
	 * Worker_Edit_EditTitle
	 * 
	 * @return string "Edit worker &quot;%s&quot; [ID=%d]"
	 * @return string "Редактирование обработчика &laquo;%s&raquo; [ID=%d]"
	 */
	public static function Worker_Edit_EditTitle(...$argv): string { return ''; }

	/**
	 * Worker_Edit_Title
	 * 
	 * @return string "Title"
	 * @return string "Название"
	 */
	public static function Worker_Edit_Title(...$argv): string { return ''; }

	/**
	 * Worker_Edit_LastActiveTime
	 * 
	 * @return string "Last active time"
	 * @return string "Время последнего обращения"
	 */
	public static function Worker_Edit_LastActiveTime(...$argv): string { return ''; }

	/**
	 * Worker_Edit_CreateTime
	 * 
	 * @return string "Create time"
	 * @return string "Время создания"
	 */
	public static function Worker_Edit_CreateTime(...$argv): string { return ''; }

	/**
	 * Worker_Edit_UpdateTime
	 * 
	 * @return string "Update time"
	 * @return string "Время обновления"
	 */
	public static function Worker_Edit_UpdateTime(...$argv): string { return ''; }

	/**
	 * Worker_Edit_WorkerKeyHash
	 * 
	 * @return string "Worker key hash"
	 * @return string "Ключ обработчика"
	 */
	public static function Worker_Edit_WorkerKeyHash(...$argv): string { return ''; }

	/**
	 * Worker_Edit_WorkerThreads
	 * 
	 * @return string "Worker threads"
	 * @return string "Количество потоков"
	 */
	public static function Worker_Edit_WorkerThreads(...$argv): string { return ''; }

	/**
	 * Worker_Edit_JobsGetTimeout
	 * 
	 * @return string "Jobs get timeout"
	 * @return string "Таймаут получения задач"
	 */
	public static function Worker_Edit_JobsGetTimeout(...$argv): string { return ''; }

	/**
	 * Worker_Edit_LoopTimeout
	 * 
	 * @return string "Loop timeout"
	 * @return string "Таймаут цикла"
	 */
	public static function Worker_Edit_LoopTimeout(...$argv): string { return ''; }

	/**
	 * Worker_Edit_ResponseSendTimeout
	 * 
	 * @return string "Response send timeout"
	 * @return string "Таймаут отправки ответа"
	 */
	public static function Worker_Edit_ResponseSendTimeout(...$argv): string { return ''; }

	/**
	 * Worker_Edit_LogsWriteTimeout
	 * 
	 * @return string "Logs write timeout"
	 * @return string "Таймаут записи логов"
	 */
	public static function Worker_Edit_LogsWriteTimeout(...$argv): string { return ''; }

	/**
	 * Worker_Edit_ProtocolVersion
	 * 
	 * @return string "Protocol version"
	 * @return string "Версия протокола"
	 */
	public static function Worker_Edit_ProtocolVersion(...$argv): string { return ''; }

	/**
	 * Worker_Edit_WorkerVersion
	 * 
	 * @return string "Worker version"
	 * @return string "Версия обработчика"
	 */
	public static function Worker_Edit_WorkerVersion(...$argv): string { return ''; }

	/**
	 * Worker_Edit_ChangeButton
	 * 
	 * @return string "Update"
	 * @return string "Изменить"
	 */
	public static function Worker_Edit_ChangeButton(...$argv): string { return ''; }

	/**
	 * Worker_Edit_CreateButton
	 * 
	 * @return string "Create"
	 * @return string "Создать"
	 */
	public static function Worker_Edit_CreateButton(...$argv): string { return ''; }

	/**
	 * Worker_Edit_NameLengthError
	 * 
	 * @return string "Name length must be between 2 and 255 characters"
	 * @return string "Название должно быть от 2 до 255 символов"
	 */
	public static function Worker_Edit_NameLengthError(...$argv): string { return ''; }

	/**
	 * Worker_Edit_WorkerNotFound
	 * 
	 * @return string "Worker not found"
	 * @return string "Обработчик не найден"
	 */
	public static function Worker_Edit_WorkerNotFound(...$argv): string { return ''; }

	/**
	 * Worker_Edit_PermissionDenied
	 * 
	 * @return string "You don\'t have permission to edit this worker"
	 * @return string "У вас нет прав на редактирование этого обработчика"
	 */
	public static function Worker_Edit_PermissionDenied(...$argv): string { return ''; }

	/**
	 * Worker_Edit_NotingChanged
	 * 
	 * @return string "Nothing changed"
	 * @return string "Ничего не изменилось"
	 */
	public static function Worker_Edit_NotingChanged(...$argv): string { return ''; }

	/**
	 * Worker_Edit_RestartButton
	 * 
	 * @return string "Restart"
	 * @return string "Перезапустить"
	 */
	public static function Worker_Edit_RestartButton(...$argv): string { return ''; }

	/**
	 * Worker_Update_GlobalTitle
	 * 
	 * @return string "Worker target version"
	 * @return string "Целевая версия обработчика"
	 */
	public static function Worker_Update_GlobalTitle(...$argv): string { return ''; }

	/**
	 * Worker_Update_GlobalHint
	 * 
	 * @return string "Go workers with AUTO_UPDATE=true pull this GitHub release tag when their reported version differs. Leave empty to disable. Per-worker override wins when set."
	 * @return string "Go-воркеры с AUTO_UPDATE=true скачают этот тег с GitHub Releases, если версия другая. Пусто — не принуждать. Override на воркере имеет приоритет."
	 */
	public static function Worker_Update_GlobalHint(...$argv): string { return ''; }

	/**
	 * Worker_Update_OpenButton
	 * 
	 * @return string "Target version"
	 * @return string "Целевая версия"
	 */
	public static function Worker_Update_OpenButton(...$argv): string { return ''; }

	/**
	 * Worker_Update_DesiredVersion
	 * 
	 * @return string "Desired version"
	 * @return string "Целевая версия"
	 */
	public static function Worker_Update_DesiredVersion(...$argv): string { return ''; }

	/**
	 * Worker_Update_SaveGlobal
	 * 
	 * @return string "Save target version"
	 * @return string "Сохранить целевую версию"
	 */
	public static function Worker_Update_SaveGlobal(...$argv): string { return ''; }

	/**
	 * Worker_Update_GlobalSaved
	 * 
	 * @return string "Target worker version saved"
	 * @return string "Целевая версия обработчика сохранена"
	 */
	public static function Worker_Update_GlobalSaved(...$argv): string { return ''; }

	/**
	 * Worker_Update_OverrideVersion
	 * 
	 * @return string "Desired worker version (override)"
	 * @return string "Целевая версия обработчика (override)"
	 */
	public static function Worker_Update_OverrideVersion(...$argv): string { return ''; }

	/**
	 * Worker_Update_OverridePlaceholder
	 * 
	 * @return string "empty = use global"
	 * @return string "пусто = глобальная"
	 */
	public static function Worker_Update_OverridePlaceholder(...$argv): string { return ''; }

	/**
	 * Worker_Update_EffectiveDesired
	 * 
	 * @return string "Effective target: %s"
	 * @return string "Эффективная цель: %s"
	 */
	public static function Worker_Update_EffectiveDesired(...$argv): string { return ''; }

	/**
	 * Worker_Update_RequestNow
	 * 
	 * @return string "Update worker now"
	 * @return string "Обновить обработчик сейчас"
	 */
	public static function Worker_Update_RequestNow(...$argv): string { return ''; }

	/**
	 * Worker_Update_Requested
	 * 
	 * @return string "Update queued — worker will pull on the next jobs sync"
	 * @return string "Обновление поставлено в очередь — воркер подтянет на следующей синхронизации задач"
	 */
	public static function Worker_Update_Requested(...$argv): string { return ''; }

	/**
	 * Worker_Create_PermissionDenied
	 * 
	 * @return string "You don\'t have permission to create a worker"
	 * @return string "У вас нет прав на создание обработчика"
	 */
	public static function Worker_Create_PermissionDenied(...$argv): string { return ''; }

	/**
	 * Monitor_Menu
	 * 
	 * @return string "Monitors"
	 * @return string "Мониторы"
	 */
	public static function Monitor_Menu(...$argv): string { return ''; }

	/**
	 * Monitor_PageTitle
	 * 
	 * @return string "Monitors"
	 * @return string "Мониторы"
	 */
	public static function Monitor_PageTitle(...$argv): string { return ''; }

	/**
	 * Monitor_Permissions_Access
	 * 
	 * @return string "Access"
	 * @return string "Доступ"
	 */
	public static function Monitor_Permissions_Access(...$argv): string { return ''; }

	/**
	 * Monitor_Permissions_Create
	 * 
	 * @return string "Create monitor"
	 * @return string "Создание монитора"
	 */
	public static function Monitor_Permissions_Create(...$argv): string { return ''; }

	/**
	 * Monitor_Permissions_Folder
	 * 
	 * @return string "Folder"
	 * @return string "Папка"
	 */
	public static function Monitor_Permissions_Folder(...$argv): string { return ''; }

	/**
	 * Monitor_Permissions_Monitor
	 * 
	 * @return string "Monitor"
	 * @return string "Монитор"
	 */
	public static function Monitor_Permissions_Monitor(...$argv): string { return ''; }

	/**
	 * Monitor_Copy_PermissionDenied
	 * 
	 * @return string "You don\'t have permission to copy this monitor"
	 * @return string "У вас нет прав на копирование этого монитора"
	 */
	public static function Monitor_Copy_PermissionDenied(...$argv): string { return ''; }

	/**
	 * Monitor_Copy_MonitorNotFound
	 * 
	 * @return string "Monitor not found"
	 * @return string "Монитор не найден"
	 */
	public static function Monitor_Copy_MonitorNotFound(...$argv): string { return ''; }

	/**
	 * Monitor_Table_Title
	 * 
	 * @return string "Title"
	 * @return string "Название"
	 */
	public static function Monitor_Table_Title(...$argv): string { return ''; }

	/**
	 * Monitor_Table_Status
	 * 
	 * @return string "Status"
	 * @return string "Статус"
	 */
	public static function Monitor_Table_Status(...$argv): string { return ''; }

	/**
	 * Monitor_Table_Type
	 * 
	 * @return string "Type"
	 * @return string "Тип"
	 */
	public static function Monitor_Table_Type(...$argv): string { return ''; }

	/**
	 * Monitor_Table_CreateTime
	 * 
	 * @return string "Create time"
	 * @return string "Время создания"
	 */
	public static function Monitor_Table_CreateTime(...$argv): string { return ''; }

	/**
	 * Monitor_Table_UpdateTime
	 * 
	 * @return string "Update time"
	 * @return string "Время обновления"
	 */
	public static function Monitor_Table_UpdateTime(...$argv): string { return ''; }

	/**
	 * Monitor_Table_Actions
	 * 
	 * @return string "Actions"
	 * @return string "Действия"
	 */
	public static function Monitor_Table_Actions(...$argv): string { return ''; }

	/**
	 * Monitor_Table_Delete
	 * 
	 * @return string "Delete"
	 * @return string "Удалить"
	 */
	public static function Monitor_Table_Delete(...$argv): string { return ''; }

	/**
	 * Monitor_Table_Edit
	 * 
	 * @return string "Edit"
	 * @return string "Редактировать"
	 */
	public static function Monitor_Table_Edit(...$argv): string { return ''; }

	/**
	 * Monitor_Table_Copy
	 * 
	 * @return string "Copy"
	 * @return string "Копировать"
	 */
	public static function Monitor_Table_Copy(...$argv): string { return ''; }

	/**
	 * Monitor_Table_Root
	 * 
	 * @return string "Home"
	 * @return string "Главная"
	 */
	public static function Monitor_Table_Root(...$argv): string { return ''; }

	/**
	 * Monitor_Delete_Title
	 * 
	 * @return string "Removing the monitor"
	 * @return string "Удаление монитора"
	 */
	public static function Monitor_Delete_Title(...$argv): string { return ''; }

	/**
	 * Monitor_Delete_Confirmation
	 * 
	 * @return string "Are you sure you want to delete the monitor {title}?"
	 * @return string "Вы уверены, что хотите удалить монитор {title}?"
	 */
	public static function Monitor_Delete_Confirmation(...$argv): string { return ''; }

	/**
	 * Monitor_Delete_MonitorNotFound
	 * 
	 * @return string "Monitor not found"
	 * @return string "Монитор не найден"
	 */
	public static function Monitor_Delete_MonitorNotFound(...$argv): string { return ''; }

	/**
	 * Monitor_Delete_PermissionDenied
	 * 
	 * @return string "You don\'t have permission to delete this monitor"
	 * @return string "У вас нет прав на удаление этого монитора"
	 */
	public static function Monitor_Delete_PermissionDenied(...$argv): string { return ''; }

	/**
	 * Monitor_Delete_MonitorFolderNotEmpty
	 * 
	 * @return string "This monitor folder is not empty"
	 * @return string "Папка монитора не пустая"
	 */
	public static function Monitor_Delete_MonitorFolderNotEmpty(...$argv): string { return ''; }

	/**
	 * Monitor_Expire_Title
	 * 
	 * @return string "SSL certificate expires"
	 * @return string "Истекает SSL Сертификат"
	 */
	public static function Monitor_Expire_Title(...$argv): string { return ''; }

	/**
	 * Monitor_Expire_Text
	 * 
	 * @return string "SSL certificate %s expires in %d %s"
	 * @return string "Сертификат SSL %s истекает через %d %s"
	 */
	public static function Monitor_Expire_Text(...$argv): string { return ''; }

	/**
	 * Monitor_Expire_Day
	 * 
	 * @return string "day"
	 * @return string "день"
	 */
	public static function Monitor_Expire_Day(...$argv): string { return ''; }

	/**
	 * Monitor_Expire_Days
	 * 
	 * @return string "days"
	 * @return string "дня"
	 */
	public static function Monitor_Expire_Days(...$argv): string { return ''; }

	/**
	 * Monitor_Expire_Days5
	 * 
	 * @return string "days"
	 * @return string "дней"
	 */
	public static function Monitor_Expire_Days5(...$argv): string { return ''; }

	/**
	 * Monitor_DomainExpire_Title
	 * 
	 * @return string "Domain expires"
	 * @return string "Истекает домен"
	 */
	public static function Monitor_DomainExpire_Title(...$argv): string { return ''; }

	/**
	 * Monitor_DomainExpire_TitleExpired
	 * 
	 * @return string "Domain expired"
	 * @return string "Домен истёк"
	 */
	public static function Monitor_DomainExpire_TitleExpired(...$argv): string { return ''; }

	/**
	 * Monitor_DomainExpire_Text
	 * 
	 * @return string "Domain %s expires in %d %s"
	 * @return string "Домен %s истекает через %d %s"
	 */
	public static function Monitor_DomainExpire_Text(...$argv): string { return ''; }

	/**
	 * Monitor_DomainExpire_TextExpired
	 * 
	 * @return string "Domain %s has expired"
	 * @return string "Домен %s уже истёк"
	 */
	public static function Monitor_DomainExpire_TextExpired(...$argv): string { return ''; }

	/**
	 * Monitor_DomainExpire_Day
	 * 
	 * @return string "day"
	 * @return string "день"
	 */
	public static function Monitor_DomainExpire_Day(...$argv): string { return ''; }

	/**
	 * Monitor_DomainExpire_Days
	 * 
	 * @return string "days"
	 * @return string "дня"
	 */
	public static function Monitor_DomainExpire_Days(...$argv): string { return ''; }

	/**
	 * Monitor_DomainExpire_Days5
	 * 
	 * @return string "days"
	 * @return string "дней"
	 */
	public static function Monitor_DomainExpire_Days5(...$argv): string { return ''; }

	/**
	 * Monitor_Edit_CreateTitle
	 * 
	 * @return string "Create monitor"
	 * @return string "Создание монитора"
	 */
	public static function Monitor_Edit_CreateTitle(...$argv): string { return ''; }

	/**
	 * Monitor_Edit_EditTitle
	 * 
	 * @return string "Edit monitor &quot;%s&quot; [ID=%d]"
	 * @return string "Редактирование монитора &laquo;%s&raquo; [ID=%d]"
	 */
	public static function Monitor_Edit_EditTitle(...$argv): string { return ''; }

	/**
	 * Monitor_Edit_Title
	 * 
	 * @return string "Title"
	 * @return string "Название"
	 */
	public static function Monitor_Edit_Title(...$argv): string { return ''; }

	/**
	 * Monitor_Edit_Type
	 * 
	 * @return string "Type"
	 * @return string "Тип"
	 */
	public static function Monitor_Edit_Type(...$argv): string { return ''; }

	/**
	 * Monitor_Edit_Status
	 * 
	 * @return string "Status"
	 * @return string "Статус"
	 */
	public static function Monitor_Edit_Status(...$argv): string { return ''; }

	/**
	 * Monitor_Edit_ApiEnabled
	 * 
	 * @return string "Expose in /api/v1/status/"
	 * @return string "Отдавать в /api/v1/status/"
	 */
	public static function Monitor_Edit_ApiEnabled(...$argv): string { return ''; }

	/**
	 * Monitor_Edit_ApiDescriptionRu
	 * 
	 * @return string "Description (Russian)"
	 * @return string "Описание (русский)"
	 */
	public static function Monitor_Edit_ApiDescriptionRu(...$argv): string { return ''; }

	/**
	 * Monitor_Edit_ApiDescriptionEn
	 * 
	 * @return string "Description (English)"
	 * @return string "Описание (английский)"
	 */
	public static function Monitor_Edit_ApiDescriptionEn(...$argv): string { return ''; }

	/**
	 * Monitor_Edit_CreateTime
	 * 
	 * @return string "Create time"
	 * @return string "Время создания"
	 */
	public static function Monitor_Edit_CreateTime(...$argv): string { return ''; }

	/**
	 * Monitor_Edit_UpdateTime
	 * 
	 * @return string "Update time"
	 * @return string "Время обновления"
	 */
	public static function Monitor_Edit_UpdateTime(...$argv): string { return ''; }

	/**
	 * Monitor_Edit_Url
	 * 
	 * @return string "URL"
	 * @return string "Ссылка"
	 */
	public static function Monitor_Edit_Url(...$argv): string { return ''; }

	/**
	 * Monitor_Edit_Host
	 * 
	 * @return string "Host"
	 * @return string "Хост"
	 */
	public static function Monitor_Edit_Host(...$argv): string { return ''; }

	/**
	 * Monitor_Edit_Port
	 * 
	 * @return string "Port"
	 * @return string "Порт"
	 */
	public static function Monitor_Edit_Port(...$argv): string { return ''; }

	/**
	 * Monitor_Edit_PortProtocol
	 * 
	 * @return string "Port protocol"
	 * @return string "Протокол порта"
	 */
	public static function Monitor_Edit_PortProtocol(...$argv): string { return ''; }

	/**
	 * Monitor_Edit_PortRequired
	 * 
	 * @return string "Port must be between 1 and 65535"
	 * @return string "Порт должен быть от 1 до 65535"
	 */
	public static function Monitor_Edit_PortRequired(...$argv): string { return ''; }

	/**
	 * Monitor_Edit_Method
	 * 
	 * @return string "Method"
	 * @return string "Метод запроса"
	 */
	public static function Monitor_Edit_Method(...$argv): string { return ''; }

	/**
	 * Monitor_Edit_RequestHeaders
	 * 
	 * @return string "HTTP headers (one per line: Key: Value)"
	 * @return string "HTTP заголовки (по одному на строку: Key: Value)"
	 */
	public static function Monitor_Edit_RequestHeaders(...$argv): string { return ''; }

	/**
	 * Monitor_Edit_RequestBody
	 * 
	 * @return string "Request body"
	 * @return string "Тело запроса"
	 */
	public static function Monitor_Edit_RequestBody(...$argv): string { return ''; }

	/**
	 * Monitor_Edit_HttpBodyEncoding
	 * 
	 * @return string "Body encoding"
	 * @return string "Кодировка тела"
	 */
	public static function Monitor_Edit_HttpBodyEncoding(...$argv): string { return ''; }

	/**
	 * Monitor_Edit_AuthMethod
	 * 
	 * @return string "Authentication"
	 * @return string "Авторизация"
	 */
	public static function Monitor_Edit_AuthMethod(...$argv): string { return ''; }

	/**
	 * Monitor_Edit_BasicAuthUser
	 * 
	 * @return string "Basic auth username"
	 * @return string "Basic: логин"
	 */
	public static function Monitor_Edit_BasicAuthUser(...$argv): string { return ''; }

	/**
	 * Monitor_Edit_BasicAuthPass
	 * 
	 * @return string "Basic auth password"
	 * @return string "Basic: пароль"
	 */
	public static function Monitor_Edit_BasicAuthPass(...$argv): string { return ''; }

	/**
	 * Monitor_Edit_BearerToken
	 * 
	 * @return string "Bearer token"
	 * @return string "Bearer-токен"
	 */
	public static function Monitor_Edit_BearerToken(...$argv): string { return ''; }

	/**
	 * Monitor_Edit_OAuthClientId
	 * 
	 * @return string "OAuth client ID"
	 * @return string "OAuth client ID"
	 */
	public static function Monitor_Edit_OAuthClientId(...$argv): string { return ''; }

	/**
	 * Monitor_Edit_OAuthClientSecret
	 * 
	 * @return string "OAuth client secret"
	 * @return string "OAuth client secret"
	 */
	public static function Monitor_Edit_OAuthClientSecret(...$argv): string { return ''; }

	/**
	 * Monitor_Edit_OAuthTokenUrl
	 * 
	 * @return string "OAuth token URL"
	 * @return string "OAuth token URL"
	 */
	public static function Monitor_Edit_OAuthTokenUrl(...$argv): string { return ''; }

	/**
	 * Monitor_Edit_OAuthScopes
	 * 
	 * @return string "OAuth scopes"
	 * @return string "OAuth scopes"
	 */
	public static function Monitor_Edit_OAuthScopes(...$argv): string { return ''; }

	/**
	 * Monitor_Edit_OAuthAudience
	 * 
	 * @return string "OAuth audience"
	 * @return string "OAuth audience"
	 */
	public static function Monitor_Edit_OAuthAudience(...$argv): string { return ''; }

	/**
	 * Monitor_Edit_OAuthAuthMethod
	 * 
	 * @return string "OAuth client auth method"
	 * @return string "Метод OAuth client auth"
	 */
	public static function Monitor_Edit_OAuthAuthMethod(...$argv): string { return ''; }

	/**
	 * Monitor_Edit_HttpTlsCa
	 * 
	 * @return string "TLS CA (PEM)"
	 * @return string "TLS CA (PEM)"
	 */
	public static function Monitor_Edit_HttpTlsCa(...$argv): string { return ''; }

	/**
	 * Monitor_Edit_HttpTlsCert
	 * 
	 * @return string "Client certificate (PEM)"
	 * @return string "Клиентский сертификат (PEM)"
	 */
	public static function Monitor_Edit_HttpTlsCert(...$argv): string { return ''; }

	/**
	 * Monitor_Edit_HttpTlsKey
	 * 
	 * @return string "Client private key (PEM)"
	 * @return string "Клиентский ключ (PEM)"
	 */
	public static function Monitor_Edit_HttpTlsKey(...$argv): string { return ''; }

	/**
	 * Monitor_Edit_CacheBust
	 * 
	 * @return string "Cache bust (append _=timestamp)"
	 * @return string "Cache bust (добавить _=timestamp)"
	 */
	public static function Monitor_Edit_CacheBust(...$argv): string { return ''; }

	/**
	 * Monitor_Edit_Keyword
	 * 
	 * @return string "Keyword"
	 * @return string "Ключевое слово"
	 */
	public static function Monitor_Edit_Keyword(...$argv): string { return ''; }

	/**
	 * Monitor_Edit_KeywordInvert
	 * 
	 * @return string "Invert keyword (fail if found)"
	 * @return string "Инвертировать (FAIL если найдено)"
	 */
	public static function Monitor_Edit_KeywordInvert(...$argv): string { return ''; }

	/**
	 * Monitor_Edit_SmtpSecurity
	 * 
	 * @return string "SMTP security"
	 * @return string "SMTP security"
	 */
	public static function Monitor_Edit_SmtpSecurity(...$argv): string { return ''; }

	/**
	 * Monitor_Edit_NtpMaxOffsetMs
	 * 
	 * @return string "Max NTP offset (ms, 0 = ignore)"
	 * @return string "Макс. NTP offset (мс, 0 = не проверять)"
	 */
	public static function Monitor_Edit_NtpMaxOffsetMs(...$argv): string { return ''; }

	/**
	 * Monitor_Edit_DbName
	 * 
	 * @return string "Database name"
	 * @return string "Имя БД"
	 */
	public static function Monitor_Edit_DbName(...$argv): string { return ''; }

	/**
	 * Monitor_Edit_DbQuery
	 * 
	 * @return string "SQL query (optional)"
	 * @return string "SQL-запрос (опционально)"
	 */
	public static function Monitor_Edit_DbQuery(...$argv): string { return ''; }

	/**
	 * Monitor_Edit_DbExpected
	 * 
	 * @return string "Expected query result (optional)"
	 * @return string "Ожидаемый результат (опционально)"
	 */
	public static function Monitor_Edit_DbExpected(...$argv): string { return ''; }

	/**
	 * Monitor_Edit_DbUsername
	 * 
	 * @return string "Database username"
	 * @return string "Пользователь БД"
	 */
	public static function Monitor_Edit_DbUsername(...$argv): string { return ''; }

	/**
	 * Monitor_Edit_DbPassword
	 * 
	 * @return string "Database password"
	 * @return string "Пароль БД"
	 */
	public static function Monitor_Edit_DbPassword(...$argv): string { return ''; }

	/**
	 * Monitor_Edit_Timeout
	 * 
	 * @return string "Request timeout"
	 * @return string "Таймаут запроса в секундах"
	 */
	public static function Monitor_Edit_Timeout(...$argv): string { return ''; }

	/**
	 * Monitor_Edit_MaxRedirects
	 * 
	 * @return string "Max redirects"
	 * @return string "Максимум переходов"
	 */
	public static function Monitor_Edit_MaxRedirects(...$argv): string { return ''; }

	/**
	 * Monitor_Edit_RepeatSeconds
	 * 
	 * @return string "Repeat seconds"
	 * @return string "Частота опроса в секундах"
	 */
	public static function Monitor_Edit_RepeatSeconds(...$argv): string { return ''; }

	/**
	 * Monitor_Edit_SSLVerify
	 * 
	 * @return string "SSL verify"
	 * @return string "Валидация SSL"
	 */
	public static function Monitor_Edit_SSLVerify(...$argv): string { return ''; }

	/**
	 * Monitor_Edit_SSLVerifyHost
	 * 
	 * @return string "SSL verify host"
	 * @return string "Валидация домена SSL"
	 */
	public static function Monitor_Edit_SSLVerifyHost(...$argv): string { return ''; }

	/**
	 * Monitor_Edit_SSLCertExpireAlert
	 * 
	 * @return string "SSL certificate expire notifications"
	 * @return string "Уведомления о истечении срока действия сертификата"
	 */
	public static function Monitor_Edit_SSLCertExpireAlert(...$argv): string { return ''; }

	/**
	 * Monitor_Edit_SSLCertExpireAlertDays
	 * 
	 * @return string "Notify how many days before TLS certificate expiry"
	 * @return string "За сколько дней до истечения TLS-сертификата уведомлять"
	 */
	public static function Monitor_Edit_SSLCertExpireAlertDays(...$argv): string { return ''; }

	/**
	 * Monitor_Edit_Domain
	 * 
	 * @return string "Domain"
	 * @return string "Домен"
	 */
	public static function Monitor_Edit_Domain(...$argv): string { return ''; }

	/**
	 * Monitor_Edit_DomainExpireAlertDays
	 * 
	 * @return string "Fail when days until expiry is at most"
	 * @return string "FAIL, если дней до истечения не больше"
	 */
	public static function Monitor_Edit_DomainExpireAlertDays(...$argv): string { return ''; }

	/**
	 * Monitor_Edit_DnsRecordType
	 * 
	 * @return string "DNS record type"
	 * @return string "Тип DNS-записи"
	 */
	public static function Monitor_Edit_DnsRecordType(...$argv): string { return ''; }

	/**
	 * Monitor_Edit_DnsName
	 * 
	 * @return string "DNS name"
	 * @return string "Имя / домен"
	 */
	public static function Monitor_Edit_DnsName(...$argv): string { return ''; }

	/**
	 * Monitor_Edit_DnsResolver
	 * 
	 * @return string "DNS resolver (empty = system)"
	 * @return string "DNS-резолвер (пусто = системный)"
	 */
	public static function Monitor_Edit_DnsResolver(...$argv): string { return ''; }

	/**
	 * Monitor_Edit_DnsResolverPreset
	 * 
	 * @return string "DNS resolver preset"
	 * @return string "Пресет DNS-резолвера"
	 */
	public static function Monitor_Edit_DnsResolverPreset(...$argv): string { return ''; }

	/**
	 * Monitor_Edit_DnsResolverPort
	 * 
	 * @return string "Resolver port"
	 * @return string "Порт резолвера"
	 */
	public static function Monitor_Edit_DnsResolverPort(...$argv): string { return ''; }

	/**
	 * Monitor_Edit_DnsTransport
	 * 
	 * @return string "DNS transport"
	 * @return string "Транспорт DNS"
	 */
	public static function Monitor_Edit_DnsTransport(...$argv): string { return ''; }

	/**
	 * Monitor_Edit_DnsDohUrl
	 * 
	 * @return string "DoH URL"
	 * @return string "URL DoH"
	 */
	public static function Monitor_Edit_DnsDohUrl(...$argv): string { return ''; }

	/**
	 * Monitor_Edit_DnsDohPreset
	 * 
	 * @return string "DoH preset"
	 * @return string "Пресет DoH"
	 */
	public static function Monitor_Edit_DnsDohPreset(...$argv): string { return ''; }

	/**
	 * Monitor_Edit_DnsMatchMode
	 * 
	 * @return string "Match mode"
	 * @return string "Режим сравнения"
	 */
	public static function Monitor_Edit_DnsMatchMode(...$argv): string { return ''; }

	/**
	 * Monitor_Edit_DnsExpected
	 * 
	 * @return string "Expected values (one per line)"
	 * @return string "Ожидаемые значения (по одному на строку)"
	 */
	public static function Monitor_Edit_DnsExpected(...$argv): string { return ''; }

	/**
	 * Monitor_Edit_DnsExpectedHint
	 * 
	 * @return string "A/AAAA: IP addresses. CNAME/NS: hostnames. MX: \"10 mail.example.com\" or hostname depending on match mode. TXT: full or partial text."
	 * @return string "A/AAAA: IP. CNAME/NS: имена. MX: \"10 mail.example.com\" или hostname. TXT: полный или частичный текст."
	 */
	public static function Monitor_Edit_DnsExpectedHint(...$argv): string { return ''; }

	/**
	 * Monitor_Edit_ResponseCode
	 * 
	 * @return string "Allowed status codes"
	 * @return string "Допустимые коды статуса"
	 */
	public static function Monitor_Edit_ResponseCode(...$argv): string { return ''; }

	/**
	 * Monitor_Edit_ProxyHost
	 * 
	 * @return string "Proxy host"
	 * @return string "Proxy домен и порт"
	 */
	public static function Monitor_Edit_ProxyHost(...$argv): string { return ''; }

	/**
	 * Monitor_Edit_ProxyType
	 * 
	 * @return string "Proxy type"
	 * @return string "Proxy Тип"
	 */
	public static function Monitor_Edit_ProxyType(...$argv): string { return ''; }

	/**
	 * Monitor_Edit_JSONPath
	 * 
	 * @return string "JSON path (example: data.configurationInfo.Status)"
	 * @return string "JSON путь (например: data.configurationInfo.Status)"
	 */
	public static function Monitor_Edit_JSONPath(...$argv): string { return ''; }

	/**
	 * Monitor_Edit_JSONExpectedValue
	 * 
	 * @return string "Expected JSON value"
	 * @return string "Ожидаемое значение JSON"
	 */
	public static function Monitor_Edit_JSONExpectedValue(...$argv): string { return ''; }

	/**
	 * Monitor_Edit_JSONExpectedType
	 * 
	 * @return string "Expected JSON value type"
	 * @return string "Тип ожидаемого значения JSON"
	 */
	public static function Monitor_Edit_JSONExpectedType(...$argv): string { return ''; }

	/**
	 * Monitor_Edit_Workers
	 * 
	 * @return string "Workers"
	 * @return string "Обработчики"
	 */
	public static function Monitor_Edit_Workers(...$argv): string { return ''; }

	/**
	 * Monitor_Edit_WorkersInherited
	 * 
	 * @return string "inherited"
	 * @return string "наследуется"
	 */
	public static function Monitor_Edit_WorkersInherited(...$argv): string { return ''; }

	/**
	 * Monitor_Edit_Value
	 * 
	 * @return string "Greater than (%%)"
	 * @return string "Больше чем (%%)"
	 */
	public static function Monitor_Edit_Value(...$argv): string { return ''; }

	/**
	 * Monitor_Edit_ValueMbps
	 * 
	 * @return string "Greater than (Mbps)"
	 * @return string "Больше чем (Mbps)"
	 */
	public static function Monitor_Edit_ValueMbps(...$argv): string { return ''; }

	/**
	 * Monitor_Edit_ChangeButton
	 * 
	 * @return string "Update"
	 * @return string "Изменить"
	 */
	public static function Monitor_Edit_ChangeButton(...$argv): string { return ''; }

	/**
	 * Monitor_Edit_CreateButton
	 * 
	 * @return string "Create"
	 * @return string "Создать"
	 */
	public static function Monitor_Edit_CreateButton(...$argv): string { return ''; }

	/**
	 * Monitor_Edit_ParentFolder
	 * 
	 * @return string "Parent folder"
	 * @return string "Родительская папка"
	 */
	public static function Monitor_Edit_ParentFolder(...$argv): string { return ''; }

	/**
	 * Monitor_Edit_Notify
	 * 
	 * @return string "Notifications"
	 * @return string "Уведомления"
	 */
	public static function Monitor_Edit_Notify(...$argv): string { return ''; }

	/**
	 * Monitor_Edit_NotifyInherited
	 * 
	 * @return string "inherited"
	 * @return string "наследуется"
	 */
	public static function Monitor_Edit_NotifyInherited(...$argv): string { return ''; }

	/**
	 * Monitor_Edit_Docker
	 * 
	 * @return string "Docker"
	 * @return string "Docker"
	 */
	public static function Monitor_Edit_Docker(...$argv): string { return ''; }

	/**
	 * Monitor_Edit_Container
	 * 
	 * @return string "Container"
	 * @return string "Контейнер"
	 */
	public static function Monitor_Edit_Container(...$argv): string { return ''; }

	/**
	 * Monitor_Edit_Server
	 * 
	 * @return string "Server"
	 * @return string "Сервер"
	 */
	public static function Monitor_Edit_Server(...$argv): string { return ''; }

	/**
	 * Monitor_Edit_ServerNotFound
	 * 
	 * @return string "Server not found"
	 * @return string "Сервер не найден"
	 */
	public static function Monitor_Edit_ServerNotFound(...$argv): string { return ''; }

	/**
	 * Monitor_Edit_OfflineMinutes
	 * 
	 * @return string "Minutes without report"
	 * @return string "Минут без отчёта"
	 */
	public static function Monitor_Edit_OfflineMinutes(...$argv): string { return ''; }

	/**
	 * Monitor_Edit_DiskMount
	 * 
	 * @return string "Disk mount"
	 * @return string "Точка монтирования"
	 */
	public static function Monitor_Edit_DiskMount(...$argv): string { return ''; }

	/**
	 * Monitor_Edit_DiskMountMax
	 * 
	 * @return string "Any (max used %%)"
	 * @return string "Любой (макс. занятость %%)"
	 */
	public static function Monitor_Edit_DiskMountMax(...$argv): string { return ''; }

	/**
	 * Monitor_Edit_AgentContainer
	 * 
	 * @return string "Docker container"
	 * @return string "Docker-контейнер"
	 */
	public static function Monitor_Edit_AgentContainer(...$argv): string { return ''; }

	/**
	 * Monitor_Edit_ContainerRequired
	 * 
	 * @return string "Select a Docker container"
	 * @return string "Выберите Docker-контейнер"
	 */
	public static function Monitor_Edit_ContainerRequired(...$argv): string { return ''; }

	/**
	 * Monitor_Edit_TempSensor
	 * 
	 * @return string "Temperature sensor"
	 * @return string "Датчик температуры"
	 */
	public static function Monitor_Edit_TempSensor(...$argv): string { return ''; }

	/**
	 * Monitor_Edit_TempSensorMax
	 * 
	 * @return string "Any (max °C)"
	 * @return string "Любой (макс. °C)"
	 */
	public static function Monitor_Edit_TempSensorMax(...$argv): string { return ''; }

	/**
	 * Monitor_Edit_TempThreshold
	 * 
	 * @return string "Greater than (°C)"
	 * @return string "Больше чем (°C)"
	 */
	public static function Monitor_Edit_TempThreshold(...$argv): string { return ''; }

	/**
	 * Monitor_Edit_UptimeMinutes
	 * 
	 * @return string "Minimum uptime (minutes)"
	 * @return string "Минимальный аптайм (минуты)"
	 */
	public static function Monitor_Edit_UptimeMinutes(...$argv): string { return ''; }

	/**
	 * Monitor_Edit_SystemdUnit
	 * 
	 * @return string "Systemd unit"
	 * @return string "Юнит systemd"
	 */
	public static function Monitor_Edit_SystemdUnit(...$argv): string { return ''; }

	/**
	 * Monitor_Edit_UnitRequired
	 * 
	 * @return string "Select a systemd unit"
	 * @return string "Выберите юнит systemd"
	 */
	public static function Monitor_Edit_UnitRequired(...$argv): string { return ''; }

	/**
	 * Monitor_Edit_MemoryMB
	 * 
	 * @return string "Greater than (MB)"
	 * @return string "Больше чем (MB)"
	 */
	public static function Monitor_Edit_MemoryMB(...$argv): string { return ''; }

	/**
	 * Monitor_Edit_SignatureProject
	 * 
	 * @return string "Signature project"
	 * @return string "Проект подписи"
	 */
	public static function Monitor_Edit_SignatureProject(...$argv): string { return ''; }

	/**
	 * Monitor_Edit_SignatureTitle
	 * 
	 * @return string "Alert signature"
	 * @return string "Подпись уведомления"
	 */
	public static function Monitor_Edit_SignatureTitle(...$argv): string { return ''; }

	/**
	 * Monitor_Edit_SignatureText
	 * 
	 * @return string "Signature text"
	 * @return string "Текст подписи"
	 */
	public static function Monitor_Edit_SignatureText(...$argv): string { return ''; }

	/**
	 * Monitor_Edit_SignatureEditLink
	 * 
	 * @return string "Edit signature"
	 * @return string "Редактировать подпись"
	 */
	public static function Monitor_Edit_SignatureEditLink(...$argv): string { return ''; }

	/**
	 * Monitor_Edit_SignatureNone
	 * 
	 * @return string "— no signature —"
	 * @return string "— без подписи —"
	 */
	public static function Monitor_Edit_SignatureNone(...$argv): string { return ''; }

	/**
	 * Monitor_Edit_SignatureEmptyProject
	 * 
	 * @return string "(no project)"
	 * @return string "(без проекта)"
	 */
	public static function Monitor_Edit_SignatureEmptyProject(...$argv): string { return ''; }

	/**
	 * Monitor_Edit_NotifySuccessText
	 * 
	 * @return string "Custom success message"
	 * @return string "Свой текст при успехе"
	 */
	public static function Monitor_Edit_NotifySuccessText(...$argv): string { return ''; }

	/**
	 * Monitor_Edit_NotifyFailText
	 * 
	 * @return string "Custom error message"
	 * @return string "Свой текст при ошибке"
	 */
	public static function Monitor_Edit_NotifyFailText(...$argv): string { return ''; }

	/**
	 * Monitor_Edit_NotifyCustomTextsHint
	 * 
	 * @return string "If filled, completely replaces the default notification body (HTML allowed). The Success/Error header with date is always kept; channel footer Alert: … is omitted. On error, signature and fail details are not appended."
	 * @return string "Если заполнено — полностью заменяет стандартное тело уведомления (можно HTML). Заголовок Success/Error с датой всегда сохраняется; подпись канала Alert: … не добавляется. При ошибке подпись и детали сбоя не добавляются."
	 */
	public static function Monitor_Edit_NotifyCustomTextsHint(...$argv): string { return ''; }

	/**
	 * Monitor_Edit_SendRepeatMinute
	 * 
	 * @return string "Resending error notifications in minutes"
	 * @return string "Повторная отправка уведомлений об ошибках в минутах"
	 */
	public static function Monitor_Edit_SendRepeatMinute(...$argv): string { return ''; }

	/**
	 * Monitor_Edit_AlertFailMode
	 * 
	 * @return string "Send error notification when"
	 * @return string "Отправлять уведомление об ошибке когда"
	 */
	public static function Monitor_Edit_AlertFailMode(...$argv): string { return ''; }

	/**
	 * Monitor_Edit_AlertFailModeAll
	 * 
	 * @return string "All workers failed"
	 * @return string "Все обработчики вернули ошибку"
	 */
	public static function Monitor_Edit_AlertFailModeAll(...$argv): string { return ''; }

	/**
	 * Monitor_Edit_AlertFailModeMajority
	 * 
	 * @return string "At least 50%% of workers failed"
	 * @return string "Не меньше 50%% обработчиков вернули ошибку"
	 */
	public static function Monitor_Edit_AlertFailModeMajority(...$argv): string { return ''; }

	/**
	 * Monitor_Edit_AlertFailModeAny
	 * 
	 * @return string "Any worker failed"
	 * @return string "Хотя бы один обработчик вернул ошибку"
	 */
	public static function Monitor_Edit_AlertFailModeAny(...$argv): string { return ''; }

	/**
	 * Monitor_Edit_AlertConfirmCount
	 * 
	 * @return string "Send notification after N consecutive checks"
	 * @return string "Отправлять уведомление после N проверок подряд"
	 */
	public static function Monitor_Edit_AlertConfirmCount(...$argv): string { return ''; }

	/**
	 * Monitor_Edit_AlertConfirmCountHint
	 * 
	 * @return string "1 = notify immediately. Higher values require N consecutive down or up rounds before Error/Success. Site status updates immediately."
	 * @return string "1 = уведомлять сразу. Больше — Error/Success только после N подряд down или up. Статус на сайте обновляется сразу."
	 */
	public static function Monitor_Edit_AlertConfirmCountHint(...$argv): string { return ''; }

	/**
	 * Monitor_Edit_ExternalOkUrl
	 * 
	 * @return string "OK callback URL (resource is up)"
	 * @return string "Ссылка OK (ресурс работает)"
	 */
	public static function Monitor_Edit_ExternalOkUrl(...$argv): string { return ''; }

	/**
	 * Monitor_Edit_ExternalFailUrl
	 * 
	 * @return string "Fail callback URL (resource is down)"
	 * @return string "Ссылка Fail (ресурс поломан)"
	 */
	public static function Monitor_Edit_ExternalFailUrl(...$argv): string { return ''; }

	/**
	 * Monitor_Edit_ExternalUrlsHint
	 * 
	 * @return string "Call these GET links from your system to report status. Links differ only by the status parameter. Optional HTTP header Log (or ?log=) adds custom text to fail notifications as Log: …"
	 * @return string "Вызывайте эти GET-ссылки из своей системы, чтобы сообщить статус. Ссылки отличаются только параметром status. Опциональный HTTP-заголовок Log (или ?log=) добавит текст в уведомления об ошибке как Log: …"
	 */
	public static function Monitor_Edit_ExternalUrlsHint(...$argv): string { return ''; }

	/**
	 * Monitor_Edit_NameLengthError
	 * 
	 * @return string "Name length must be between 2 and 255 characters"
	 * @return string "Название должно быть от 2 до 255 символов"
	 */
	public static function Monitor_Edit_NameLengthError(...$argv): string { return ''; }

	/**
	 * Monitor_Edit_MonitorNotFound
	 * 
	 * @return string "Monitor not found"
	 * @return string "Монитор не найден"
	 */
	public static function Monitor_Edit_MonitorNotFound(...$argv): string { return ''; }

	/**
	 * Monitor_Edit_PermissionDenied
	 * 
	 * @return string "You don\'t have permission to edit this monitor"
	 * @return string "У вас нет прав на редактирование этого монитора"
	 */
	public static function Monitor_Edit_PermissionDenied(...$argv): string { return ''; }

	/**
	 * Monitor_Edit_NotingChanged
	 * 
	 * @return string "Nothing changed"
	 * @return string "Ничего не изменилось"
	 */
	public static function Monitor_Edit_NotingChanged(...$argv): string { return ''; }

	/**
	 * Monitor_Create_PermissionDenied
	 * 
	 * @return string "You don\'t have permission to create a monitor"
	 * @return string "У вас нет прав на создание монитора"
	 */
	public static function Monitor_Create_PermissionDenied(...$argv): string { return ''; }

	/**
	 * Monitor_Type_HTTPs
	 * 
	 * @return string "HTTP(s)"
	 * @return string "HTTP(s)"
	 */
	public static function Monitor_Type_HTTPs(...$argv): string { return ''; }

	/**
	 * Monitor_Type_Folder
	 * 
	 * @return string "Folder"
	 * @return string "Папка"
	 */
	public static function Monitor_Type_Folder(...$argv): string { return ''; }

	/**
	 * Monitor_Type_TCP
	 * 
	 * @return string "TCP Port"
	 * @return string "TCP Port"
	 */
	public static function Monitor_Type_TCP(...$argv): string { return ''; }

	/**
	 * Monitor_Type_UDP
	 * 
	 * @return string "UDP Port"
	 * @return string "UDP Port"
	 */
	public static function Monitor_Type_UDP(...$argv): string { return ''; }

	/**
	 * Monitor_Type_Ping
	 * 
	 * @return string "Ping"
	 * @return string "Ping"
	 */
	public static function Monitor_Type_Ping(...$argv): string { return ''; }

	/**
	 * Monitor_Type_Docker
	 * 
	 * @return string "Docker"
	 * @return string "Docker"
	 */
	public static function Monitor_Type_Docker(...$argv): string { return ''; }

	/**
	 * Monitor_Type_ExporterDisk
	 * 
	 * @return string "Node Exporter (disk)"
	 * @return string "Node Exporter (disk)"
	 */
	public static function Monitor_Type_ExporterDisk(...$argv): string { return ''; }

	/**
	 * Monitor_Type_ExporterMemory
	 * 
	 * @return string "Node Exporter (memory)"
	 * @return string "Node Exporter (memory)"
	 */
	public static function Monitor_Type_ExporterMemory(...$argv): string { return ''; }

	/**
	 * Monitor_Type_ExporterCPU
	 * 
	 * @return string "Node Exporter (cpu)"
	 * @return string "Node Exporter (cpu)"
	 */
	public static function Monitor_Type_ExporterCPU(...$argv): string { return ''; }

	/**
	 * Monitor_Type_HTTPJson
	 * 
	 * @return string "HTTP(s) JSON check"
	 * @return string "HTTP(s) JSON check"
	 */
	public static function Monitor_Type_HTTPJson(...$argv): string { return ''; }

	/**
	 * Monitor_Type_External
	 * 
	 * @return string "External"
	 * @return string "External"
	 */
	public static function Monitor_Type_External(...$argv): string { return ''; }

	/**
	 * Monitor_Type_ServerOffline
	 * 
	 * @return string "Server offline"
	 * @return string "Сервер offline"
	 */
	public static function Monitor_Type_ServerOffline(...$argv): string { return ''; }

	/**
	 * Monitor_Type_ServerCPU
	 * 
	 * @return string "Server CPU"
	 * @return string "Сервер CPU"
	 */
	public static function Monitor_Type_ServerCPU(...$argv): string { return ''; }

	/**
	 * Monitor_Type_ServerMemory
	 * 
	 * @return string "Server memory"
	 * @return string "Сервер память"
	 */
	public static function Monitor_Type_ServerMemory(...$argv): string { return ''; }

	/**
	 * Monitor_Type_ServerDisk
	 * 
	 * @return string "Server disk"
	 * @return string "Сервер диск"
	 */
	public static function Monitor_Type_ServerDisk(...$argv): string { return ''; }

	/**
	 * Monitor_Type_ServerContainer
	 * 
	 * @return string "Server Docker container"
	 * @return string "Сервер Docker-контейнер"
	 */
	public static function Monitor_Type_ServerContainer(...$argv): string { return ''; }

	/**
	 * Monitor_Type_ServerNetRx
	 * 
	 * @return string "Server network download"
	 * @return string "Сервер сеть скачивание"
	 */
	public static function Monitor_Type_ServerNetRx(...$argv): string { return ''; }

	/**
	 * Monitor_Type_ServerNetTx
	 * 
	 * @return string "Server network upload"
	 * @return string "Сервер сеть отдача"
	 */
	public static function Monitor_Type_ServerNetTx(...$argv): string { return ''; }

	/**
	 * Monitor_Type_ServerPort
	 * 
	 * @return string "Server listening port"
	 * @return string "Сервер слушающий порт"
	 */
	public static function Monitor_Type_ServerPort(...$argv): string { return ''; }

	/**
	 * Monitor_Type_ServerTemp
	 * 
	 * @return string "Server temperature"
	 * @return string "Сервер температура"
	 */
	public static function Monitor_Type_ServerTemp(...$argv): string { return ''; }

	/**
	 * Monitor_Type_ServerUptime
	 * 
	 * @return string "Server uptime"
	 * @return string "Сервер аптайм"
	 */
	public static function Monitor_Type_ServerUptime(...$argv): string { return ''; }

	/**
	 * Monitor_Type_ServerContainerCPU
	 * 
	 * @return string "Server Docker CPU"
	 * @return string "Сервер Docker CPU"
	 */
	public static function Monitor_Type_ServerContainerCPU(...$argv): string { return ''; }

	/**
	 * Monitor_Type_ServerContainerMemory
	 * 
	 * @return string "Server Docker memory"
	 * @return string "Сервер Docker память"
	 */
	public static function Monitor_Type_ServerContainerMemory(...$argv): string { return ''; }

	/**
	 * Monitor_Type_ServerSystemd
	 * 
	 * @return string "Server systemd service"
	 * @return string "Сервер systemd сервис"
	 */
	public static function Monitor_Type_ServerSystemd(...$argv): string { return ''; }

	/**
	 * Monitor_Type_ServerSystemdCPU
	 * 
	 * @return string "Server systemd CPU"
	 * @return string "Сервер systemd CPU"
	 */
	public static function Monitor_Type_ServerSystemdCPU(...$argv): string { return ''; }

	/**
	 * Monitor_Type_ServerSystemdMemory
	 * 
	 * @return string "Server systemd memory"
	 * @return string "Сервер systemd память"
	 */
	public static function Monitor_Type_ServerSystemdMemory(...$argv): string { return ''; }

	/**
	 * Monitor_Type_Domain
	 * 
	 * @return string "Domain expiry"
	 * @return string "Истечение домена"
	 */
	public static function Monitor_Type_Domain(...$argv): string { return ''; }

	/**
	 * Monitor_Type_DNS
	 * 
	 * @return string "DNS"
	 * @return string "DNS"
	 */
	public static function Monitor_Type_DNS(...$argv): string { return ''; }

	/**
	 * Monitor_Type_HTTPKeyword
	 * 
	 * @return string "HTTP(s) Keyword"
	 * @return string "HTTP(s) Keyword"
	 */
	public static function Monitor_Type_HTTPKeyword(...$argv): string { return ''; }

	/**
	 * Monitor_Type_SMTP
	 * 
	 * @return string "SMTP"
	 * @return string "SMTP"
	 */
	public static function Monitor_Type_SMTP(...$argv): string { return ''; }

	/**
	 * Monitor_Type_NTP
	 * 
	 * @return string "NTP"
	 * @return string "NTP"
	 */
	public static function Monitor_Type_NTP(...$argv): string { return ''; }

	/**
	 * Monitor_Type_Websocket
	 * 
	 * @return string "Websocket Upgrade"
	 * @return string "Websocket Upgrade"
	 */
	public static function Monitor_Type_Websocket(...$argv): string { return ''; }

	/**
	 * Monitor_Type_MySQL
	 * 
	 * @return string "MySQL/MariaDB"
	 * @return string "MySQL/MariaDB"
	 */
	public static function Monitor_Type_MySQL(...$argv): string { return ''; }

	/**
	 * Monitor_Type_PostgreSQL
	 * 
	 * @return string "PostgreSQL"
	 * @return string "PostgreSQL"
	 */
	public static function Monitor_Type_PostgreSQL(...$argv): string { return ''; }

	/**
	 * Monitor_Type_Redis
	 * 
	 * @return string "Redis"
	 * @return string "Redis"
	 */
	public static function Monitor_Type_Redis(...$argv): string { return ''; }

	/**
	 * Monitor_Type_MongoDB
	 * 
	 * @return string "MongoDB"
	 * @return string "MongoDB"
	 */
	public static function Monitor_Type_MongoDB(...$argv): string { return ''; }

	/**
	 * Monitor_Type_SFTP
	 * 
	 * @return string "SFTP"
	 * @return string "SFTP"
	 */
	public static function Monitor_Type_SFTP(...$argv): string { return ''; }

	/**
	 * Monitor_Type_SNMP
	 * 
	 * @return string "SNMP"
	 * @return string "SNMP"
	 */
	public static function Monitor_Type_SNMP(...$argv): string { return ''; }

	/**
	 * Monitor_Type_RADIUS
	 * 
	 * @return string "RADIUS"
	 * @return string "RADIUS"
	 */
	public static function Monitor_Type_RADIUS(...$argv): string { return ''; }

	/**
	 * Monitor_Type_GRPCKeyword
	 * 
	 * @return string "gRPC Keyword"
	 * @return string "gRPC Keyword"
	 */
	public static function Monitor_Type_GRPCKeyword(...$argv): string { return ''; }

	/**
	 * Monitor_Type_MQTT
	 * 
	 * @return string "MQTT"
	 * @return string "MQTT"
	 */
	public static function Monitor_Type_MQTT(...$argv): string { return ''; }

	/**
	 * Monitor_Type_RabbitMQ
	 * 
	 * @return string "RabbitMQ"
	 * @return string "RabbitMQ"
	 */
	public static function Monitor_Type_RabbitMQ(...$argv): string { return ''; }

	/**
	 * Monitor_Type_KafkaProducer
	 * 
	 * @return string "Kafka Producer"
	 * @return string "Kafka Producer"
	 */
	public static function Monitor_Type_KafkaProducer(...$argv): string { return ''; }

	/**
	 * Dashboard_Response
	 * 
	 * @return string "Response"
	 * @return string "Ответ"
	 */
	public static function Dashboard_Response(...$argv): string { return ''; }

	/**
	 * Dashboard_AVGResponse
	 * 
	 * @return string "Average response time"
	 * @return string "Среднее время ответа"
	 */
	public static function Dashboard_AVGResponse(...$argv): string { return ''; }

	/**
	 * Dashboard_Uptime
	 * 
	 * @return string "Uptime"
	 * @return string "Uptime"
	 */
	public static function Dashboard_Uptime(...$argv): string { return ''; }

	/**
	 * Dashboard_Last
	 * 
	 * @return string "Last"
	 * @return string "Последний"
	 */
	public static function Dashboard_Last(...$argv): string { return ''; }

	/**
	 * Dashboard_24Hours
	 * 
	 * @return string "24-hours"
	 * @return string "24-часа"
	 */
	public static function Dashboard_24Hours(...$argv): string { return ''; }

	/**
	 * Dashboard_7Days
	 * 
	 * @return string "7 days"
	 * @return string "7 дней"
	 */
	public static function Dashboard_7Days(...$argv): string { return ''; }

	/**
	 * Dashboard_30Days
	 * 
	 * @return string "30 days"
	 * @return string "30 дней"
	 */
	public static function Dashboard_30Days(...$argv): string { return ''; }

	/**
	 * Dashboard_CertExpire
	 * 
	 * @return string "Certificate expires"
	 * @return string "Сертификат истекает"
	 */
	public static function Dashboard_CertExpire(...$argv): string { return ''; }

	/**
	 * Dashboard_Day
	 * 
	 * @return string "Day"
	 * @return string "День"
	 */
	public static function Dashboard_Day(...$argv): string { return ''; }

	/**
	 * Dashboard_Days
	 * 
	 * @return string "Days"
	 * @return string "Дня"
	 */
	public static function Dashboard_Days(...$argv): string { return ''; }

	/**
	 * Dashboard_Days5
	 * 
	 * @return string "Days"
	 * @return string "Дней"
	 */
	public static function Dashboard_Days5(...$argv): string { return ''; }

	/**
	 * Notify_Menu
	 * 
	 * @return string "Notifications"
	 * @return string "Уведомления"
	 */
	public static function Notify_Menu(...$argv): string { return ''; }

	/**
	 * Notify_PageTitle
	 * 
	 * @return string "Notifications"
	 * @return string "Уведомления"
	 */
	public static function Notify_PageTitle(...$argv): string { return ''; }

	/**
	 * Notify_Permissions_Access
	 * 
	 * @return string "Access"
	 * @return string "Доступ"
	 */
	public static function Notify_Permissions_Access(...$argv): string { return ''; }

	/**
	 * Notify_Permissions_Secrets
	 * 
	 * @return string "Secrets"
	 * @return string "Ключи"
	 */
	public static function Notify_Permissions_Secrets(...$argv): string { return ''; }

	/**
	 * Notify_Permissions_Create
	 * 
	 * @return string "Create notification"
	 * @return string "Создание уведомления"
	 */
	public static function Notify_Permissions_Create(...$argv): string { return ''; }

	/**
	 * Notify_Delete_Title
	 * 
	 * @return string "Removing the notification"
	 * @return string "Удаление уведомления"
	 */
	public static function Notify_Delete_Title(...$argv): string { return ''; }

	/**
	 * Notify_Delete_Confirmation
	 * 
	 * @return string "Are you sure you want to delete the notification {title}?"
	 * @return string "Вы уверены, что хотите удалить уведомление {title}?"
	 */
	public static function Notify_Delete_Confirmation(...$argv): string { return ''; }

	/**
	 * Notify_Delete_NotFound
	 * 
	 * @return string "Notification not found"
	 * @return string "Уведомление не найден"
	 */
	public static function Notify_Delete_NotFound(...$argv): string { return ''; }

	/**
	 * Notify_Delete_PermissionDenied
	 * 
	 * @return string "You don\'t have permission to delete this notification"
	 * @return string "У вас нет прав на удаление этого уведомления"
	 */
	public static function Notify_Delete_PermissionDenied(...$argv): string { return ''; }

	/**
	 * Notify_Type_Telegram
	 * 
	 * @return string "Telegram"
	 * @return string "Telegram"
	 */
	public static function Notify_Type_Telegram(...$argv): string { return ''; }

	/**
	 * Notify_Type_Mattermost
	 * 
	 * @return string "Mattermost"
	 * @return string "Mattermost"
	 */
	public static function Notify_Type_Mattermost(...$argv): string { return ''; }

	/**
	 * Notify_Type_Gotify
	 * 
	 * @return string "Gottify"
	 * @return string "Gottify"
	 */
	public static function Notify_Type_Gotify(...$argv): string { return ''; }

	/**
	 * Notify_Type_Max
	 * 
	 * @return string "Max"
	 * @return string "Max"
	 */
	public static function Notify_Type_Max(...$argv): string { return ''; }

	/**
	 * Notify_Type_WebHook
	 * 
	 * @return string "WebHook"
	 * @return string "WebHook"
	 */
	public static function Notify_Type_WebHook(...$argv): string { return ''; }

	/**
	 * Notify_Table_Title
	 * 
	 * @return string "Title"
	 * @return string "Название"
	 */
	public static function Notify_Table_Title(...$argv): string { return ''; }

	/**
	 * Notify_Table_Status
	 * 
	 * @return string "Status"
	 * @return string "Статус"
	 */
	public static function Notify_Table_Status(...$argv): string { return ''; }

	/**
	 * Notify_Table_Type
	 * 
	 * @return string "Type"
	 * @return string "Тип"
	 */
	public static function Notify_Table_Type(...$argv): string { return ''; }

	/**
	 * Notify_Table_Receiver
	 * 
	 * @return string "Receiver"
	 * @return string "Получатель"
	 */
	public static function Notify_Table_Receiver(...$argv): string { return ''; }

	/**
	 * Notify_Table_CreateTime
	 * 
	 * @return string "Create time"
	 * @return string "Время создания"
	 */
	public static function Notify_Table_CreateTime(...$argv): string { return ''; }

	/**
	 * Notify_Table_UpdateTime
	 * 
	 * @return string "Update time"
	 * @return string "Время обновления"
	 */
	public static function Notify_Table_UpdateTime(...$argv): string { return ''; }

	/**
	 * Notify_Table_Actions
	 * 
	 * @return string "Actions"
	 * @return string "Действия"
	 */
	public static function Notify_Table_Actions(...$argv): string { return ''; }

	/**
	 * Notify_Table_Delete
	 * 
	 * @return string "Delete"
	 * @return string "Удалить"
	 */
	public static function Notify_Table_Delete(...$argv): string { return ''; }

	/**
	 * Notify_Table_Edit
	 * 
	 * @return string "Edit"
	 * @return string "Редактировать"
	 */
	public static function Notify_Table_Edit(...$argv): string { return ''; }

	/**
	 * Notify_Edit_CreateTitle
	 * 
	 * @return string "Create notify"
	 * @return string "Создание уведомления"
	 */
	public static function Notify_Edit_CreateTitle(...$argv): string { return ''; }

	/**
	 * Notify_Edit_EditTitle
	 * 
	 * @return string "Edit notify &quot;%s&quot; [ID=%d]"
	 * @return string "Редактирование уведомления &quot;%s&quot; [ID=%d]"
	 */
	public static function Notify_Edit_EditTitle(...$argv): string { return ''; }

	/**
	 * Notify_Edit_Title
	 * 
	 * @return string "Title"
	 * @return string "Название"
	 */
	public static function Notify_Edit_Title(...$argv): string { return ''; }

	/**
	 * Notify_Edit_Status
	 * 
	 * @return string "Status"
	 * @return string "Статус"
	 */
	public static function Notify_Edit_Status(...$argv): string { return ''; }

	/**
	 * Notify_Edit_Type
	 * 
	 * @return string "Type"
	 * @return string "Тип"
	 */
	public static function Notify_Edit_Type(...$argv): string { return ''; }

	/**
	 * Notify_Edit_Receiver
	 * 
	 * @return string "Receiver"
	 * @return string "Получатель"
	 */
	public static function Notify_Edit_Receiver(...$argv): string { return ''; }

	/**
	 * Notify_Edit_TelegramBotToken
	 * 
	 * @return string "Telegram bot token"
	 * @return string "Токен бота Telegram"
	 */
	public static function Notify_Edit_TelegramBotToken(...$argv): string { return ''; }

	/**
	 * Notify_Edit_MaxToken
	 * 
	 * @return string "Max access token (Authorization)"
	 * @return string "Токен доступа Max (Authorization)"
	 */
	public static function Notify_Edit_MaxToken(...$argv): string { return ''; }

	/**
	 * Notify_Edit_MaxReceiverHint
	 * 
	 * @return string "In «Receiver»: positive user_id for a DM, or negative chat_id for a group chat. Chat_id arrives via the alert-button webhook: save the notify, message the bot or add it to a chat, then click «Load from Max»."
	 * @return string "В поле «Получатель»: положительный user_id личного чата или отрицательный chat_id группы. Chat_id приходит через webhook кнопок: сохраните уведомление, напишите боту или добавьте его в чат, затем нажмите «Получить из Max»."
	 */
	public static function Notify_Edit_MaxReceiverHint(...$argv): string { return ''; }

	/**
	 * Notify_Edit_MaxFetchLastButton
	 * 
	 * @return string "Load from Max (last message + chat list)"
	 * @return string "Получить из Max (последнее сообщение и список чатов)"
	 */
	public static function Notify_Edit_MaxFetchLastButton(...$argv): string { return ''; }

	/**
	 * Notify_Edit_MaxFetchWrongType
	 * 
	 * @return string "Select notification type «Max» first."
	 * @return string "Сначала выберите тип уведомления «Max»."
	 */
	public static function Notify_Edit_MaxFetchWrongType(...$argv): string { return ''; }

	/**
	 * Notify_Edit_MaxFetchNeedToken
	 * 
	 * @return string "Enter the token in the form, or open this page with permission to view secrets."
	 * @return string "Укажите токен в форме или откройте страницу с правом на просмотр секретов."
	 */
	public static function Notify_Edit_MaxFetchNeedToken(...$argv): string { return ''; }

	/**
	 * Notify_Edit_MaxFetchNoToken
	 * 
	 * @return string "Enter the Max access token."
	 * @return string "Укажите токен доступа Max."
	 */
	public static function Notify_Edit_MaxFetchNoToken(...$argv): string { return ''; }

	/**
	 * Notify_Edit_MaxFetchHttp
	 * 
	 * @return string "Max API request failed (HTTP %d)."
	 * @return string "Запрос к API Max не удался (HTTP %d)."
	 */
	public static function Notify_Edit_MaxFetchHttp(...$argv): string { return ''; }

	/**
	 * Notify_Edit_MaxFetchNoMessage
	 * 
	 * @return string "No incoming text messages in API updates. Write to the bot in DM or a group, then try again."
	 * @return string "В ответе API нет входящих сообщений с текстом. Напишите боту в личку или в группу и нажмите снова."
	 */
	public static function Notify_Edit_MaxFetchNoMessage(...$argv): string { return ''; }

	/**
	 * Notify_Edit_MaxFetchNoData
	 * 
	 * @return string "No incoming message or chat_id. Write to the bot or add it to a chat, then try again."
	 * @return string "Нет входящего сообщения и chat_id. Напишите боту или добавьте его в чат и нажмите снова."
	 */
	public static function Notify_Edit_MaxFetchNoData(...$argv): string { return ''; }

	/**
	 * Notify_Edit_MaxFetchNoDataWebhook
	 * 
	 * @return string "No inbound events yet. Message the bot in DM or add it to the chat/channel, wait a couple of seconds, then click «Load from Max» again (the webhook is briefly detached during the request)."
	 * @return string "Пока нет входящих событий. Напишите боту в личку или добавьте его в нужный чат/канал, подождите пару секунд и нажмите «Получить из Max» снова (webhook на время запроса снимается)."
	 */
	public static function Notify_Edit_MaxFetchNoDataWebhook(...$argv): string { return ''; }

	/**
	 * Notify_Edit_MaxFetchSuccess
	 * 
	 * @return string "Loaded data from the last message."
	 * @return string "Данные из последнего сообщения получены."
	 */
	public static function Notify_Edit_MaxFetchSuccess(...$argv): string { return ''; }

	/**
	 * Notify_Edit_MaxFetchNoMessageText
	 * 
	 * @return string "(no text — attachments only or empty body; IDs above are still valid)"
	 * @return string "(текста нет — только вложения или пустое тело; id выше всё равно можно использовать)"
	 */
	public static function Notify_Edit_MaxFetchNoMessageText(...$argv): string { return ''; }

	/**
	 * Notify_Edit_MaxFetchResultTitle
	 * 
	 * @return string "Last incoming message (Max)"
	 * @return string "Последнее входящее сообщение (Max)"
	 */
	public static function Notify_Edit_MaxFetchResultTitle(...$argv): string { return ''; }

	/**
	 * Notify_Edit_MaxFetchLineChatId
	 * 
	 * @return string "chat_id: %s"
	 * @return string "chat_id: %s"
	 */
	public static function Notify_Edit_MaxFetchLineChatId(...$argv): string { return ''; }

	/**
	 * Notify_Edit_MaxFetchLineUserId
	 * 
	 * @return string "user_id (sender): %s"
	 * @return string "user_id (отправитель): %s"
	 */
	public static function Notify_Edit_MaxFetchLineUserId(...$argv): string { return ''; }

	/**
	 * Notify_Edit_MaxFetchLineMessage
	 * 
	 * @return string "Message: %s"
	 * @return string "Сообщение: %s"
	 */
	public static function Notify_Edit_MaxFetchLineMessage(...$argv): string { return ''; }

	/**
	 * Notify_Edit_MaxFetchModalTitle
	 * 
	 * @return string "Max: message and chats"
	 * @return string "Max: сообщение и чаты"
	 */
	public static function Notify_Edit_MaxFetchModalTitle(...$argv): string { return ''; }

	/**
	 * Notify_Edit_MaxFetchModalClose
	 * 
	 * @return string "Close"
	 * @return string "Закрыть"
	 */
	public static function Notify_Edit_MaxFetchModalClose(...$argv): string { return ''; }

	/**
	 * Notify_Edit_MaxFetchSectionLastMessage
	 * 
	 * @return string "Last incoming message"
	 * @return string "Последнее входящее сообщение"
	 */
	public static function Notify_Edit_MaxFetchSectionLastMessage(...$argv): string { return ''; }

	/**
	 * Notify_Edit_MaxFetchSectionChats
	 * 
	 * @return string "Known chats (webhook / updates)"
	 * @return string "Известные чаты (webhook / updates)"
	 */
	public static function Notify_Edit_MaxFetchSectionChats(...$argv): string { return ''; }

	/**
	 * Notify_Edit_MaxFetchColChatId
	 * 
	 * @return string "chat_id"
	 * @return string "chat_id"
	 */
	public static function Notify_Edit_MaxFetchColChatId(...$argv): string { return ''; }

	/**
	 * Notify_Edit_MaxFetchColType
	 * 
	 * @return string "Type"
	 * @return string "Тип"
	 */
	public static function Notify_Edit_MaxFetchColType(...$argv): string { return ''; }

	/**
	 * Notify_Edit_MaxFetchColTitle
	 * 
	 * @return string "Title"
	 * @return string "Название"
	 */
	public static function Notify_Edit_MaxFetchColTitle(...$argv): string { return ''; }

	/**
	 * Notify_Edit_MattermostDomain
	 * 
	 * @return string "Domain of mattermost server"
	 * @return string "Домен Mattermost сервера"
	 */
	public static function Notify_Edit_MattermostDomain(...$argv): string { return ''; }

	/**
	 * Notify_Edit_MattermostToken
	 * 
	 * @return string "Mattermost token"
	 * @return string "Токен Mattermost"
	 */
	public static function Notify_Edit_MattermostToken(...$argv): string { return ''; }

	/**
	 * Notify_Edit_GotifyServer
	 * 
	 * @return string "Gotify server"
	 * @return string "Gotify сервер"
	 */
	public static function Notify_Edit_GotifyServer(...$argv): string { return ''; }

	/**
	 * Notify_Edit_GotifyToken
	 * 
	 * @return string "Gotify token"
	 * @return string "Gotify токен"
	 */
	public static function Notify_Edit_GotifyToken(...$argv): string { return ''; }

	/**
	 * Notify_Edit_GotifyPriority
	 * 
	 * @return string "Gotify priority"
	 * @return string "Gotify приоритет"
	 */
	public static function Notify_Edit_GotifyPriority(...$argv): string { return ''; }

	/**
	 * Notify_Edit_WebHookUrlHint
	 * 
	 * @return string "In «Receiver»: full webhook URL (e.g. https://host/api/v1/alertmanager/webhook)."
	 * @return string "В поле «Получатель»: полный URL webhook (например https://host/api/v1/alertmanager/webhook)."
	 */
	public static function Notify_Edit_WebHookUrlHint(...$argv): string { return ''; }

	/**
	 * Notify_Edit_WebHookUsername
	 * 
	 * @return string "WebHook Basic Auth username"
	 * @return string "WebHook Basic Auth логин"
	 */
	public static function Notify_Edit_WebHookUsername(...$argv): string { return ''; }

	/**
	 * Notify_Edit_WebHookPassword
	 * 
	 * @return string "WebHook Basic Auth password"
	 * @return string "WebHook Basic Auth пароль"
	 */
	public static function Notify_Edit_WebHookPassword(...$argv): string { return ''; }

	/**
	 * Notify_Edit_AlertButtonsEnabled
	 * 
	 * @return string "Alert buttons"
	 * @return string "Кнопки алерта"
	 */
	public static function Notify_Edit_AlertButtonsEnabled(...$argv): string { return ''; }

	/**
	 * Notify_Edit_AlertButtonsEnabledHint
	 * 
	 * @return string "Disables inline buttons (Resolve, Mute, etc.) for this notification only. Does not affect other Notify rows that share the same bot."
	 * @return string "Выключает inline-кнопки (Решить, Mute и т.д.) только для этого уведомления. Не влияет на другие Notify с тем же ботом."
	 */
	public static function Notify_Edit_AlertButtonsEnabledHint(...$argv): string { return ''; }

	/**
	 * Notify_Edit_LinkPreviewEnabled
	 * 
	 * @return string "Link preview"
	 * @return string "Превью ссылок"
	 */
	public static function Notify_Edit_LinkPreviewEnabled(...$argv): string { return ''; }

	/**
	 * Notify_Edit_LinkPreviewEnabledHint
	 * 
	 * @return string "Show link previews in Telegram / MAX messages (disable_web_page_preview / disable_link_preview)."
	 * @return string "Показывать превью ссылок в сообщениях Telegram / MAX (disable_web_page_preview / disable_link_preview)."
	 */
	public static function Notify_Edit_LinkPreviewEnabledHint(...$argv): string { return ''; }

	/**
	 * Notify_Edit_AlertActionWebhook
	 * 
	 * @return string "Alert action webhook"
	 * @return string "Webhook кнопок алерта"
	 */
	public static function Notify_Edit_AlertActionWebhook(...$argv): string { return ''; }

	/**
	 * Notify_Edit_AlertActionWebhookTelegramHint
	 * 
	 * @return string "Button callbacks are polled via getUpdates (webhook is not used — Telegram often cannot reach the server). Multiple Notify rows with the same bot and different chats are supported. Buttons: Resolve, Take, Mute, Call, All OK."
	 * @return string "Колбэки кнопок забираются через getUpdates (poller), webhook не используется — Telegram снаружи часто не достучится до сервера. Несколько Notify с одним ботом и разными чатами поддерживаются. Кнопки: Решить, Взять, Mute, Позвонить, Всё ок."
	 */
	public static function Notify_Edit_AlertActionWebhookTelegramHint(...$argv): string { return ''; }

	/**
	 * Notify_Edit_AlertActionWebhookMattermostHint
	 * 
	 * @return string "URL is embedded in message buttons. No extra Mattermost setup needed."
	 * @return string "URL встраивается в кнопки сообщения. Отдельная настройка в Mattermost не нужна."
	 */
	public static function Notify_Edit_AlertActionWebhookMattermostHint(...$argv): string { return ''; }

	/**
	 * Notify_Edit_AlertActionWebhookMaxHint
	 * 
	 * @return string "One webhook per bot token. Multiple Notify rows with the same token share this URL. On save the subscription covers alert buttons and chat_id events (message_created, bot_added, etc.)."
	 * @return string "Один webhook на токен бота. Несколько Notify с одним токеном делят URL. Подписка при сохранении получает и кнопки, и события для chat_id (message_created, bot_added и т.д.)."
	 */
	public static function Notify_Edit_AlertActionWebhookMaxHint(...$argv): string { return ''; }

	/**
	 * Notify_Edit_CreateTime
	 * 
	 * @return string "Create time"
	 * @return string "Время создания"
	 */
	public static function Notify_Edit_CreateTime(...$argv): string { return ''; }

	/**
	 * Notify_Edit_UpdateTime
	 * 
	 * @return string "Update time"
	 * @return string "Время обновления"
	 */
	public static function Notify_Edit_UpdateTime(...$argv): string { return ''; }

	/**
	 * Notify_Edit_ChangeButton
	 * 
	 * @return string "Update"
	 * @return string "Обновить"
	 */
	public static function Notify_Edit_ChangeButton(...$argv): string { return ''; }

	/**
	 * Notify_Edit_CreateButton
	 * 
	 * @return string "Create"
	 * @return string "Создать"
	 */
	public static function Notify_Edit_CreateButton(...$argv): string { return ''; }

	/**
	 * Notify_Edit_TestButton
	 * 
	 * @return string "Test"
	 * @return string "Тест"
	 */
	public static function Notify_Edit_TestButton(...$argv): string { return ''; }

	/**
	 * Notify_Edit_TestSuccess
	 * 
	 * @return string "Test successfully passed"
	 * @return string "Тест успешно пройден"
	 */
	public static function Notify_Edit_TestSuccess(...$argv): string { return ''; }

	/**
	 * Notify_Edit_TestError
	 * 
	 * @return string "Test failed (%d)"
	 * @return string "Тест не пройден (%d)"
	 */
	public static function Notify_Edit_TestError(...$argv): string { return ''; }

	/**
	 * Notify_Edit_NameLengthError
	 * 
	 * @return string "Name length must be between 2 and 255 characters"
	 * @return string "Название должно быть от 2 до 255 символов"
	 */
	public static function Notify_Edit_NameLengthError(...$argv): string { return ''; }

	/**
	 * Notify_Edit_NotFound
	 * 
	 * @return string "Notify not found"
	 * @return string "Уведомление не найдено"
	 */
	public static function Notify_Edit_NotFound(...$argv): string { return ''; }

	/**
	 * Notify_Edit_PermissionDenied
	 * 
	 * @return string "You don\'t have permission to edit this notify"
	 * @return string "У вас нет прав на редактирование этого уведомления"
	 */
	public static function Notify_Edit_PermissionDenied(...$argv): string { return ''; }

	/**
	 * Notify_Edit_NotingChanged
	 * 
	 * @return string "Nothing changed"
	 * @return string "Ничего не изменилось"
	 */
	public static function Notify_Edit_NotingChanged(...$argv): string { return ''; }

	/**
	 * Docker_Menu
	 * 
	 * @return string "Dockers"
	 * @return string "Docker"
	 */
	public static function Docker_Menu(...$argv): string { return ''; }

	/**
	 * Docker_PageTitle
	 * 
	 * @return string "Dockers"
	 * @return string "Docker"
	 */
	public static function Docker_PageTitle(...$argv): string { return ''; }

	/**
	 * Docker_Permissions_Access
	 * 
	 * @return string "Access"
	 * @return string "Доступ"
	 */
	public static function Docker_Permissions_Access(...$argv): string { return ''; }

	/**
	 * Docker_Permissions_Create
	 * 
	 * @return string "Create docker"
	 * @return string "Создание Docker"
	 */
	public static function Docker_Permissions_Create(...$argv): string { return ''; }

	/**
	 * Docker_Delete_Title
	 * 
	 * @return string "Removing the docker"
	 * @return string "Удаление Docker"
	 */
	public static function Docker_Delete_Title(...$argv): string { return ''; }

	/**
	 * Docker_Delete_Confirmation
	 * 
	 * @return string "Are you sure you want to delete the docker {title}?"
	 * @return string "Вы уверены, что хотите удалить Docker {title}?"
	 */
	public static function Docker_Delete_Confirmation(...$argv): string { return ''; }

	/**
	 * Docker_Delete_NotFound
	 * 
	 * @return string "Docker not found"
	 * @return string "Docker не найден"
	 */
	public static function Docker_Delete_NotFound(...$argv): string { return ''; }

	/**
	 * Docker_Delete_PermissionDenied
	 * 
	 * @return string "You don\'t have permission to delete this docker"
	 * @return string "У вас нет прав на удаление этого Docker"
	 */
	public static function Docker_Delete_PermissionDenied(...$argv): string { return ''; }

	/**
	 * Docker_Table_Title
	 * 
	 * @return string "Title"
	 * @return string "Название"
	 */
	public static function Docker_Table_Title(...$argv): string { return ''; }

	/**
	 * Docker_Table_Status
	 * 
	 * @return string "Status"
	 * @return string "Статус"
	 */
	public static function Docker_Table_Status(...$argv): string { return ''; }

	/**
	 * Docker_Table_CreateTime
	 * 
	 * @return string "Create time"
	 * @return string "Время создания"
	 */
	public static function Docker_Table_CreateTime(...$argv): string { return ''; }

	/**
	 * Docker_Table_UpdateTime
	 * 
	 * @return string "Data update time"
	 * @return string "Время обновления данных"
	 */
	public static function Docker_Table_UpdateTime(...$argv): string { return ''; }

	/**
	 * Docker_Table_Actions
	 * 
	 * @return string "Actions"
	 * @return string "Действия"
	 */
	public static function Docker_Table_Actions(...$argv): string { return ''; }

	/**
	 * Docker_Table_Delete
	 * 
	 * @return string "Delete"
	 * @return string "Удалить"
	 */
	public static function Docker_Table_Delete(...$argv): string { return ''; }

	/**
	 * Docker_Table_Edit
	 * 
	 * @return string "Edit"
	 * @return string "Редактировать"
	 */
	public static function Docker_Table_Edit(...$argv): string { return ''; }

	/**
	 * Docker_Table_Host
	 * 
	 * @return string "Host"
	 * @return string "Хост"
	 */
	public static function Docker_Table_Host(...$argv): string { return ''; }

	/**
	 * Docker_Table_Port
	 * 
	 * @return string "Port"
	 * @return string "Порт"
	 */
	public static function Docker_Table_Port(...$argv): string { return ''; }

	/**
	 * Docker_Table_Tls
	 * 
	 * @return string "TLS"
	 * @return string "TLS"
	 */
	public static function Docker_Table_Tls(...$argv): string { return ''; }

	/**
	 * Docker_Table_Containers
	 * 
	 * @return string "Containers"
	 * @return string "Контейнеров"
	 */
	public static function Docker_Table_Containers(...$argv): string { return ''; }

	/**
	 * Docker_Edit_CreateTitle
	 * 
	 * @return string "Create docker"
	 * @return string "Создание Docker"
	 */
	public static function Docker_Edit_CreateTitle(...$argv): string { return ''; }

	/**
	 * Docker_Edit_EditTitle
	 * 
	 * @return string "Edit docker &quot;%s&quot; [ID=%d]"
	 * @return string "Редактирование Docker &quot;%s&quot; [ID=%d]"
	 */
	public static function Docker_Edit_EditTitle(...$argv): string { return ''; }

	/**
	 * Docker_Edit_Title
	 * 
	 * @return string "Title"
	 * @return string "Название"
	 */
	public static function Docker_Edit_Title(...$argv): string { return ''; }

	/**
	 * Docker_Edit_Status
	 * 
	 * @return string "Status"
	 * @return string "Статус"
	 */
	public static function Docker_Edit_Status(...$argv): string { return ''; }

	/**
	 * Docker_Edit_CreateTime
	 * 
	 * @return string "Create time"
	 * @return string "Время создания"
	 */
	public static function Docker_Edit_CreateTime(...$argv): string { return ''; }

	/**
	 * Docker_Edit_UpdateTime
	 * 
	 * @return string "Record edit time"
	 * @return string "Время правки записи"
	 */
	public static function Docker_Edit_UpdateTime(...$argv): string { return ''; }

	/**
	 * Docker_Edit_ChangeButton
	 * 
	 * @return string "Update"
	 * @return string "Обновить"
	 */
	public static function Docker_Edit_ChangeButton(...$argv): string { return ''; }

	/**
	 * Docker_Edit_CreateButton
	 * 
	 * @return string "Create"
	 * @return string "Создать"
	 */
	public static function Docker_Edit_CreateButton(...$argv): string { return ''; }

	/**
	 * Docker_Edit_Workers
	 * 
	 * @return string "Workers"
	 * @return string "Обработчики"
	 */
	public static function Docker_Edit_Workers(...$argv): string { return ''; }

	/**
	 * Docker_Edit_NameLengthError
	 * 
	 * @return string "Name length must be between 2 and 255 characters"
	 * @return string "Название должно быть от 2 до 255 символов"
	 */
	public static function Docker_Edit_NameLengthError(...$argv): string { return ''; }

	/**
	 * Docker_Edit_NotFound
	 * 
	 * @return string "Docker not found"
	 * @return string "Docker не найдено"
	 */
	public static function Docker_Edit_NotFound(...$argv): string { return ''; }

	/**
	 * Docker_Edit_PermissionDenied
	 * 
	 * @return string "You don\'t have permission to edit this docker"
	 * @return string "У вас нет прав на редактирование этого Docker"
	 */
	public static function Docker_Edit_PermissionDenied(...$argv): string { return ''; }

	/**
	 * Docker_Edit_NotingChanged
	 * 
	 * @return string "Nothing changed"
	 * @return string "Ничего не изменилось"
	 */
	public static function Docker_Edit_NotingChanged(...$argv): string { return ''; }

	/**
	 * Docker_Edit_TlsError
	 * 
	 * @return string "TLS error"
	 * @return string "TLS error"
	 */
	public static function Docker_Edit_TlsError(...$argv): string { return ''; }

	/**
	 * Docker_Edit_Timeout
	 * 
	 * @return string "Request timeout"
	 * @return string "Таймаут запроса в секундах"
	 */
	public static function Docker_Edit_Timeout(...$argv): string { return ''; }

	/**
	 * Docker_Edit_RepeatSeconds
	 * 
	 * @return string "Repeat seconds"
	 * @return string "Частота опроса в секундах"
	 */
	public static function Docker_Edit_RepeatSeconds(...$argv): string { return ''; }

	/**
	 * Docker_Edit_ProxyHost
	 * 
	 * @return string "Proxy host"
	 * @return string ""
	 */
	public static function Docker_Edit_ProxyHost(...$argv): string { return ''; }

	/**
	 * Docker_Edit_ProxyType
	 * 
	 * @return string "Proxy type"
	 * @return string ""
	 */
	public static function Docker_Edit_ProxyType(...$argv): string { return ''; }

	/**
	 * Docker_Edit_Host
	 * 
	 * @return string "Host"
	 * @return string "Хост"
	 */
	public static function Docker_Edit_Host(...$argv): string { return ''; }

	/**
	 * Docker_Edit_Port
	 * 
	 * @return string "Port"
	 * @return string "Порт"
	 */
	public static function Docker_Edit_Port(...$argv): string { return ''; }

	/**
	 * Docker_Edit_Tls
	 * 
	 * @return string "TLS"
	 * @return string "TLS"
	 */
	public static function Docker_Edit_Tls(...$argv): string { return ''; }

	/**
	 * Docker_Edit_TlsCaFile
	 * 
	 * @return string "TLS CA certificate (ca.pem)"
	 * @return string "TLS CA сертификат (ca.pem)"
	 */
	public static function Docker_Edit_TlsCaFile(...$argv): string { return ''; }

	/**
	 * Docker_Edit_TlsCertificate
	 * 
	 * @return string "TLS certificate (cert.pem)"
	 * @return string "TLS сертификат (cert.pem)"
	 */
	public static function Docker_Edit_TlsCertificate(...$argv): string { return ''; }

	/**
	 * Docker_Edit_TlsKey
	 * 
	 * @return string "TLS key (key.pem)"
	 * @return string "TLS ключ (key.pem)"
	 */
	public static function Docker_Edit_TlsKey(...$argv): string { return ''; }

	/**
	 * Docker_Edit_PollStatusTitle
	 * 
	 * @return string "Poll status"
	 * @return string "Состояние опроса"
	 */
	public static function Docker_Edit_PollStatusTitle(...$argv): string { return ''; }

	/**
	 * Docker_Edit_LastSuccessTime
	 * 
	 * @return string "Last successful container update"
	 * @return string "Последнее успешное обновление контейнеров"
	 */
	public static function Docker_Edit_LastSuccessTime(...$argv): string { return ''; }

	/**
	 * Docker_Edit_LastSuccessWorker
	 * 
	 * @return string "Last successful worker"
	 * @return string "Последний успешный обработчик"
	 */
	public static function Docker_Edit_LastSuccessWorker(...$argv): string { return ''; }

	/**
	 * Docker_Edit_EngineVersion
	 * 
	 * @return string "Docker Engine"
	 * @return string "Docker Engine"
	 */
	public static function Docker_Edit_EngineVersion(...$argv): string { return ''; }

	/**
	 * Docker_Edit_EngineNever
	 * 
	 * @return string "No successful poll yet"
	 * @return string "Ещё не было успешного опроса"
	 */
	public static function Docker_Edit_EngineNever(...$argv): string { return ''; }

	/**
	 * Docker_Edit_EngineStale
	 * 
	 * @return string "Data is stale"
	 * @return string "Данные устарели"
	 */
	public static function Docker_Edit_EngineStale(...$argv): string { return ''; }

	/**
	 * Docker_Edit_EngineFresh
	 * 
	 * @return string "Data is fresh"
	 * @return string "Данные свежие"
	 */
	public static function Docker_Edit_EngineFresh(...$argv): string { return ''; }

	/**
	 * Docker_Edit_WorkersPollTitle
	 * 
	 * @return string "Workers poll status"
	 * @return string "Опрос по обработчикам"
	 */
	public static function Docker_Edit_WorkersPollTitle(...$argv): string { return ''; }

	/**
	 * Docker_Edit_WorkersPollWorker
	 * 
	 * @return string "Worker"
	 * @return string "Обработчик"
	 */
	public static function Docker_Edit_WorkersPollWorker(...$argv): string { return ''; }

	/**
	 * Docker_Edit_WorkersPollAttempt
	 * 
	 * @return string "Last attempt"
	 * @return string "Последняя попытка"
	 */
	public static function Docker_Edit_WorkersPollAttempt(...$argv): string { return ''; }

	/**
	 * Docker_Edit_WorkersPollResult
	 * 
	 * @return string "Result"
	 * @return string "Результат"
	 */
	public static function Docker_Edit_WorkersPollResult(...$argv): string { return ''; }

	/**
	 * Docker_Edit_WorkersPollOk
	 * 
	 * @return string "OK"
	 * @return string "OK"
	 */
	public static function Docker_Edit_WorkersPollOk(...$argv): string { return ''; }

	/**
	 * Docker_Edit_WorkersPollFail
	 * 
	 * @return string "FAIL"
	 * @return string "FAIL"
	 */
	public static function Docker_Edit_WorkersPollFail(...$argv): string { return ''; }

	/**
	 * Docker_Edit_WorkersPollCode
	 * 
	 * @return string "HTTP"
	 * @return string "HTTP"
	 */
	public static function Docker_Edit_WorkersPollCode(...$argv): string { return ''; }

	/**
	 * Docker_Edit_WorkersPollError
	 * 
	 * @return string "Error"
	 * @return string "Ошибка"
	 */
	public static function Docker_Edit_WorkersPollError(...$argv): string { return ''; }

	/**
	 * Docker_Edit_WorkersPollEngine
	 * 
	 * @return string "Engine"
	 * @return string "Engine"
	 */
	public static function Docker_Edit_WorkersPollEngine(...$argv): string { return ''; }

	/**
	 * Docker_Edit_WorkersPollContainers
	 * 
	 * @return string "Containers"
	 * @return string "Контейнеров"
	 */
	public static function Docker_Edit_WorkersPollContainers(...$argv): string { return ''; }

	/**
	 * Docker_Edit_WorkersPollSuccess
	 * 
	 * @return string "Last success"
	 * @return string "Последний успех"
	 */
	public static function Docker_Edit_WorkersPollSuccess(...$argv): string { return ''; }

	/**
	 * Docker_Edit_WorkersPollNone
	 * 
	 * @return string "No workers assigned"
	 * @return string "Нет назначенных обработчиков"
	 */
	public static function Docker_Edit_WorkersPollNone(...$argv): string { return ''; }

	/**
	 * Docker_Edit_ContainersUpdatedAt
	 * 
	 * @return string "Container list updated"
	 * @return string "Список контейнеров обновлён"
	 */
	public static function Docker_Edit_ContainersUpdatedAt(...$argv): string { return ''; }

	/**
	 * Docker_Container_Table_Name
	 * 
	 * @return string "Name"
	 * @return string "Название"
	 */
	public static function Docker_Container_Table_Name(...$argv): string { return ''; }

	/**
	 * Docker_Container_Table_State
	 * 
	 * @return string "State"
	 * @return string "Состояние"
	 */
	public static function Docker_Container_Table_State(...$argv): string { return ''; }

	/**
	 * Docker_Container_Table_Status
	 * 
	 * @return string "Status"
	 * @return string "Статус"
	 */
	public static function Docker_Container_Table_Status(...$argv): string { return ''; }

	/**
	 * Docker_Container_Table_Created
	 * 
	 * @return string "Created"
	 * @return string "Дата создания"
	 */
	public static function Docker_Container_Table_Created(...$argv): string { return ''; }

	/**
	 * Docker_Container_Table_Ports
	 * 
	 * @return string "Ports"
	 * @return string "Порты"
	 */
	public static function Docker_Container_Table_Ports(...$argv): string { return ''; }

	/**
	 * Docker_Container_Table_Image
	 * 
	 * @return string "Image"
	 * @return string "Image"
	 */
	public static function Docker_Container_Table_Image(...$argv): string { return ''; }

	/**
	 * Docker_Container_Table_ImageId
	 * 
	 * @return string "Image ID"
	 * @return string "Image ID"
	 */
	public static function Docker_Container_Table_ImageId(...$argv): string { return ''; }

	/**
	 * Docker_Container_Table_Id
	 * 
	 * @return string "Container ID"
	 * @return string "Container ID"
	 */
	public static function Docker_Container_Table_Id(...$argv): string { return ''; }

	/**
	 * Server_Menu
	 * 
	 * @return string "Servers"
	 * @return string "Серверы"
	 */
	public static function Server_Menu(...$argv): string { return ''; }

	/**
	 * Server_PageTitle
	 * 
	 * @return string "Servers"
	 * @return string "Серверы"
	 */
	public static function Server_PageTitle(...$argv): string { return ''; }

	/**
	 * Server_Status_Disabled
	 * 
	 * @return string "Disabled"
	 * @return string "Выключен"
	 */
	public static function Server_Status_Disabled(...$argv): string { return ''; }

	/**
	 * Server_Status_Enabled
	 * 
	 * @return string "Enabled"
	 * @return string "Включён"
	 */
	public static function Server_Status_Enabled(...$argv): string { return ''; }

	/**
	 * Server_Permissions_Access
	 * 
	 * @return string "Access"
	 * @return string "Доступ"
	 */
	public static function Server_Permissions_Access(...$argv): string { return ''; }

	/**
	 * Server_Permissions_Secret
	 * 
	 * @return string "Agent key hash"
	 * @return string "Ключ агента"
	 */
	public static function Server_Permissions_Secret(...$argv): string { return ''; }

	/**
	 * Server_Permissions_Create
	 * 
	 * @return string "Create server"
	 * @return string "Создание сервера"
	 */
	public static function Server_Permissions_Create(...$argv): string { return ''; }

	/**
	 * Server_Delete_Title
	 * 
	 * @return string "Removing the server"
	 * @return string "Удаление сервера"
	 */
	public static function Server_Delete_Title(...$argv): string { return ''; }

	/**
	 * Server_Delete_Confirmation
	 * 
	 * @return string "Are you sure you want to delete the server {title}?"
	 * @return string "Удалить сервер {title}?"
	 */
	public static function Server_Delete_Confirmation(...$argv): string { return ''; }

	/**
	 * Server_Delete_NotFound
	 * 
	 * @return string "Server not found"
	 * @return string "Сервер не найден"
	 */
	public static function Server_Delete_NotFound(...$argv): string { return ''; }

	/**
	 * Server_Delete_PermissionDenied
	 * 
	 * @return string "You don\'t have permission to delete this server"
	 * @return string "Нет прав на удаление сервера"
	 */
	public static function Server_Delete_PermissionDenied(...$argv): string { return ''; }

	/**
	 * Server_Table_Title
	 * 
	 * @return string "Title"
	 * @return string "Название"
	 */
	public static function Server_Table_Title(...$argv): string { return ''; }

	/**
	 * Server_Table_Online
	 * 
	 * @return string "Online"
	 * @return string "Онлайн"
	 */
	public static function Server_Table_Online(...$argv): string { return ''; }

	/**
	 * Server_Table_Hostname
	 * 
	 * @return string "Hostname"
	 * @return string "Hostname"
	 */
	public static function Server_Table_Hostname(...$argv): string { return ''; }

	/**
	 * Server_Table_Load
	 * 
	 * @return string "Load"
	 * @return string "Load"
	 */
	public static function Server_Table_Load(...$argv): string { return ''; }

	/**
	 * Server_Table_Ips
	 * 
	 * @return string "IPs"
	 * @return string "IP"
	 */
	public static function Server_Table_Ips(...$argv): string { return ''; }

	/**
	 * Server_Table_AgentVersion
	 * 
	 * @return string "Agent"
	 * @return string "Агент"
	 */
	public static function Server_Table_AgentVersion(...$argv): string { return ''; }

	/**
	 * Server_Table_LastSeen
	 * 
	 * @return string "Last seen"
	 * @return string "Последний отчёт"
	 */
	public static function Server_Table_LastSeen(...$argv): string { return ''; }

	/**
	 * Server_Table_Actions
	 * 
	 * @return string "Actions"
	 * @return string "Действия"
	 */
	public static function Server_Table_Actions(...$argv): string { return ''; }

	/**
	 * Server_Table_Delete
	 * 
	 * @return string "Delete"
	 * @return string "Удалить"
	 */
	public static function Server_Table_Delete(...$argv): string { return ''; }

	/**
	 * Server_Table_Edit
	 * 
	 * @return string "Edit"
	 * @return string "Редактировать"
	 */
	public static function Server_Table_Edit(...$argv): string { return ''; }

	/**
	 * Server_Edit_CreateTitle
	 * 
	 * @return string "Create server"
	 * @return string "Создать сервер"
	 */
	public static function Server_Edit_CreateTitle(...$argv): string { return ''; }

	/**
	 * Server_Edit_EditTitle
	 * 
	 * @return string "Edit server &quot;%s&quot; [ID=%d]"
	 * @return string "Редактирование сервера &quot;%s&quot; [ID=%d]"
	 */
	public static function Server_Edit_EditTitle(...$argv): string { return ''; }

	/**
	 * Server_Edit_Title
	 * 
	 * @return string "Title"
	 * @return string "Название"
	 */
	public static function Server_Edit_Title(...$argv): string { return ''; }

	/**
	 * Server_Edit_Status
	 * 
	 * @return string "Status"
	 * @return string "Статус"
	 */
	public static function Server_Edit_Status(...$argv): string { return ''; }

	/**
	 * Server_Edit_AgentKeyHash
	 * 
	 * @return string "AGENT_KEY_HASH"
	 * @return string "AGENT_KEY_HASH"
	 */
	public static function Server_Edit_AgentKeyHash(...$argv): string { return ''; }

	/**
	 * Server_Edit_RegenerateKey
	 * 
	 * @return string "Regenerate agent key"
	 * @return string "Перевыпустить ключ агента"
	 */
	public static function Server_Edit_RegenerateKey(...$argv): string { return ''; }

	/**
	 * Server_Edit_CreateTime
	 * 
	 * @return string "Create time"
	 * @return string "Создан"
	 */
	public static function Server_Edit_CreateTime(...$argv): string { return ''; }

	/**
	 * Server_Edit_LastSeen
	 * 
	 * @return string "Last seen"
	 * @return string "Последний отчёт"
	 */
	public static function Server_Edit_LastSeen(...$argv): string { return ''; }

	/**
	 * Server_Edit_ChangeButton
	 * 
	 * @return string "Update"
	 * @return string "Сохранить"
	 */
	public static function Server_Edit_ChangeButton(...$argv): string { return ''; }

	/**
	 * Server_Edit_CreateButton
	 * 
	 * @return string "Create"
	 * @return string "Создать"
	 */
	public static function Server_Edit_CreateButton(...$argv): string { return ''; }

	/**
	 * Server_Edit_NameLengthError
	 * 
	 * @return string "Name length must be between 2 and 255 characters"
	 * @return string "Длина названия должна быть от 2 до 255 символов"
	 */
	public static function Server_Edit_NameLengthError(...$argv): string { return ''; }

	/**
	 * Server_Edit_NotFound
	 * 
	 * @return string "Server not found"
	 * @return string "Сервер не найден"
	 */
	public static function Server_Edit_NotFound(...$argv): string { return ''; }

	/**
	 * Server_Edit_PermissionDenied
	 * 
	 * @return string "You don\'t have permission to edit this server"
	 * @return string "Нет прав на редактирование сервера"
	 */
	public static function Server_Edit_PermissionDenied(...$argv): string { return ''; }

	/**
	 * Server_Edit_NotingChanged
	 * 
	 * @return string "Nothing changed"
	 * @return string "Ничего не изменилось"
	 */
	public static function Server_Edit_NotingChanged(...$argv): string { return ''; }

	/**
	 * Server_Edit_PermissionsHint
	 * 
	 * @return string "Grant access via Admin → Users/Groups → Permissions (subject type Servers)."
	 * @return string "Доступ выдаётся в Админ → Пользователи/Группы → Права (тип Servers)."
	 */
	public static function Server_Edit_PermissionsHint(...$argv): string { return ''; }

	/**
	 * Server_Edit_CreateInstallHint
	 * 
	 * @return string "After create you will get AGENT_KEY_HASH and an install script for the host agent."
	 * @return string "После создания появится AGENT_KEY_HASH и скрипт установки агента на хост."
	 */
	public static function Server_Edit_CreateInstallHint(...$argv): string { return ''; }

	/**
	 * Server_Edit_InstallTitle
	 * 
	 * @return string "Install agent on the server"
	 * @return string "Установка агента на сервер"
	 */
	public static function Server_Edit_InstallTitle(...$argv): string { return ''; }

	/**
	 * Server_Edit_InstallHint
	 * 
	 * @return string "Run as root on the target host (amd64 or arm64 is detected automatically). The key below is already filled in."
	 * @return string "Запусти от root на целевом хосте (amd64/arm64 определится сам). Ключ уже подставлен."
	 */
	public static function Server_Edit_InstallHint(...$argv): string { return ''; }

	/**
	 * Server_Edit_InstallCopy
	 * 
	 * @return string "Copy script"
	 * @return string "Скопировать скрипт"
	 */
	public static function Server_Edit_InstallCopy(...$argv): string { return ''; }

	/**
	 * Server_Edit_StatusTitle
	 * 
	 * @return string "Current status"
	 * @return string "Текущее состояние"
	 */
	public static function Server_Edit_StatusTitle(...$argv): string { return ''; }

	/**
	 * Server_Edit_Disks
	 * 
	 * @return string "Disks"
	 * @return string "Диски"
	 */
	public static function Server_Edit_Disks(...$argv): string { return ''; }

	/**
	 * Server_Edit_Network
	 * 
	 * @return string "Network"
	 * @return string "Сеть"
	 */
	public static function Server_Edit_Network(...$argv): string { return ''; }

	/**
	 * Server_Edit_ListenersTitle
	 * 
	 * @return string "Listening ports"
	 * @return string "Слушающие порты"
	 */
	public static function Server_Edit_ListenersTitle(...$argv): string { return ''; }

	/**
	 * Server_Edit_ListenersProtocol
	 * 
	 * @return string "Protocol"
	 * @return string "Протокол"
	 */
	public static function Server_Edit_ListenersProtocol(...$argv): string { return ''; }

	/**
	 * Server_Edit_ListenersIP
	 * 
	 * @return string "IP"
	 * @return string "IP"
	 */
	public static function Server_Edit_ListenersIP(...$argv): string { return ''; }

	/**
	 * Server_Edit_ListenersPort
	 * 
	 * @return string "Port"
	 * @return string "Порт"
	 */
	public static function Server_Edit_ListenersPort(...$argv): string { return ''; }

	/**
	 * Server_Edit_ListenersService
	 * 
	 * @return string "Service"
	 * @return string "Сервис"
	 */
	public static function Server_Edit_ListenersService(...$argv): string { return ''; }

	/**
	 * Server_Edit_ListenersProcess
	 * 
	 * @return string "Process"
	 * @return string "Процесс"
	 */
	public static function Server_Edit_ListenersProcess(...$argv): string { return ''; }

	/**
	 * Server_Edit_ListenersPID
	 * 
	 * @return string "PID"
	 * @return string "PID"
	 */
	public static function Server_Edit_ListenersPID(...$argv): string { return ''; }

	/**
	 * Server_Edit_ChartsTitle
	 * 
	 * @return string "Last 24 hours"
	 * @return string "Последние 24 часа"
	 */
	public static function Server_Edit_ChartsTitle(...$argv): string { return ''; }

	/**
	 * Server_Edit_TempChartTitle
	 * 
	 * @return string "Temperature"
	 * @return string "Температура"
	 */
	public static function Server_Edit_TempChartTitle(...$argv): string { return ''; }

	/**
	 * Server_Edit_UptimeChartTitle
	 * 
	 * @return string "Uptime"
	 * @return string "Аптайм"
	 */
	public static function Server_Edit_UptimeChartTitle(...$argv): string { return ''; }

	/**
	 * Server_Edit_DockerCpuChartTitle
	 * 
	 * @return string "Docker CPU"
	 * @return string "Docker CPU"
	 */
	public static function Server_Edit_DockerCpuChartTitle(...$argv): string { return ''; }

	/**
	 * Server_Edit_DockerMemChartTitle
	 * 
	 * @return string "Docker memory"
	 * @return string "Docker память"
	 */
	public static function Server_Edit_DockerMemChartTitle(...$argv): string { return ''; }

	/**
	 * Server_Edit_DockerTitle
	 * 
	 * @return string "Docker containers"
	 * @return string "Docker-контейнеры"
	 */
	public static function Server_Edit_DockerTitle(...$argv): string { return ''; }

	/**
	 * Server_Edit_SystemdTitle
	 * 
	 * @return string "Systemd services"
	 * @return string "Сервисы systemd"
	 */
	public static function Server_Edit_SystemdTitle(...$argv): string { return ''; }

	/**
	 * Server_Edit_SystemdFilter
	 * 
	 * @return string "Filter…"
	 * @return string "Фильтр…"
	 */
	public static function Server_Edit_SystemdFilter(...$argv): string { return ''; }

	/**
	 * Server_Edit_Uptime
	 * 
	 * @return string "Uptime"
	 * @return string "Аптайм"
	 */
	public static function Server_Edit_Uptime(...$argv): string { return ''; }

	/**
	 * Server_Edit_Temperature
	 * 
	 * @return string "Temperature"
	 * @return string "Температура"
	 */
	public static function Server_Edit_Temperature(...$argv): string { return ''; }

	/**
	 * Server_Edit_ProxmoxTitle
	 * 
	 * @return string "Proxmox guests"
	 * @return string "Гости Proxmox"
	 */
	public static function Server_Edit_ProxmoxTitle(...$argv): string { return ''; }

	/**
	 * Server_Edit_ProcessesTitle
	 * 
	 * @return string "Processes"
	 * @return string "Процессы"
	 */
	public static function Server_Edit_ProcessesTitle(...$argv): string { return ''; }

	/**
	 * Server_Edit_AuthTitle
	 * 
	 * @return string "Auth events"
	 * @return string "Авторизации"
	 */
	public static function Server_Edit_AuthTitle(...$argv): string { return ''; }

	/**
	 * Server_Update_GlobalTitle
	 * 
	 * @return string "Agent target version"
	 * @return string "Целевая версия агента"
	 */
	public static function Server_Update_GlobalTitle(...$argv): string { return ''; }

	/**
	 * Server_Update_GlobalHint
	 * 
	 * @return string "Agents with AUTO_UPDATE=true pull this GitHub release tag when their reported version differs. Leave empty to disable forced updates. Per-server override wins when set."
	 * @return string "Агенты с AUTO_UPDATE=true скачают этот тег с GitHub Releases, если их версия другая. Пусто — не принуждать. Override на сервере имеет приоритет."
	 */
	public static function Server_Update_GlobalHint(...$argv): string { return ''; }

	/**
	 * Server_Update_OpenButton
	 * 
	 * @return string "Target version"
	 * @return string "Целевая версия"
	 */
	public static function Server_Update_OpenButton(...$argv): string { return ''; }

	/**
	 * Server_Update_DesiredVersion
	 * 
	 * @return string "Desired version"
	 * @return string "Целевая версия"
	 */
	public static function Server_Update_DesiredVersion(...$argv): string { return ''; }

	/**
	 * Server_Update_SaveGlobal
	 * 
	 * @return string "Save target version"
	 * @return string "Сохранить целевую версию"
	 */
	public static function Server_Update_SaveGlobal(...$argv): string { return ''; }

	/**
	 * Server_Update_GlobalSaved
	 * 
	 * @return string "Target agent version saved"
	 * @return string "Целевая версия агента сохранена"
	 */
	public static function Server_Update_GlobalSaved(...$argv): string { return ''; }

	/**
	 * Server_Update_OverrideVersion
	 * 
	 * @return string "Desired agent version (override)"
	 * @return string "Целевая версия агента (override)"
	 */
	public static function Server_Update_OverrideVersion(...$argv): string { return ''; }

	/**
	 * Server_Update_OverridePlaceholder
	 * 
	 * @return string "empty = use global"
	 * @return string "пусто = глобальная"
	 */
	public static function Server_Update_OverridePlaceholder(...$argv): string { return ''; }

	/**
	 * Server_Update_EffectiveDesired
	 * 
	 * @return string "Effective target: %s"
	 * @return string "Эффективная цель: %s"
	 */
	public static function Server_Update_EffectiveDesired(...$argv): string { return ''; }

	/**
	 * Server_Update_RequestNow
	 * 
	 * @return string "Update agent now"
	 * @return string "Обновить агент сейчас"
	 */
	public static function Server_Update_RequestNow(...$argv): string { return ''; }

	/**
	 * Server_Update_Requested
	 * 
	 * @return string "Update queued — agent will pull on the next report"
	 * @return string "Обновление поставлено в очередь — агент подтянет на следующем отчёте"
	 */
	public static function Server_Update_Requested(...$argv): string { return ''; }

	/**
	 * Events_Menu
	 * 
	 * @return string "Events"
	 * @return string "События"
	 */
	public static function Events_Menu(...$argv): string { return ''; }

	/**
	 * Events_PageTitle
	 * 
	 * @return string "Events"
	 * @return string "События"
	 */
	public static function Events_PageTitle(...$argv): string { return ''; }

	/**
	 * Events_Empty
	 * 
	 * @return string "No events found"
	 * @return string "События не найдены"
	 */
	public static function Events_Empty(...$argv): string { return ''; }

	/**
	 * Events_Filter_From
	 * 
	 * @return string "From"
	 * @return string "С"
	 */
	public static function Events_Filter_From(...$argv): string { return ''; }

	/**
	 * Events_Filter_To
	 * 
	 * @return string "To"
	 * @return string "По"
	 */
	public static function Events_Filter_To(...$argv): string { return ''; }

	/**
	 * Events_Filter_Monitor
	 * 
	 * @return string "Monitor"
	 * @return string "Монитор"
	 */
	public static function Events_Filter_Monitor(...$argv): string { return ''; }

	/**
	 * Events_Filter_Worker
	 * 
	 * @return string "Worker"
	 * @return string "Обработчик"
	 */
	public static function Events_Filter_Worker(...$argv): string { return ''; }

	/**
	 * Events_Filter_Status
	 * 
	 * @return string "Status"
	 * @return string "Статус"
	 */
	public static function Events_Filter_Status(...$argv): string { return ''; }

	/**
	 * Events_Filter_All
	 * 
	 * @return string "All"
	 * @return string "Все"
	 */
	public static function Events_Filter_All(...$argv): string { return ''; }

	/**
	 * Events_Filter_Error
	 * 
	 * @return string "Response error"
	 * @return string "Ошибка ответа"
	 */
	public static function Events_Filter_Error(...$argv): string { return ''; }

	/**
	 * Events_Filter_ErrorPlaceholder
	 * 
	 * @return string "Search in error text"
	 * @return string "Поиск по тексту ошибки"
	 */
	public static function Events_Filter_ErrorPlaceholder(...$argv): string { return ''; }

	/**
	 * Events_Filter_PerPage
	 * 
	 * @return string "Per page"
	 * @return string "На странице"
	 */
	public static function Events_Filter_PerPage(...$argv): string { return ''; }

	/**
	 * Events_Filter_Apply
	 * 
	 * @return string "Apply"
	 * @return string "Применить"
	 */
	public static function Events_Filter_Apply(...$argv): string { return ''; }

	/**
	 * Events_Table_Status
	 * 
	 * @return string "Status"
	 * @return string "Статус"
	 */
	public static function Events_Table_Status(...$argv): string { return ''; }

	/**
	 * Events_Table_Monitor
	 * 
	 * @return string "Monitor"
	 * @return string "Монитор"
	 */
	public static function Events_Table_Monitor(...$argv): string { return ''; }

	/**
	 * Events_Table_Worker
	 * 
	 * @return string "Worker"
	 * @return string "Обработчик"
	 */
	public static function Events_Table_Worker(...$argv): string { return ''; }

	/**
	 * Events_Table_Time
	 * 
	 * @return string "Time"
	 * @return string "Время"
	 */
	public static function Events_Table_Time(...$argv): string { return ''; }

	/**
	 * Events_Table_StatusCode
	 * 
	 * @return string "Status code"
	 * @return string "Код ответа"
	 */
	public static function Events_Table_StatusCode(...$argv): string { return ''; }

	/**
	 * Events_Table_ResponseError
	 * 
	 * @return string "Response error"
	 * @return string "Ошибка ответа"
	 */
	public static function Events_Table_ResponseError(...$argv): string { return ''; }

	/**
	 * Events_Pagination_Total
	 * 
	 * @return string "Total: %d"
	 * @return string "Всего: %d"
	 */
	public static function Events_Pagination_Total(...$argv): string { return ''; }

	/**
	 * Maintenances_Menu
	 * 
	 * @return string "Maintenances"
	 * @return string "Тех. работы"
	 */
	public static function Maintenances_Menu(...$argv): string { return ''; }

	/**
	 * Maintenances_PageTitle
	 * 
	 * @return string "Maintenances"
	 * @return string "Технические работы"
	 */
	public static function Maintenances_PageTitle(...$argv): string { return ''; }

	/**
	 * Maintenances_Permissions_Access
	 * 
	 * @return string "Access"
	 * @return string "Доступ"
	 */
	public static function Maintenances_Permissions_Access(...$argv): string { return ''; }

	/**
	 * Maintenances_Permissions_Create
	 * 
	 * @return string "Create maintenance"
	 * @return string "Создание технической работы"
	 */
	public static function Maintenances_Permissions_Create(...$argv): string { return ''; }

	/**
	 * Maintenances_Copy_PermissionDenied
	 * 
	 * @return string "You don\'t have permission to copy this maintenance"
	 * @return string "У вас нет прав на копирование этой технической работы"
	 */
	public static function Maintenances_Copy_PermissionDenied(...$argv): string { return ''; }

	/**
	 * Maintenances_Copy_NotFound
	 * 
	 * @return string "Maintenance not found"
	 * @return string "Техническая работа не найдена"
	 */
	public static function Maintenances_Copy_NotFound(...$argv): string { return ''; }

	/**
	 * Maintenances_Delete_Title
	 * 
	 * @return string "Delete maintenance"
	 * @return string "Удаление технической работы"
	 */
	public static function Maintenances_Delete_Title(...$argv): string { return ''; }

	/**
	 * Maintenances_Delete_Confirmation
	 * 
	 * @return string "Are you sure you want to delete the maintenance {title}?"
	 * @return string "Вы уверены, что хотите удалить техническую работу {title}?"
	 */
	public static function Maintenances_Delete_Confirmation(...$argv): string { return ''; }

	/**
	 * Maintenances_Delete_PermissionDenied
	 * 
	 * @return string "You don\'t have permission to delete this maintenance"
	 * @return string "У вас нет прав на удаления этой технической работы"
	 */
	public static function Maintenances_Delete_PermissionDenied(...$argv): string { return ''; }

	/**
	 * Maintenances_Delete_NotFound
	 * 
	 * @return string "Maintenance not found"
	 * @return string "Техническая работа не найдена"
	 */
	public static function Maintenances_Delete_NotFound(...$argv): string { return ''; }

	/**
	 * Maintenances_Table_Title
	 * 
	 * @return string "Title"
	 * @return string "Название"
	 */
	public static function Maintenances_Table_Title(...$argv): string { return ''; }

	/**
	 * Maintenances_Table_StartTime
	 * 
	 * @return string "Start time"
	 * @return string "Время начала"
	 */
	public static function Maintenances_Table_StartTime(...$argv): string { return ''; }

	/**
	 * Maintenances_Table_FinishTime
	 * 
	 * @return string "End time"
	 * @return string "Время окончания"
	 */
	public static function Maintenances_Table_FinishTime(...$argv): string { return ''; }

	/**
	 * Maintenances_Table_CreateTime
	 * 
	 * @return string "Create time"
	 * @return string "Время создания"
	 */
	public static function Maintenances_Table_CreateTime(...$argv): string { return ''; }

	/**
	 * Maintenances_Table_UpdateTime
	 * 
	 * @return string "Update time"
	 * @return string "Время обновления"
	 */
	public static function Maintenances_Table_UpdateTime(...$argv): string { return ''; }

	/**
	 * Maintenances_Table_Actions
	 * 
	 * @return string "Actions"
	 * @return string "Действия"
	 */
	public static function Maintenances_Table_Actions(...$argv): string { return ''; }

	/**
	 * Maintenances_Table_Copy
	 * 
	 * @return string "Copy"
	 * @return string "Копировать"
	 */
	public static function Maintenances_Table_Copy(...$argv): string { return ''; }

	/**
	 * Maintenances_Table_Delete
	 * 
	 * @return string "Delete"
	 * @return string "Удалить"
	 */
	public static function Maintenances_Table_Delete(...$argv): string { return ''; }

	/**
	 * Maintenances_Table_Edit
	 * 
	 * @return string "Edit"
	 * @return string "Редактировать"
	 */
	public static function Maintenances_Table_Edit(...$argv): string { return ''; }

	/**
	 * Maintenances_Edit_CreateTitle
	 * 
	 * @return string "Create maintenance"
	 * @return string "Создание тех. работы"
	 */
	public static function Maintenances_Edit_CreateTitle(...$argv): string { return ''; }

	/**
	 * Maintenances_Edit_EditTitle
	 * 
	 * @return string "Edit maintenance &quot;%s&quot; [ID=%d]"
	 * @return string "Редактирование тех. работы &quot;%s&quot; [ID=%d]"
	 */
	public static function Maintenances_Edit_EditTitle(...$argv): string { return ''; }

	/**
	 * Maintenances_Edit_Title
	 * 
	 * @return string "Title"
	 * @return string "Название"
	 */
	public static function Maintenances_Edit_Title(...$argv): string { return ''; }

	/**
	 * Maintenances_Edit_StartTime
	 * 
	 * @return string "Start time"
	 * @return string "Время начала"
	 */
	public static function Maintenances_Edit_StartTime(...$argv): string { return ''; }

	/**
	 * Maintenances_Edit_FinishTime
	 * 
	 * @return string "End time"
	 * @return string "Время окончания"
	 */
	public static function Maintenances_Edit_FinishTime(...$argv): string { return ''; }

	/**
	 * Maintenances_Edit_CreateTime
	 * 
	 * @return string "Create time"
	 * @return string "Время создания"
	 */
	public static function Maintenances_Edit_CreateTime(...$argv): string { return ''; }

	/**
	 * Maintenances_Edit_UpdateTime
	 * 
	 * @return string "Update time"
	 * @return string "Время обновления"
	 */
	public static function Maintenances_Edit_UpdateTime(...$argv): string { return ''; }

	/**
	 * Maintenances_Edit_ChangeButton
	 * 
	 * @return string "Update"
	 * @return string "Обновить"
	 */
	public static function Maintenances_Edit_ChangeButton(...$argv): string { return ''; }

	/**
	 * Maintenances_Edit_CreateButton
	 * 
	 * @return string "Create"
	 * @return string "Создать"
	 */
	public static function Maintenances_Edit_CreateButton(...$argv): string { return ''; }

	/**
	 * Maintenances_Edit_Monitors
	 * 
	 * @return string "Monitors"
	 * @return string "Мониторы"
	 */
	public static function Maintenances_Edit_Monitors(...$argv): string { return ''; }

	/**
	 * Maintenances_Edit_NameLengthError
	 * 
	 * @return string "Title length must be between 2 and 255 characters"
	 * @return string "Название должно быть от 2 до 255 символов"
	 */
	public static function Maintenances_Edit_NameLengthError(...$argv): string { return ''; }

	/**
	 * Maintenances_Edit_NotFound
	 * 
	 * @return string "Maintenance not found"
	 * @return string "Техническая работа не найдена"
	 */
	public static function Maintenances_Edit_NotFound(...$argv): string { return ''; }

	/**
	 * Maintenances_Edit_PermissionDenied
	 * 
	 * @return string "You don\'t have permission to edit this maintenance"
	 * @return string "У вас нет прав на редактирование этой технической работы"
	 */
	public static function Maintenances_Edit_PermissionDenied(...$argv): string { return ''; }

	/**
	 * Maintenances_Edit_NotingChanged
	 * 
	 * @return string "Nothing changed"
	 * @return string "Ничего не изменилось"
	 */
	public static function Maintenances_Edit_NotingChanged(...$argv): string { return ''; }

	/**
	 * Maintenances_Edit_TimeError
	 * 
	 * @return string "Time error"
	 * @return string "Ошибка времени"
	 */
	public static function Maintenances_Edit_TimeError(...$argv): string { return ''; }

	/**
	 * Api_Menu
	 * 
	 * @return string "API"
	 * @return string "API"
	 */
	public static function Api_Menu(...$argv): string { return ''; }

	/**
	 * Api_Settings_PageTitle
	 * 
	 * @return string "API tokens"
	 * @return string "API-токены"
	 */
	public static function Api_Settings_PageTitle(...$argv): string { return ''; }

	/**
	 * Api_Settings_CreateTitle
	 * 
	 * @return string "Create token"
	 * @return string "Создать токен"
	 */
	public static function Api_Settings_CreateTitle(...$argv): string { return ''; }

	/**
	 * Api_Settings_Title
	 * 
	 * @return string "Name"
	 * @return string "Название"
	 */
	public static function Api_Settings_Title(...$argv): string { return ''; }

	/**
	 * Api_Settings_Token
	 * 
	 * @return string "Token"
	 * @return string "Токен"
	 */
	public static function Api_Settings_Token(...$argv): string { return ''; }

	/**
	 * Api_Settings_Prefix
	 * 
	 * @return string "Prefix"
	 * @return string "Префикс"
	 */
	public static function Api_Settings_Prefix(...$argv): string { return ''; }

	/**
	 * Api_Settings_LastUsedTime
	 * 
	 * @return string "Last used"
	 * @return string "Последнее использование"
	 */
	public static function Api_Settings_LastUsedTime(...$argv): string { return ''; }

	/**
	 * Api_Settings_CreateTime
	 * 
	 * @return string "Created"
	 * @return string "Создан"
	 */
	public static function Api_Settings_CreateTime(...$argv): string { return ''; }

	/**
	 * Api_Settings_Actions
	 * 
	 * @return string "Actions"
	 * @return string "Действия"
	 */
	public static function Api_Settings_Actions(...$argv): string { return ''; }

	/**
	 * Api_Settings_Revoke
	 * 
	 * @return string "Revoke"
	 * @return string "Отозвать"
	 */
	public static function Api_Settings_Revoke(...$argv): string { return ''; }

	/**
	 * Api_Settings_CreateButton
	 * 
	 * @return string "Create"
	 * @return string "Создать"
	 */
	public static function Api_Settings_CreateButton(...$argv): string { return ''; }

	/**
	 * Api_Settings_CreatedOnce
	 * 
	 * @return string "Copy this token now. It will not be shown again."
	 * @return string "Скопируйте токен сейчас. Повторно он показан не будет."
	 */
	public static function Api_Settings_CreatedOnce(...$argv): string { return ''; }

	/**
	 * Api_Settings_Copy
	 * 
	 * @return string "Copy"
	 * @return string "Копировать"
	 */
	public static function Api_Settings_Copy(...$argv): string { return ''; }

	/**
	 * Api_Settings_Copied
	 * 
	 * @return string "Copied"
	 * @return string "Скопировано"
	 */
	public static function Api_Settings_Copied(...$argv): string { return ''; }

	/**
	 * Api_Settings_NameLengthError
	 * 
	 * @return string "Name length must be between 2 and 255 characters"
	 * @return string "Название должно быть от 2 до 255 символов"
	 */
	public static function Api_Settings_NameLengthError(...$argv): string { return ''; }

	/**
	 * Api_Settings_CreateError
	 * 
	 * @return string "Unable to create token"
	 * @return string "Не удалось создать токен"
	 */
	public static function Api_Settings_CreateError(...$argv): string { return ''; }

	/**
	 * Api_Settings_CreateSuccess
	 * 
	 * @return string "Token created"
	 * @return string "Токен создан"
	 */
	public static function Api_Settings_CreateSuccess(...$argv): string { return ''; }

	/**
	 * Api_Settings_RevokeSuccess
	 * 
	 * @return string "Token revoked"
	 * @return string "Токен отозван"
	 */
	public static function Api_Settings_RevokeSuccess(...$argv): string { return ''; }

	/**
	 * Api_Settings_RevokeConfirmation
	 * 
	 * @return string "Revoke token {title}?"
	 * @return string "Отозвать токен {title}?"
	 */
	public static function Api_Settings_RevokeConfirmation(...$argv): string { return ''; }

	/**
	 * Api_Settings_NotFound
	 * 
	 * @return string "Token not found"
	 * @return string "Токен не найден"
	 */
	public static function Api_Settings_NotFound(...$argv): string { return ''; }

	/**
	 * Api_Settings_DocsHint
	 * 
	 * @return string "GET /api/v1/status/ with Authorization: Bearer &lt;token&gt;. The response includes only monitors you can read that have “Expose in /api/v1/status/” enabled. Full REST docs (Swagger): /api/docs/."
	 * @return string "GET /api/v1/status/ с заголовком Authorization: Bearer &lt;token&gt;. В ответе только мониторы с правом чтения и включённым флагом «Отдавать в /api/v1/status/». Полная REST-документация (Swagger): /api/docs/."
	 */
	public static function Api_Settings_DocsHint(...$argv): string { return ''; }

	/**
	 * Api_Settings_DocsLink
	 * 
	 * @return string "API documentation (Swagger)"
	 * @return string "Документация API (Swagger)"
	 */
	public static function Api_Settings_DocsLink(...$argv): string { return ''; }

	/**
	 * Api_Docs_PageTitle
	 * 
	 * @return string "API documentation"
	 * @return string "Документация API"
	 */
	public static function Api_Docs_PageTitle(...$argv): string { return ''; }

	/**
	 * Api_Docs_BackToTokens
	 * 
	 * @return string "API tokens"
	 * @return string "API-токены"
	 */
	public static function Api_Docs_BackToTokens(...$argv): string { return ''; }

	/**
	 * Api_Docs_Intro
	 * 
	 * @return string "OpenAPI reference for /api/v1/status/ and /api/v2. Use Authorize with a token from API tokens. MCP tool api_docs reads the same document."
	 * @return string "OpenAPI-справочник для /api/v1/status/ и /api/v2. В Authorize укажите токен со страницы API-токенов. MCP-инструмент api_docs читает тот же документ."
	 */
	public static function Api_Docs_Intro(...$argv): string { return ''; }

	/**
	 * Signature_Menu
	 * 
	 * @return string "Signatures"
	 * @return string "Подписи"
	 */
	public static function Signature_Menu(...$argv): string { return ''; }

	/**
	 * Signature_PageTitle
	 * 
	 * @return string "Alert signatures"
	 * @return string "Подписи уведомлений"
	 */
	public static function Signature_PageTitle(...$argv): string { return ''; }

	/**
	 * Signature_Permissions_Access
	 * 
	 * @return string "Access"
	 * @return string "Доступ"
	 */
	public static function Signature_Permissions_Access(...$argv): string { return ''; }

	/**
	 * Signature_Permissions_Create
	 * 
	 * @return string "Create signature"
	 * @return string "Создание подписи"
	 */
	public static function Signature_Permissions_Create(...$argv): string { return ''; }

	/**
	 * Signature_Status_Disabled
	 * 
	 * @return string "Disabled"
	 * @return string "Выключена"
	 */
	public static function Signature_Status_Disabled(...$argv): string { return ''; }

	/**
	 * Signature_Status_Enabled
	 * 
	 * @return string "Enabled"
	 * @return string "Включена"
	 */
	public static function Signature_Status_Enabled(...$argv): string { return ''; }

	/**
	 * Signature_Delete_Title
	 * 
	 * @return string "Removing the signature"
	 * @return string "Удаление подписи"
	 */
	public static function Signature_Delete_Title(...$argv): string { return ''; }

	/**
	 * Signature_Delete_Confirmation
	 * 
	 * @return string "Are you sure you want to delete the signature {title}?"
	 * @return string "Вы уверены, что хотите удалить подпись {title}?"
	 */
	public static function Signature_Delete_Confirmation(...$argv): string { return ''; }

	/**
	 * Signature_Delete_PermissionDenied
	 * 
	 * @return string "You don\'t have permission to delete this signature"
	 * @return string "У вас нет прав на удаление этой подписи"
	 */
	public static function Signature_Delete_PermissionDenied(...$argv): string { return ''; }

	/**
	 * Signature_Delete_NotFound
	 * 
	 * @return string "Signature not found"
	 * @return string "Подпись не найдена"
	 */
	public static function Signature_Delete_NotFound(...$argv): string { return ''; }

	/**
	 * Signature_Table_Project
	 * 
	 * @return string "Project"
	 * @return string "Проект"
	 */
	public static function Signature_Table_Project(...$argv): string { return ''; }

	/**
	 * Signature_Table_Title
	 * 
	 * @return string "Title"
	 * @return string "Название"
	 */
	public static function Signature_Table_Title(...$argv): string { return ''; }

	/**
	 * Signature_Table_Status
	 * 
	 * @return string "Status"
	 * @return string "Статус"
	 */
	public static function Signature_Table_Status(...$argv): string { return ''; }

	/**
	 * Signature_Table_TextPreview
	 * 
	 * @return string "Text"
	 * @return string "Текст"
	 */
	public static function Signature_Table_TextPreview(...$argv): string { return ''; }

	/**
	 * Signature_Table_CreateTime
	 * 
	 * @return string "Create time"
	 * @return string "Время создания"
	 */
	public static function Signature_Table_CreateTime(...$argv): string { return ''; }

	/**
	 * Signature_Table_UpdateTime
	 * 
	 * @return string "Update time"
	 * @return string "Время обновления"
	 */
	public static function Signature_Table_UpdateTime(...$argv): string { return ''; }

	/**
	 * Signature_Table_Actions
	 * 
	 * @return string "Actions"
	 * @return string "Действия"
	 */
	public static function Signature_Table_Actions(...$argv): string { return ''; }

	/**
	 * Signature_Table_Delete
	 * 
	 * @return string "Delete"
	 * @return string "Удалить"
	 */
	public static function Signature_Table_Delete(...$argv): string { return ''; }

	/**
	 * Signature_Table_Edit
	 * 
	 * @return string "Edit"
	 * @return string "Редактировать"
	 */
	public static function Signature_Table_Edit(...$argv): string { return ''; }

	/**
	 * Signature_Create_PermissionDenied
	 * 
	 * @return string "You don\'t have permission to create a signature"
	 * @return string "У вас нет прав на создание подписи"
	 */
	public static function Signature_Create_PermissionDenied(...$argv): string { return ''; }

	/**
	 * Signature_Edit_CreateTitle
	 * 
	 * @return string "Create signature"
	 * @return string "Создание подписи"
	 */
	public static function Signature_Edit_CreateTitle(...$argv): string { return ''; }

	/**
	 * Signature_Edit_EditTitle
	 * 
	 * @return string "Edit signature &quot;%s&quot; [ID=%d]"
	 * @return string "Редактирование подписи &quot;%s&quot; [ID=%d]"
	 */
	public static function Signature_Edit_EditTitle(...$argv): string { return ''; }

	/**
	 * Signature_Edit_Project
	 * 
	 * @return string "Project"
	 * @return string "Проект"
	 */
	public static function Signature_Edit_Project(...$argv): string { return ''; }

	/**
	 * Signature_Edit_Title
	 * 
	 * @return string "Title"
	 * @return string "Название"
	 */
	public static function Signature_Edit_Title(...$argv): string { return ''; }

	/**
	 * Signature_Edit_Status
	 * 
	 * @return string "Status"
	 * @return string "Статус"
	 */
	public static function Signature_Edit_Status(...$argv): string { return ''; }

	/**
	 * Signature_Edit_Text
	 * 
	 * @return string "Signature text"
	 * @return string "Текст подписи"
	 */
	public static function Signature_Edit_Text(...$argv): string { return ''; }

	/**
	 * Signature_Edit_CreateTime
	 * 
	 * @return string "Create time"
	 * @return string "Время создания"
	 */
	public static function Signature_Edit_CreateTime(...$argv): string { return ''; }

	/**
	 * Signature_Edit_UpdateTime
	 * 
	 * @return string "Update time"
	 * @return string "Время обновления"
	 */
	public static function Signature_Edit_UpdateTime(...$argv): string { return ''; }

	/**
	 * Signature_Edit_ChangeButton
	 * 
	 * @return string "Update"
	 * @return string "Обновить"
	 */
	public static function Signature_Edit_ChangeButton(...$argv): string { return ''; }

	/**
	 * Signature_Edit_CreateButton
	 * 
	 * @return string "Create"
	 * @return string "Создать"
	 */
	public static function Signature_Edit_CreateButton(...$argv): string { return ''; }

	/**
	 * Signature_Edit_NameLengthError
	 * 
	 * @return string "Title length must be between 1 and 255 characters"
	 * @return string "Название должно быть от 1 до 255 символов"
	 */
	public static function Signature_Edit_NameLengthError(...$argv): string { return ''; }

	/**
	 * Signature_Edit_ProjectLengthError
	 * 
	 * @return string "Project must be at most 255 characters"
	 * @return string "Проект должен быть не длиннее 255 символов"
	 */
	public static function Signature_Edit_ProjectLengthError(...$argv): string { return ''; }

	/**
	 * Signature_Edit_DuplicateError
	 * 
	 * @return string "A signature with this project and title already exists"
	 * @return string "Подпись с таким проектом и названием уже существует"
	 */
	public static function Signature_Edit_DuplicateError(...$argv): string { return ''; }

	/**
	 * Signature_Edit_NotFound
	 * 
	 * @return string "Signature not found"
	 * @return string "Подпись не найдена"
	 */
	public static function Signature_Edit_NotFound(...$argv): string { return ''; }

	/**
	 * Signature_Edit_PermissionDenied
	 * 
	 * @return string "You don\'t have permission to edit this signature"
	 * @return string "У вас нет прав на редактирование этой подписи"
	 */
	public static function Signature_Edit_PermissionDenied(...$argv): string { return ''; }

	/**
	 * Signature_Edit_NotingChanged
	 * 
	 * @return string "Nothing changed"
	 * @return string "Ничего не изменилось"
	 */
	public static function Signature_Edit_NotingChanged(...$argv): string { return ''; }

	/**
	 * Sharing_Title
	 *
	 * @return string "Share"
	 * @return string "Доступ"
	 */
	public static function Sharing_Title(...$argv): string { return ''; }

	/**
	 * Sharing_User
	 *
	 * @return string "User"
	 * @return string "Пользователь"
	 */
	public static function Sharing_User(...$argv): string { return ''; }

	/**
	 * Sharing_Group
	 *
	 * @return string "Group"
	 * @return string "Группа"
	 */
	public static function Sharing_Group(...$argv): string { return ''; }

	/**
	 * Sharing_Target
	 *
	 * @return string "Email or exact group name"
	 * @return string "Email или точное название группы"
	 */
	public static function Sharing_Target(...$argv): string { return ''; }

	/**
	 * Sharing_Read
	 *
	 * @return string "View"
	 * @return string "Просмотр"
	 */
	public static function Sharing_Read(...$argv): string { return ''; }

	/**
	 * Sharing_Edit
	 *
	 * @return string "Edit"
	 * @return string "Редактирование"
	 */
	public static function Sharing_Edit(...$argv): string { return ''; }

	/**
	 * Sharing_Save
	 *
	 * @return string "Save"
	 * @return string "Сохранить"
	 */
	public static function Sharing_Save(...$argv): string { return ''; }

	/**
	 * Sharing_Revoke
	 *
	 * @return string "Revoke"
	 * @return string "Отозвать"
	 */
	public static function Sharing_Revoke(...$argv): string { return ''; }

	/**
	 * Sharing_Back
	 *
	 * @return string "Back to list"
	 * @return string "К списку"
	 */
	public static function Sharing_Back(...$argv): string { return ''; }

	/**
	 * Sharing_Direct
	 *
	 * @return string "Only direct grants you can manage are shown. Enter the same recipient again to change their role. Revoking a grant preserves access through groups and folders."
	 * @return string "Здесь показаны прямые назначения, которые вы можете менять. Чтобы изменить уровень, укажите того же получателя ещё раз. При отзыве сохраняется доступ через группы и папки."
	 */
	public static function Sharing_Direct(...$argv): string { return ''; }

	/**
	 * Sharing_Monitor
	 *
	 * @return string "Recipients can view monitor settings. Check for sensitive data before sharing."
	 * @return string "Получатель сможет просматривать настройки монитора. Перед выдачей доступа проверьте, нет ли в них конфиденциальных данных."
	 */
	public static function Sharing_Monitor(...$argv): string { return ''; }

	/**
	 * Sharing_Folder
	 *
	 * @return string "Access applies to all folder contents, including new monitors."
	 * @return string "Права распространяются на всё содержимое папки, включая новые мониторы."
	 */
	public static function Sharing_Folder(...$argv): string { return ''; }

	/**
	 * Sharing_Server
	 *
	 * @return string "Server editors can view and rotate the agent key."
	 * @return string "Редактор сервера сможет видеть и менять ключ агента."
	 */
	public static function Sharing_Server(...$argv): string { return ''; }

	/**
	 * Sharing_Saved
	 *
	 * @return string "Permissions saved."
	 * @return string "Права сохранены."
	 */
	public static function Sharing_Saved(...$argv): string { return ''; }

	/**
	 * Sharing_Error
	 *
	 * @return string "Could not change access. Check the recipient and your permissions. Contact an administrator for special permissions."
	 * @return string "Не удалось изменить доступ. Проверьте получателя и права. Специальные разрешения меняет администратор."
	 */
	public static function Sharing_Error(...$argv): string { return ''; }

	/**
	 * Sharing_NotFound
	 *
	 * @return string "Enter an active user\'s email or the exact name of a unique group."
	 * @return string "Укажите email активного пользователя или точное уникальное название группы."
	 */
	public static function Sharing_NotFound(...$argv): string { return ''; }

	/**
	 * Framework_ServerVersion
	 * 
	 * @return string "Server Version"
	 * @return string "Версия сервера"
	 */
	public static function Framework_ServerVersion(...$argv): string { return ''; }

	/**
	 * Framework_Login_Title
	 * 
	 * @return string "Login"
	 * @return string "Авторизация"
	 */
	public static function Framework_Login_Title(...$argv): string { return ''; }

	/**
	 * Framework_Login_Subtitle
	 * 
	 * @return string "Please enter your E-mail and password!"
	 * @return string "Пожалуйста, введите ваш E-mail и пароль!"
	 */
	public static function Framework_Login_Subtitle(...$argv): string { return ''; }

	/**
	 * Framework_Login_Email
	 * 
	 * @return string "Email"
	 * @return string "Email"
	 */
	public static function Framework_Login_Email(...$argv): string { return ''; }

	/**
	 * Framework_Login_Password
	 * 
	 * @return string "Password"
	 * @return string "Пароль"
	 */
	public static function Framework_Login_Password(...$argv): string { return ''; }

	/**
	 * Framework_Login_Submit
	 * 
	 * @return string "Login"
	 * @return string "Войти"
	 */
	public static function Framework_Login_Submit(...$argv): string { return ''; }

	/**
	 * Framework_Login_ForgotPassword
	 * 
	 * @return string "Forgot password?"
	 * @return string "Забыли пароль?"
	 */
	public static function Framework_Login_ForgotPassword(...$argv): string { return ''; }

	/**
	 * Framework_Login_NoAccount
	 * 
	 * @return string "Don\'t have an account?"
	 * @return string "Еще нет аккаунта?"
	 */
	public static function Framework_Login_NoAccount(...$argv): string { return ''; }

	/**
	 * Framework_Login_SignUp
	 * 
	 * @return string "Sign Up"
	 * @return string "Регистрация"
	 */
	public static function Framework_Login_SignUp(...$argv): string { return ''; }

	/**
	 * Framework_Login_InvalidCredentials
	 * 
	 * @return string "Invalid email or password"
	 * @return string "Неверный email или пароль"
	 */
	public static function Framework_Login_InvalidCredentials(...$argv): string { return ''; }

	/**
	 * Framework_Login_SessionExpired
	 * 
	 * @return string "Your session has expired. Please log in again."
	 * @return string "Ваша сессия истекла. Пожалуйста, войдите снова."
	 */
	public static function Framework_Login_SessionExpired(...$argv): string { return ''; }

	/**
	 * Framework_Login_SignIn
	 * 
	 * @return string "Sign In"
	 * @return string "Войти"
	 */
	public static function Framework_Login_SignIn(...$argv): string { return ''; }

	/**
	 * Framework_Login_LoginWith
	 * 
	 * @return string "Sign In with %s"
	 * @return string "Войти через %s"
	 */
	public static function Framework_Login_LoginWith(...$argv): string { return ''; }

	/**
	 * Framework_Login_OpenID
	 * 
	 * @return string "OpenID Connect"
	 * @return string "OpenID Connect"
	 */
	public static function Framework_Login_OpenID(...$argv): string { return ''; }

	/**
	 * Framework_Login_OAuth
	 * 
	 * @return string "OAuth"
	 * @return string "OAuth"
	 */
	public static function Framework_Login_OAuth(...$argv): string { return ''; }

	/**
	 * Framework_Login_TooManyLoginAttempts
	 * 
	 * @return string "Too many login attempts. Please try again later."
	 * @return string "Слишком много попыток входа. Пожалуйста, попробуйте позже."
	 */
	public static function Framework_Login_TooManyLoginAttempts(...$argv): string { return ''; }

	/**
	 * Framework_Login_EmailAndPasswordRequired
	 * 
	 * @return string "Email and Password are required."
	 * @return string "Email и Пароль обязательны для заполнения."
	 */
	public static function Framework_Login_EmailAndPasswordRequired(...$argv): string { return ''; }

	/**
	 * Framework_Login_SignInWithLoginAndPasswordDenied
	 * 
	 * @return string "Sign in with login and password denied"
	 * @return string "Вход с логином и паролем запрещен"
	 */
	public static function Framework_Login_SignInWithLoginAndPasswordDenied(...$argv): string { return ''; }

	/**
	 * Framework_Login_AuthenticateError
	 * 
	 * @return string "Error: Please try again later!"
	 * @return string "Ошибка: Пожалуйста попробуйте позже!"
	 */
	public static function Framework_Login_AuthenticateError(...$argv): string { return ''; }

	/**
	 * Framework_Login_InvalidTOTP
	 * 
	 * @return string "Invalid authentication code!"
	 * @return string "Неверный код аутентификации"
	 */
	public static function Framework_Login_InvalidTOTP(...$argv): string { return ''; }

	/**
	 * Framework_Login_EmailNotVerified
	 * 
	 * @return string "Email not confirmed. Please check your email to confirm your registration or resend the link."
	 * @return string "Email не подтвержден. Проверьте почту для подтверждения регистрации или отправьте ссылку повторно."
	 */
	public static function Framework_Login_EmailNotVerified(...$argv): string { return ''; }

	/**
	 * Framework_Login_ResendEmailVerificationButton
	 * 
	 * @return string "Resend confirmation link"
	 * @return string "Отправить повторную ссылку"
	 */
	public static function Framework_Login_ResendEmailVerificationButton(...$argv): string { return ''; }

	/**
	 * Framework_Login_ResendEmailSuccess
	 * 
	 * @return string "Please check your email for confirmation"
	 * @return string "Проверьте почту для подтверждения регистрации"
	 */
	public static function Framework_Login_ResendEmailSuccess(...$argv): string { return ''; }

	/**
	 * Framework_Login_EmailVerified
	 * 
	 * @return string "Your email has been confirmed"
	 * @return string "Ваш Email подтвержден"
	 */
	public static function Framework_Login_EmailVerified(...$argv): string { return ''; }

	/**
	 * Framework_Login_TwoFactor_Title
	 * 
	 * @return string "Two Factor Authentication"
	 * @return string "Двухфакторная аутентификация"
	 */
	public static function Framework_Login_TwoFactor_Title(...$argv): string { return ''; }

	/**
	 * Framework_Login_TwoFactor_Description
	 * 
	 * @return string "To be able to login you need enter the verification code below."
	 * @return string "Чтобы войти в систему, вам необходимо ввести код подтверждения ниже."
	 */
	public static function Framework_Login_TwoFactor_Description(...$argv): string { return ''; }

	/**
	 * Framework_Login_TwoFactor_EnterCode
	 * 
	 * @return string "Enter verification code"
	 * @return string "Введите проверочный код"
	 */
	public static function Framework_Login_TwoFactor_EnterCode(...$argv): string { return ''; }

	/**
	 * Framework_SignUp_Success
	 * 
	 * @return string "Registration successful. Please check your email for confirmation."
	 * @return string "Регистрация прошла успешно. Проверьте почту для подтверждения регистрации."
	 */
	public static function Framework_SignUp_Success(...$argv): string { return ''; }

	/**
	 * Framework_SignUp_Error
	 * 
	 * @return string "Registration error"
	 * @return string "Ошибка регистрации"
	 */
	public static function Framework_SignUp_Error(...$argv): string { return ''; }

	/**
	 * Framework_SignUp_EmailSubject
	 * 
	 * @return string "Confirmation of registration"
	 * @return string "Подтверждение регистрации"
	 */
	public static function Framework_SignUp_EmailSubject(...$argv): string { return ''; }

	/**
	 * Framework_SignUp_EmailBody
	 * 
	 * @return string "To confirm your registration, please follow the link below: %s"
	 * @return string "Чтобы подтвердить регистрацию, перейдите по следующей ссылке: %s"
	 */
	public static function Framework_SignUp_EmailBody(...$argv): string { return ''; }

	/**
	 * Framework_SignUp_InvalidOrExpiredToken
	 * 
	 * @return string "This link for confirmation of registration is invalid or has expired."
	 * @return string "Эта ссылка для подтверждения регистрации недействительна или устарела."
	 */
	public static function Framework_SignUp_InvalidOrExpiredToken(...$argv): string { return ''; }

	/**
	 * Framework_Forgot_Title
	 * 
	 * @return string "Forgot Password"
	 * @return string "Восстановление пароля"
	 */
	public static function Framework_Forgot_Title(...$argv): string { return ''; }

	/**
	 * Framework_Forgot_Subtitle
	 * 
	 * @return string "Please enter your E-mail"
	 * @return string "Пожалуйста, введите ваш Email"
	 */
	public static function Framework_Forgot_Subtitle(...$argv): string { return ''; }

	/**
	 * Framework_Forgot_RequestButton
	 * 
	 * @return string "Send Reset Link"
	 * @return string "Отправить ссылку для сброса"
	 */
	public static function Framework_Forgot_RequestButton(...$argv): string { return ''; }

	/**
	 * Framework_Forgot_InstructionsSent
	 * 
	 * @return string "If an account with that email exists, we have sent instructions to reset your password."
	 * @return string "Если учётная запись с таким адресом электронной почты существует, мы отправили вам инструкции по сбросу пароля."
	 */
	public static function Framework_Forgot_InstructionsSent(...$argv): string { return ''; }

	/**
	 * Framework_Forgot_ResetTitle
	 * 
	 * @return string "Reset Password"
	 * @return string "Сброс пароля"
	 */
	public static function Framework_Forgot_ResetTitle(...$argv): string { return ''; }

	/**
	 * Framework_Forgot_ResetSubtitle
	 * 
	 * @return string "Please enter your new password."
	 * @return string "Пожалуйста, введите новый пароль."
	 */
	public static function Framework_Forgot_ResetSubtitle(...$argv): string { return ''; }

	/**
	 * Framework_Forgot_ResetButton
	 * 
	 * @return string "Change Password"
	 * @return string "Сменить пароль"
	 */
	public static function Framework_Forgot_ResetButton(...$argv): string { return ''; }

	/**
	 * Framework_Forgot_InvalidOrExpiredToken
	 * 
	 * @return string "This password reset link is invalid or has expired."
	 * @return string "Эта ссылка для сброса пароля недействительна или устарела."
	 */
	public static function Framework_Forgot_InvalidOrExpiredToken(...$argv): string { return ''; }

	/**
	 * Framework_Forgot_BackToLogin
	 * 
	 * @return string "Back to Login"
	 * @return string "Вернуться к входу"
	 */
	public static function Framework_Forgot_BackToLogin(...$argv): string { return ''; }

	/**
	 * Framework_Forgot_EmailSubject
	 * 
	 * @return string "Password Reset Request"
	 * @return string "Запрос на сброс пароля"
	 */
	public static function Framework_Forgot_EmailSubject(...$argv): string { return ''; }

	/**
	 * Framework_Forgot_EmailBody
	 * 
	 * @return string "To reset your password, please click the following link: %s"
	 * @return string "Чтобы сбросить пароль, перейдите по следующей ссылке: %s"
	 */
	public static function Framework_Forgot_EmailBody(...$argv): string { return ''; }

	/**
	 * Framework_SignOut
	 * 
	 * @return string "Sign out"
	 * @return string "Выйти"
	 */
	public static function Framework_SignOut(...$argv): string { return ''; }

	/**
	 * Framework_Profile_Settings
	 * 
	 * @return string "Settings"
	 * @return string "Настройки"
	 */
	public static function Framework_Profile_Settings(...$argv): string { return ''; }

	/**
	 * Framework_Version
	 * 
	 * @return string "Version"
	 * @return string "Версия"
	 */
	public static function Framework_Version(...$argv): string { return ''; }

	/**
	 * Framework_Settings_Title
	 * 
	 * @return string "Settings"
	 * @return string "Настройки"
	 */
	public static function Framework_Settings_Title(...$argv): string { return ''; }

	/**
	 * Framework_Settings_Subtitle
	 * 
	 * @return string "Manage your account settings"
	 * @return string "Управление настройками вашего аккаунта"
	 */
	public static function Framework_Settings_Subtitle(...$argv): string { return ''; }

	/**
	 * Framework_Settings_ChangePassword
	 * 
	 * @return string "Change Password"
	 * @return string "Сменить пароль"
	 */
	public static function Framework_Settings_ChangePassword(...$argv): string { return ''; }

	/**
	 * Framework_Settings_OldPassword
	 * 
	 * @return string "Old Password"
	 * @return string "Старый пароль"
	 */
	public static function Framework_Settings_OldPassword(...$argv): string { return ''; }

	/**
	 * Framework_Settings_NewPassword
	 * 
	 * @return string "New Password"
	 * @return string "Новый пароль"
	 */
	public static function Framework_Settings_NewPassword(...$argv): string { return ''; }

	/**
	 * Framework_Settings_ConfirmNewPassword
	 * 
	 * @return string "Confirm New Password"
	 * @return string "Подтвердите новый пароль"
	 */
	public static function Framework_Settings_ConfirmNewPassword(...$argv): string { return ''; }

	/**
	 * Framework_Settings_Params
	 * 
	 * @return string "Params"
	 * @return string "Параметры"
	 */
	public static function Framework_Settings_Params(...$argv): string { return ''; }

	/**
	 * Framework_Settings_Active
	 * 
	 * @return string "Active"
	 * @return string "Активный"
	 */
	public static function Framework_Settings_Active(...$argv): string { return ''; }

	/**
	 * Framework_Settings_InActive
	 * 
	 * @return string "InActive"
	 * @return string "Неактивный"
	 */
	public static function Framework_Settings_InActive(...$argv): string { return ''; }

	/**
	 * Framework_Settings_Change
	 * 
	 * @return string "Change"
	 * @return string "Сменить"
	 */
	public static function Framework_Settings_Change(...$argv): string { return ''; }

	/**
	 * Framework_Settings_PasswordChangedSuccessfully
	 * 
	 * @return string "Password changed successfully"
	 * @return string "Пароль успешно изменен"
	 */
	public static function Framework_Settings_PasswordChangedSuccessfully(...$argv): string { return ''; }

	/**
	 * Framework_Settings_OldPasswordIsIncorrect
	 * 
	 * @return string "Old password is incorrect"
	 * @return string "Старый пароль неверен"
	 */
	public static function Framework_Settings_OldPasswordIsIncorrect(...$argv): string { return ''; }

	/**
	 * Framework_Settings_NewPasswordsDoNotMatch
	 * 
	 * @return string "New passwords do not match"
	 * @return string "Новые пароли не совпадают"
	 */
	public static function Framework_Settings_NewPasswordsDoNotMatch(...$argv): string { return ''; }

	/**
	 * Framework_Settings_AllFieldsAreRequired
	 * 
	 * @return string "All fields are required"
	 * @return string "Все поля обязательны для заполнения"
	 */
	public static function Framework_Settings_AllFieldsAreRequired(...$argv): string { return ''; }

	/**
	 * Framework_Settings_UserNotFound
	 * 
	 * @return string "User not found"
	 * @return string "Пользователь не найден"
	 */
	public static function Framework_Settings_UserNotFound(...$argv): string { return ''; }

	/**
	 * Framework_Settings_EmailAlreadyInUse
	 * 
	 * @return string "Email is already in use"
	 * @return string "Email уже используется"
	 */
	public static function Framework_Settings_EmailAlreadyInUse(...$argv): string { return ''; }

	/**
	 * Framework_Settings_ProfileUpdatedSuccessfully
	 * 
	 * @return string "Profile updated successfully"
	 * @return string "Профиль успешно обновлен"
	 */
	public static function Framework_Settings_ProfileUpdatedSuccessfully(...$argv): string { return ''; }

	/**
	 * Framework_Settings_InvalidEmailFormat
	 * 
	 * @return string "Invalid email format"
	 * @return string "Неверный формат email"
	 */
	public static function Framework_Settings_InvalidEmailFormat(...$argv): string { return ''; }

	/**
	 * Framework_Settings_NameLengthError
	 * 
	 * @return string "Name length must be between 2 and 64 characters"
	 * @return string "Имя должно быть от 2 до 64 символов"
	 */
	public static function Framework_Settings_NameLengthError(...$argv): string { return ''; }

	/**
	 * Framework_Settings_SurnameLengthError
	 * 
	 * @return string "Surname length must be between 2 and 64 characters"
	 * @return string "Фамилия должна быть от 2 до 64 символов"
	 */
	public static function Framework_Settings_SurnameLengthError(...$argv): string { return ''; }

	/**
	 * Framework_Settings_EmailLengthError
	 * 
	 * @return string "Email length must be between 6 and 128 characters"
	 * @return string "Email должен быть от 6 до 128 символов"
	 */
	public static function Framework_Settings_EmailLengthError(...$argv): string { return ''; }

	/**
	 * Framework_Settings_RegisterTime
	 * 
	 * @return string "Register Time"
	 * @return string "Дата регистрации"
	 */
	public static function Framework_Settings_RegisterTime(...$argv): string { return ''; }

	/**
	 * Framework_Settings_LoginTime
	 * 
	 * @return string "Login Time"
	 * @return string "Дата входа"
	 */
	public static function Framework_Settings_LoginTime(...$argv): string { return ''; }

	/**
	 * Framework_Settings_UpdateTime
	 * 
	 * @return string "Update Time"
	 * @return string "Дата обновления"
	 */
	public static function Framework_Settings_UpdateTime(...$argv): string { return ''; }

	/**
	 * Framework_Settings_NotingChanged
	 * 
	 * @return string "Nothing changed"
	 * @return string "Нет изменений"
	 */
	public static function Framework_Settings_NotingChanged(...$argv): string { return ''; }

	/**
	 * Framework_Settings_PasswordRequired
	 * 
	 * @return string "Password is required"
	 * @return string "Пароль обязателен для заполнения"
	 */
	public static function Framework_Settings_PasswordRequired(...$argv): string { return ''; }

	/**
	 * Framework_Settings_UserProfile_Title
	 * 
	 * @return string "User Profile"
	 * @return string "Профиль пользователя"
	 */
	public static function Framework_Settings_UserProfile_Title(...$argv): string { return ''; }

	/**
	 * Framework_Settings_UserProfile_Id
	 * 
	 * @return string "User ID"
	 * @return string "ID пользователя"
	 */
	public static function Framework_Settings_UserProfile_Id(...$argv): string { return ''; }

	/**
	 * Framework_Settings_UserProfile_Name
	 * 
	 * @return string "Name"
	 * @return string "Имя"
	 */
	public static function Framework_Settings_UserProfile_Name(...$argv): string { return ''; }

	/**
	 * Framework_Settings_UserProfile_Surname
	 * 
	 * @return string "Surname"
	 * @return string "Фамилия"
	 */
	public static function Framework_Settings_UserProfile_Surname(...$argv): string { return ''; }

	/**
	 * Framework_Settings_UserProfile_Email
	 * 
	 * @return string "Email"
	 * @return string "Email"
	 */
	public static function Framework_Settings_UserProfile_Email(...$argv): string { return ''; }

	/**
	 * Framework_Settings_UserProfile_TelegramId
	 * 
	 * @return string "Telegram ID"
	 * @return string "Telegram ID"
	 */
	public static function Framework_Settings_UserProfile_TelegramId(...$argv): string { return ''; }

	/**
	 * Framework_Settings_UserProfile_Timezone
	 * 
	 * @return string "Timezone"
	 * @return string "Часовой пояс"
	 */
	public static function Framework_Settings_UserProfile_Timezone(...$argv): string { return ''; }

	/**
	 * Framework_Settings_UserProfile_TimezoneHint
	 * 
	 * @return string "Detected from your browser. Dates and times on the site use this timezone."
	 * @return string "Определяется из браузера. Даты и время на сайте показываются в этом поясе."
	 */
	public static function Framework_Settings_UserProfile_TimezoneHint(...$argv): string { return ''; }

	/**
	 * Framework_Settings_UserProfile_TimezoneManual
	 * 
	 * @return string "Keep my choice (do not auto-update from browser)"
	 * @return string "Сохранить мой выбор (не обновлять автоматически из браузера)"
	 */
	public static function Framework_Settings_UserProfile_TimezoneManual(...$argv): string { return ''; }

	/**
	 * Framework_Settings_UserProfile_Change
	 * 
	 * @return string "Change Profile"
	 * @return string "Изменить профиль"
	 */
	public static function Framework_Settings_UserProfile_Change(...$argv): string { return ''; }

	/**
	 * Framework_Settings_UserProfile_Create
	 * 
	 * @return string "Create User"
	 * @return string "Создать пользователя"
	 */
	public static function Framework_Settings_UserProfile_Create(...$argv): string { return ''; }

	/**
	 * Framework_Settings_TwoFactor_Title
	 * 
	 * @return string "Two Factor Authentication"
	 * @return string "Двухфакторная аутентификация"
	 */
	public static function Framework_Settings_TwoFactor_Title(...$argv): string { return ''; }

	/**
	 * Framework_Settings_TwoFactor_Header
	 * 
	 * @return string "Set up two-factor authentication"
	 * @return string "Настройте двухфакторную аутентификацию"
	 */
	public static function Framework_Settings_TwoFactor_Header(...$argv): string { return ''; }

	/**
	 * Framework_Settings_TwoFactor_Description
	 * 
	 * @return string "To set up two-factor authentication, you need to scan this QR code using the Google authentication app and enter the verification code below."
	 * @return string "Чтобы установить двухфакторную аутентификацию, вам необходимо отсканировать этот QR-код с помощью приложения аутентификации Google и ввести код подтверждения ниже."
	 */
	public static function Framework_Settings_TwoFactor_Description(...$argv): string { return ''; }

	/**
	 * Framework_Settings_TwoFactor_Enable
	 * 
	 * @return string "Enable"
	 * @return string "Включить"
	 */
	public static function Framework_Settings_TwoFactor_Enable(...$argv): string { return ''; }

	/**
	 * Framework_Settings_TwoFactor_Disable
	 * 
	 * @return string "Disable"
	 * @return string "Выключить"
	 */
	public static function Framework_Settings_TwoFactor_Disable(...$argv): string { return ''; }

	/**
	 * Framework_Settings_TwoFactor_Code
	 * 
	 * @return string "Code"
	 * @return string ""
	 */
	public static function Framework_Settings_TwoFactor_Code(...$argv): string { return ''; }

	/**
	 * Framework_Settings_TwoFactor_EnterCode
	 * 
	 * @return string "Enter verification code"
	 * @return string "Введите проверочный код"
	 */
	public static function Framework_Settings_TwoFactor_EnterCode(...$argv): string { return ''; }

	/**
	 * Framework_Settings_TwoFactor_ErrorSetup
	 * 
	 * @return string "Failed to set up two-factor authentication"
	 * @return string "Не удалось настроить двухфакторную аутентификацию"
	 */
	public static function Framework_Settings_TwoFactor_ErrorSetup(...$argv): string { return ''; }

	/**
	 * Framework_Telegram_SuccessfullySentMessage
	 * 
	 * @return string "Successfully sent message"
	 * @return string "Сообщение успешно отправлено"
	 */
	public static function Framework_Telegram_SuccessfullySentMessage(...$argv): string { return ''; }

	/**
	 * Framework_Telegram_ErrorSendingMessage
	 * 
	 * @return string "Error sending message"
	 * @return string "Ошибка отправки сообщения"
	 */
	public static function Framework_Telegram_ErrorSendingMessage(...$argv): string { return ''; }

	/**
	 * Framework_Telegram_TelegramIdIsRequired
	 * 
	 * @return string "Telegram ID is required"
	 * @return string "Telegram ID необходим для отправки сообщений"
	 */
	public static function Framework_Telegram_TelegramIdIsRequired(...$argv): string { return ''; }

	/**
	 * Framework_Telegram_TelegramBotTokenIsRequired
	 * 
	 * @return string "Telegram Bot Token is required"
	 * @return string "Telegram Bot Token необходим для отправки сообщений"
	 */
	public static function Framework_Telegram_TelegramBotTokenIsRequired(...$argv): string { return ''; }

	/**
	 * Framework_Notifications_Title
	 * 
	 * @return string "Notifications"
	 * @return string "Уведомления"
	 */
	public static function Framework_Notifications_Title(...$argv): string { return ''; }

	/**
	 * Framework_Notifications_ClearList
	 * 
	 * @return string "Clear list"
	 * @return string "Очистить список"
	 */
	public static function Framework_Notifications_ClearList(...$argv): string { return ''; }

	/**
	 * Framework_Common_Cancel
	 * 
	 * @return string "Cancel"
	 * @return string "Отмена"
	 */
	public static function Framework_Common_Cancel(...$argv): string { return ''; }

	/**
	 * Framework_Common_Delete
	 * 
	 * @return string "Delete"
	 * @return string "Удалить"
	 */
	public static function Framework_Common_Delete(...$argv): string { return ''; }

	/**
	 * Framework_Common_Create
	 * 
	 * @return string "Create"
	 * @return string "Создать"
	 */
	public static function Framework_Common_Create(...$argv): string { return ''; }

	/**
	 * Framework_Common_Edit
	 * 
	 * @return string "Edit"
	 * @return string "Редактировать"
	 */
	public static function Framework_Common_Edit(...$argv): string { return ''; }

	/**
	 * Framework_Common_Save
	 * 
	 * @return string "Save"
	 * @return string "Сохранить"
	 */
	public static function Framework_Common_Save(...$argv): string { return ''; }

	/**
	 * Framework_Common_Search
	 * 
	 * @return string "Search"
	 * @return string "Поиск"
	 */
	public static function Framework_Common_Search(...$argv): string { return ''; }

	/**
	 * Framework_Common_Reset
	 * 
	 * @return string "Reset"
	 * @return string "Сбросить"
	 */
	public static function Framework_Common_Reset(...$argv): string { return ''; }

	/**
	 * Framework_Common_Filter
	 * 
	 * @return string "Filter"
	 * @return string "Фильтр"
	 */
	public static function Framework_Common_Filter(...$argv): string { return ''; }

	/**
	 * Framework_Common_Sort
	 * 
	 * @return string "Sort"
	 * @return string "Сортировать"
	 */
	public static function Framework_Common_Sort(...$argv): string { return ''; }

	/**
	 * Framework_Common_Close
	 * 
	 * @return string "Close"
	 * @return string "Закрыть"
	 */
	public static function Framework_Common_Close(...$argv): string { return ''; }

	/**
	 * Framework_Common_Add
	 * 
	 * @return string "Add"
	 * @return string "Добавить"
	 */
	public static function Framework_Common_Add(...$argv): string { return ''; }

	/**
	 * Framework_Common_Remove
	 * 
	 * @return string "Remove"
	 * @return string "Удалить"
	 */
	public static function Framework_Common_Remove(...$argv): string { return ''; }

	/**
	 * Framework_Common_FormLooksGood
	 * 
	 * @return string "Looks good!"
	 * @return string "Отлично!"
	 */
	public static function Framework_Common_FormLooksGood(...$argv): string { return ''; }

	/**
	 * Framework_Common_FormRequired
	 * 
	 * @return string "Please fill out this field."
	 * @return string "Пожалуйста, заполните это поле"
	 */
	public static function Framework_Common_FormRequired(...$argv): string { return ''; }

	/**
	 * Framework_Common_FormPasswordEquals
	 * 
	 * @return string "Passwords must match"
	 * @return string "Пароли должны совпадать"
	 */
	public static function Framework_Common_FormPasswordEquals(...$argv): string { return ''; }

	/**
	 * Framework_Common_CreateTime
	 * 
	 * @return string "Create Time"
	 * @return string "Дата создания"
	 */
	public static function Framework_Common_CreateTime(...$argv): string { return ''; }

	/**
	 * Framework_Common_UpdateTime
	 * 
	 * @return string "Update Time"
	 * @return string "Дата обновления"
	 */
	public static function Framework_Common_UpdateTime(...$argv): string { return ''; }

	/**
	 * Framework_Common_RegisterTime
	 * 
	 * @return string "Register Time"
	 * @return string "Дата регистрации"
	 */
	public static function Framework_Common_RegisterTime(...$argv): string { return ''; }

	/**
	 * Framework_Common_LoginTime
	 * 
	 * @return string "Login Time"
	 * @return string "Дата входа"
	 */
	public static function Framework_Common_LoginTime(...$argv): string { return ''; }

	/**
	 * Framework_Menu_Customers
	 * 
	 * @return string "Customers"
	 * @return string "Клиенты"
	 */
	public static function Framework_Menu_Customers(...$argv): string { return ''; }

	/**
	 * Framework_Menu_Products
	 * 
	 * @return string "Products"
	 * @return string "Продукты"
	 */
	public static function Framework_Menu_Products(...$argv): string { return ''; }

	/**
	 * Framework_Menu_Admin
	 * 
	 * @return string "Admin"
	 * @return string "Admin"
	 */
	public static function Framework_Menu_Admin(...$argv): string { return ''; }

	/**
	 * Framework_Menu_Users
	 * 
	 * @return string "Users"
	 * @return string "Пользователи"
	 */
	public static function Framework_Menu_Users(...$argv): string { return ''; }

	/**
	 * Framework_Menu_Groups
	 * 
	 * @return string "Groups"
	 * @return string "Группы"
	 */
	public static function Framework_Menu_Groups(...$argv): string { return ''; }

	/**
	 * Framework_Menu_Logs
	 * 
	 * @return string "Logs"
	 * @return string "Логи"
	 */
	public static function Framework_Menu_Logs(...$argv): string { return ''; }

	/**
	 * Framework_Menu_User
	 * 
	 * @return string "User"
	 * @return string "Пользователь"
	 */
	public static function Framework_Menu_User(...$argv): string { return ''; }

	/**
	 * Framework_Menu_Group
	 * 
	 * @return string "Group"
	 * @return string "Группа"
	 */
	public static function Framework_Menu_Group(...$argv): string { return ''; }

	/**
	 * Framework_Menu_Subject
	 * 
	 * @return string "Subject"
	 * @return string "Субъект"
	 */
	public static function Framework_Menu_Subject(...$argv): string { return ''; }

	/**
	 * Framework_Menu_GroupPermissions
	 * 
	 * @return string "Permissions for group &laquo;%s&raquo; id=%d"
	 * @return string "Права доступа для группы &laquo;%s&raquo; id=%d"
	 */
	public static function Framework_Menu_GroupPermissions(...$argv): string { return ''; }

	/**
	 * Framework_Menu_UserPermissions
	 * 
	 * @return string "Permissions for user &laquo;%s %s&raquo; id=%d"
	 * @return string "Права доступа для пользователя &laquo;%s %s&raquo; id=%d"
	 */
	public static function Framework_Menu_UserPermissions(...$argv): string { return ''; }

	/**
	 * Framework_Menu_UserGroups
	 * 
	 * @return string "Groups for user &laquo;%s %s&raquo; id=%d"
	 * @return string "Группы для пользователя &laquo;%s %s&raquo; id=%d"
	 */
	public static function Framework_Menu_UserGroups(...$argv): string { return ''; }

	/**
	 * Framework_Menu_CreateUser
	 * 
	 * @return string "Create User"
	 * @return string "Создание пользователя"
	 */
	public static function Framework_Menu_CreateUser(...$argv): string { return ''; }

	/**
	 * Framework_Menu_EditUser
	 * 
	 * @return string "Edit User &laquo;%s&raquo; id=%d"
	 * @return string "Редактирование пользователя &laquo;%s&raquo; id=%d"
	 */
	public static function Framework_Menu_EditUser(...$argv): string { return ''; }

	/**
	 * Framework_Permissions_Admin
	 * 
	 * @return string "Admin"
	 * @return string "Admin"
	 */
	public static function Framework_Permissions_Admin(...$argv): string { return ''; }

	/**
	 * Framework_Permissions_ManageUsers
	 * 
	 * @return string "Manage Users"
	 * @return string "Управление пользователями"
	 */
	public static function Framework_Permissions_ManageUsers(...$argv): string { return ''; }

	/**
	 * Framework_Permissions_ManageUser
	 * 
	 * @return string "Manage User"
	 * @return string "Управление пользователем"
	 */
	public static function Framework_Permissions_ManageUser(...$argv): string { return ''; }

	/**
	 * Framework_Permissions_CreateUser
	 * 
	 * @return string "Create User"
	 * @return string "Создание пользователя"
	 */
	public static function Framework_Permissions_CreateUser(...$argv): string { return ''; }

	/**
	 * Framework_Permissions_ManageUserPermissions
	 * 
	 * @return string "Manage User Permissions"
	 * @return string "Управление правами пользователя"
	 */
	public static function Framework_Permissions_ManageUserPermissions(...$argv): string { return ''; }

	/**
	 * Framework_Permissions_ManageUserGroups
	 * 
	 * @return string "Manage User Groups"
	 * @return string "Управление группами пользователя"
	 */
	public static function Framework_Permissions_ManageUserGroups(...$argv): string { return ''; }

	/**
	 * Framework_Permissions_ManageGroups
	 * 
	 * @return string "Manage Groups"
	 * @return string "Управление группами"
	 */
	public static function Framework_Permissions_ManageGroups(...$argv): string { return ''; }

	/**
	 * Framework_Permissions_ManageGroup
	 * 
	 * @return string "Manage Group"
	 * @return string "Управление группой"
	 */
	public static function Framework_Permissions_ManageGroup(...$argv): string { return ''; }

	/**
	 * Framework_Permissions_CreateGroup
	 * 
	 * @return string "Create Group"
	 * @return string "Создание группы"
	 */
	public static function Framework_Permissions_CreateGroup(...$argv): string { return ''; }

	/**
	 * Framework_Permissions_ManageGroupPermissions
	 * 
	 * @return string "Manage Group Permissions"
	 * @return string "Управление правами группы"
	 */
	public static function Framework_Permissions_ManageGroupPermissions(...$argv): string { return ''; }

	/**
	 * Framework_Permissions_ImpersonateUser
	 * 
	 * @return string "Impersonate Users"
	 * @return string "Вход под пользователем"
	 */
	public static function Framework_Permissions_ImpersonateUser(...$argv): string { return ''; }

	/**
	 * Framework_Permissions_LogsReport
	 * 
	 * @return string "Logs report"
	 * @return string "Просмотр логов"
	 */
	public static function Framework_Permissions_LogsReport(...$argv): string { return ''; }

	/**
	 * Framework_Permissions_Group
	 * 
	 * @return string "Group"
	 * @return string "Группа"
	 */
	public static function Framework_Permissions_Group(...$argv): string { return ''; }

	/**
	 * Framework_Permissions_SubjectTypes_Group
	 * 
	 * @return string "Group"
	 * @return string "Группа"
	 */
	public static function Framework_Permissions_SubjectTypes_Group(...$argv): string { return ''; }

	/**
	 * Framework_Permissions_SubjectTypes_User
	 * 
	 * @return string "User"
	 * @return string "Пользователь"
	 */
	public static function Framework_Permissions_SubjectTypes_User(...$argv): string { return ''; }

	/**
	 * Framework_Permission_Table_Title
	 * 
	 * @return string "Permission"
	 * @return string "Права доступа"
	 */
	public static function Framework_Permission_Table_Title(...$argv): string { return ''; }

	/**
	 * Framework_Permission_Table_Read
	 * 
	 * @return string "Read"
	 * @return string "Чтение"
	 */
	public static function Framework_Permission_Table_Read(...$argv): string { return ''; }

	/**
	 * Framework_Permission_Table_Write
	 * 
	 * @return string "Write"
	 * @return string "Запись"
	 */
	public static function Framework_Permission_Table_Write(...$argv): string { return ''; }

	/**
	 * Framework_Permission_Table_Delete
	 * 
	 * @return string "Delete"
	 * @return string "Удаление"
	 */
	public static function Framework_Permission_Table_Delete(...$argv): string { return ''; }

	/**
	 * Framework_Permission_Table_AccessRead
	 * 
	 * @return string "Read access"
	 * @return string "Чтение прав"
	 */
	public static function Framework_Permission_Table_AccessRead(...$argv): string { return ''; }

	/**
	 * Framework_Permission_Table_AccessWrite
	 * 
	 * @return string "Write access"
	 * @return string "Запись прав"
	 */
	public static function Framework_Permission_Table_AccessWrite(...$argv): string { return ''; }

	/**
	 * Framework_Permission_Table_AccessChange
	 * 
	 * @return string "Change access"
	 * @return string "Изменение прав"
	 */
	public static function Framework_Permission_Table_AccessChange(...$argv): string { return ''; }

	/**
	 * Framework_Permission_access_0
	 * 
	 * @return string "Default No or from groups"
	 * @return string ""
	 */
	public static function Framework_Permission_access_0(...$argv): string { return ''; }

	/**
	 * Framework_Permission_access_1
	 * 
	 * @return string "Yes"
	 * @return string ""
	 */
	public static function Framework_Permission_access_1(...$argv): string { return ''; }

	/**
	 * Framework_Permission_access_2
	 * 
	 * @return string "No"
	 * @return string ""
	 */
	public static function Framework_Permission_access_2(...$argv): string { return ''; }

	/**
	 * Framework_Permission_access_3
	 * 
	 * @return string "По умолчанию НЕТ или от группы"
	 * @return string ""
	 */
	public static function Framework_Permission_access_3(...$argv): string { return ''; }

	/**
	 * Framework_Permission_access_4
	 * 
	 * @return string "ДА"
	 * @return string ""
	 */
	public static function Framework_Permission_access_4(...$argv): string { return ''; }

	/**
	 * Framework_Permission_access_5
	 * 
	 * @return string "НЕТ"
	 * @return string ""
	 */
	public static function Framework_Permission_access_5(...$argv): string { return ''; }

	/**
	 * Framework_Permission_FromGroups
	 * 
	 * @return string "From Groups"
	 * @return string "Из групп"
	 */
	public static function Framework_Permission_FromGroups(...$argv): string { return ''; }

	/**
	 * Framework_Permission_ModalTitle
	 * 
	 * @return string "Permission"
	 * @return string "Права доступа"
	 */
	public static function Framework_Permission_ModalTitle(...$argv): string { return ''; }

	/**
	 * Framework_Permission_ModalType
	 * 
	 * @return string "Type"
	 * @return string "Тип"
	 */
	public static function Framework_Permission_ModalType(...$argv): string { return ''; }

	/**
	 * Framework_Groups_Title
	 * 
	 * @return string "Groups"
	 * @return string "Группы"
	 */
	public static function Framework_Groups_Title(...$argv): string { return ''; }

	/**
	 * Framework_Groups_ModalTitle
	 * 
	 * @return string "Group"
	 * @return string "Группа"
	 */
	public static function Framework_Groups_ModalTitle(...$argv): string { return ''; }

	/**
	 * Framework_Groups_Subtitle
	 * 
	 * @return string "Manage Groups"
	 * @return string "Управление группами"
	 */
	public static function Framework_Groups_Subtitle(...$argv): string { return ''; }

	/**
	 * Framework_Groups_Table_Title
	 * 
	 * @return string "Title"
	 * @return string "Название"
	 */
	public static function Framework_Groups_Table_Title(...$argv): string { return ''; }

	/**
	 * Framework_Groups_Table_UsersCount
	 * 
	 * @return string "Users Count"
	 * @return string "Кол-во пользователей"
	 */
	public static function Framework_Groups_Table_UsersCount(...$argv): string { return ''; }

	/**
	 * Framework_Groups_Table_Permissions
	 * 
	 * @return string "Permissions"
	 * @return string "Доступы"
	 */
	public static function Framework_Groups_Table_Permissions(...$argv): string { return ''; }

	/**
	 * Framework_Groups_Table_Delete
	 * 
	 * @return string "Delete"
	 * @return string "Удалить"
	 */
	public static function Framework_Groups_Table_Delete(...$argv): string { return ''; }

	/**
	 * Framework_Groups_Table_Actions
	 * 
	 * @return string "Actions"
	 * @return string "Действия"
	 */
	public static function Framework_Groups_Table_Actions(...$argv): string { return ''; }

	/**
	 * Framework_Groups_Delete_Title
	 * 
	 * @return string "Removing the group"
	 * @return string "Удаление группы"
	 */
	public static function Framework_Groups_Delete_Title(...$argv): string { return ''; }

	/**
	 * Framework_Groups_Delete_Confirmation
	 * 
	 * @return string "Are you sure you want to delete the group {group}?"
	 * @return string "Вы уверены, что хотите удалить группу {group}?"
	 */
	public static function Framework_Groups_Delete_Confirmation(...$argv): string { return ''; }

	/**
	 * Framework_Groups_Delete_GroupNotFound
	 * 
	 * @return string "Group not found"
	 * @return string "Группа не найдена"
	 */
	public static function Framework_Groups_Delete_GroupNotFound(...$argv): string { return ''; }

	/**
	 * Framework_Groups_Delete_PermissionDenied
	 * 
	 * @return string "You don\'t have permission to delete this group"
	 * @return string "У вас нет прав на удаление этой группы"
	 */
	public static function Framework_Groups_Delete_PermissionDenied(...$argv): string { return ''; }

	/**
	 * Framework_Groups_Delete_DefaultGroupDenied
	 * 
	 * @return string "You can\'t delete the &laquo;Default&raquo; group"
	 * @return string "Вы не можете удалить группу &laquo;Default&raquo;"
	 */
	public static function Framework_Groups_Delete_DefaultGroupDenied(...$argv): string { return ''; }

	/**
	 * Framework_Groups_Delete_AdminGroupDenied
	 * 
	 * @return string "You can\'t delete the &laquo;Admin&raquo; group"
	 * @return string "Вы не можете удалить группу &laquo;Admin&raquo;"
	 */
	public static function Framework_Groups_Delete_AdminGroupDenied(...$argv): string { return ''; }

	/**
	 * Framework_Groups_Create_Id
	 * 
	 * @return string "ID"
	 * @return string "ID"
	 */
	public static function Framework_Groups_Create_Id(...$argv): string { return ''; }

	/**
	 * Framework_Groups_Create_Title
	 * 
	 * @return string "Title"
	 * @return string "Название"
	 */
	public static function Framework_Groups_Create_Title(...$argv): string { return ''; }

	/**
	 * Framework_Users_Table_Name
	 * 
	 * @return string "Name"
	 * @return string "Имя"
	 */
	public static function Framework_Users_Table_Name(...$argv): string { return ''; }

	/**
	 * Framework_Users_Table_Surname
	 * 
	 * @return string "Surname"
	 * @return string "Фамилия"
	 */
	public static function Framework_Users_Table_Surname(...$argv): string { return ''; }

	/**
	 * Framework_Users_Table_Email
	 * 
	 * @return string "Email"
	 * @return string "Email"
	 */
	public static function Framework_Users_Table_Email(...$argv): string { return ''; }

	/**
	 * Framework_Users_Table_Groups
	 * 
	 * @return string "Groups"
	 * @return string "Группы"
	 */
	public static function Framework_Users_Table_Groups(...$argv): string { return ''; }

	/**
	 * Framework_Users_Table_Actions
	 * 
	 * @return string "Actions"
	 * @return string "Действия"
	 */
	public static function Framework_Users_Table_Actions(...$argv): string { return ''; }

	/**
	 * Framework_Users_Table_Permissions
	 * 
	 * @return string "Permissions"
	 * @return string "Доступы"
	 */
	public static function Framework_Users_Table_Permissions(...$argv): string { return ''; }

	/**
	 * Framework_Users_Table_Delete
	 * 
	 * @return string "Delete"
	 * @return string "Удалить"
	 */
	public static function Framework_Users_Table_Delete(...$argv): string { return ''; }

	/**
	 * Framework_Users_Table_Status
	 * 
	 * @return string "Status"
	 * @return string "Статус"
	 */
	public static function Framework_Users_Table_Status(...$argv): string { return ''; }

	/**
	 * Framework_Users_Table_ImpersonateUser
	 * 
	 * @return string "Impersonate User"
	 * @return string "Вход под пользователем"
	 */
	public static function Framework_Users_Table_ImpersonateUser(...$argv): string { return ''; }

	/**
	 * Framework_Users_Delete_Title
	 * 
	 * @return string "Removing user"
	 * @return string "Удаление пользователя"
	 */
	public static function Framework_Users_Delete_Title(...$argv): string { return ''; }

	/**
	 * Framework_Users_Delete_Confirmation
	 * 
	 * @return string "Are you sure you want to delete the user {user}?"
	 * @return string "Вы уверены, что хотите удалить пользователя {user}?"
	 */
	public static function Framework_Users_Delete_Confirmation(...$argv): string { return ''; }

	/**
	 * Framework_Users_Delete_LastAdminDenied
	 * 
	 * @return string "Cannot delete the last user in &laquo;Admin&raquo; group"
	 * @return string "Нельзя удалять последнего пользователя в группе &laquo;Admin&raquo;"
	 */
	public static function Framework_Users_Delete_LastAdminDenied(...$argv): string { return ''; }

	/**
	 * Framework_Users_Delete_SelfDenied
	 * 
	 * @return string "Cannot delete yourself"
	 * @return string "Нельзя удалить себя"
	 */
	public static function Framework_Users_Delete_SelfDenied(...$argv): string { return ''; }

	/**
	 * Framework_Users_Delete_UserNotFound
	 * 
	 * @return string "User not found"
	 * @return string "Пользователь не найден"
	 */
	public static function Framework_Users_Delete_UserNotFound(...$argv): string { return ''; }

	/**
	 * Framework_Users_Flags_NeedChangePassword
	 * 
	 * @return string "Password change required"
	 * @return string "Требуется изменение пароля"
	 */
	public static function Framework_Users_Flags_NeedChangePassword(...$argv): string { return ''; }

	/**
	 * Framework_Errors_PermissionDenied
	 * 
	 * @return string "You don\'t have permission"
	 * @return string "У вас нет прав"
	 */
	public static function Framework_Errors_PermissionDenied(...$argv): string { return ''; }

	/**
	 * Framework_Logs_Actions_Other
	 * 
	 * @return string "Other"
	 * @return string "Разное"
	 */
	public static function Framework_Logs_Actions_Other(...$argv): string { return ''; }

	/**
	 * Framework_Logs_Actions_Create
	 * 
	 * @return string "Create"
	 * @return string "Создание"
	 */
	public static function Framework_Logs_Actions_Create(...$argv): string { return ''; }

	/**
	 * Framework_Logs_Actions_Update
	 * 
	 * @return string "Update"
	 * @return string "Обновление"
	 */
	public static function Framework_Logs_Actions_Update(...$argv): string { return ''; }

	/**
	 * Framework_Logs_Actions_Delete
	 * 
	 * @return string "Delete"
	 * @return string "Удаление"
	 */
	public static function Framework_Logs_Actions_Delete(...$argv): string { return ''; }

	/**
	 * Framework_Logs_Actions_Login
	 * 
	 * @return string "Login"
	 * @return string "Вход"
	 */
	public static function Framework_Logs_Actions_Login(...$argv): string { return ''; }

	/**
	 * Framework_Logs_Actions_Logout
	 * 
	 * @return string "Logout"
	 * @return string "Выход"
	 */
	public static function Framework_Logs_Actions_Logout(...$argv): string { return ''; }

	/**
	 * Framework_Logs_Actions_StartImpersonate
	 * 
	 * @return string "Start impersonate user"
	 * @return string "Вход под пользователем"
	 */
	public static function Framework_Logs_Actions_StartImpersonate(...$argv): string { return ''; }

	/**
	 * Framework_Logs_Actions_StopImpersonate
	 * 
	 * @return string "Stop impersonate user"
	 * @return string "Выход из под пользователя"
	 */
	public static function Framework_Logs_Actions_StopImpersonate(...$argv): string { return ''; }

	/**
	 * Framework_Logs_Report_User
	 * 
	 * @return string "User"
	 * @return string "Пользователь"
	 */
	public static function Framework_Logs_Report_User(...$argv): string { return ''; }

	/**
	 * Framework_Logs_Report_Code
	 * 
	 * @return string "Code"
	 * @return string "Код"
	 */
	public static function Framework_Logs_Report_Code(...$argv): string { return ''; }

	/**
	 * Framework_Logs_Report_Action
	 * 
	 * @return string "Action"
	 * @return string "Действие"
	 */
	public static function Framework_Logs_Report_Action(...$argv): string { return ''; }

	/**
	 * Framework_Logs_Report_Object
	 * 
	 * @return string "Object"
	 * @return string "Объект"
	 */
	public static function Framework_Logs_Report_Object(...$argv): string { return ''; }

	/**
	 * Framework_Logs_Report_Data
	 * 
	 * @return string "Data"
	 * @return string "Данные"
	 */
	public static function Framework_Logs_Report_Data(...$argv): string { return ''; }

	/**
	 * Framework_Logs_Report_Time
	 * 
	 * @return string "Date"
	 * @return string "Время"
	 */
	public static function Framework_Logs_Report_Time(...$argv): string { return ''; }

	/**
	 * Framework_Logs_Report_Trace
	 * 
	 * @return string "Trace"
	 * @return string "Trace"
	 */
	public static function Framework_Logs_Report_Trace(...$argv): string { return ''; }

	/**
	 * Framework_Logs_Report_Group
	 * 
	 * @return string "Группа"
	 * @return string ""
	 */
	public static function Framework_Logs_Report_Group(...$argv): string { return ''; }

	/**
	 * Framework_Logs_Filter_Group
	 * 
	 * @return string "Group"
	 * @return string ""
	 */
	public static function Framework_Logs_Filter_Group(...$argv): string { return ''; }

	/**
	 * Framework_Logs_Filter_User
	 * 
	 * @return string "User"
	 * @return string "Пользователь"
	 */
	public static function Framework_Logs_Filter_User(...$argv): string { return ''; }

	/**
	 * Framework_Logs_Filter_Date
	 * 
	 * @return string "Date"
	 * @return string "Дата"
	 */
	public static function Framework_Logs_Filter_Date(...$argv): string { return ''; }

	/**
	 * Framework_Logs_Filter_Code
	 * 
	 * @return string "Code"
	 * @return string "Код"
	 */
	public static function Framework_Logs_Filter_Code(...$argv): string { return ''; }

	/**
	 * Framework_Logs_Filter_Action
	 * 
	 * @return string "Action"
	 * @return string "Действие"
	 */
	public static function Framework_Logs_Filter_Action(...$argv): string { return ''; }

	/**
	 * Framework_Logs_Filter_Object
	 * 
	 * @return string "Object"
	 * @return string "Объект"
	 */
	public static function Framework_Logs_Filter_Object(...$argv): string { return ''; }

	/**
	 * Framework_Logs_Filter_ObjectId
	 * 
	 * @return string "Object ID"
	 * @return string "ID объекта"
	 */
	public static function Framework_Logs_Filter_ObjectId(...$argv): string { return ''; }

	/**
	 * Framework_Logs_Filter_Reset
	 * 
	 * @return string "Reset"
	 * @return string "Сбросить"
	 */
	public static function Framework_Logs_Filter_Reset(...$argv): string { return ''; }

	/**
	 * Framework_Logs_Filter_Apply
	 * 
	 * @return string "Apply"
	 * @return string "Применить"
	 */
	public static function Framework_Logs_Filter_Apply(...$argv): string { return ''; }

	/**
	 * Framework_Logs_Objects_Group
	 * 
	 * @return string "Group"
	 * @return string "Группа"
	 */
	public static function Framework_Logs_Objects_Group(...$argv): string { return ''; }

	/**
	 * Framework_Logs_Objects_ObjectPermissions
	 * 
	 * @return string "Object permissions"
	 * @return string "Права доступа"
	 */
	public static function Framework_Logs_Objects_ObjectPermissions(...$argv): string { return ''; }

	/**
	 * Framework_Logs_Objects_Session
	 * 
	 * @return string "Session"
	 * @return string "Сессия"
	 */
	public static function Framework_Logs_Objects_Session(...$argv): string { return ''; }

	/**
	 * Framework_Logs_Objects_UserGroup
	 * 
	 * @return string "User group"
	 * @return string "Группа пользователя"
	 */
	public static function Framework_Logs_Objects_UserGroup(...$argv): string { return ''; }

	/**
	 * Framework_Logs_Objects_User
	 * 
	 * @return string "User"
	 * @return string "Пользователь"
	 */
	public static function Framework_Logs_Objects_User(...$argv): string { return ''; }

	/**
	 * Framework_Logs_Objects_Notification
	 * 
	 * @return string "Notification"
	 * @return string "Уведомление"
	 */
	public static function Framework_Logs_Objects_Notification(...$argv): string { return ''; }

	/**
	 * Framework_DateTimePicker_today
	 * 
	 * @return string "Go to today"
	 * @return string "Перейти сегодня"
	 */
	public static function Framework_DateTimePicker_today(...$argv): string { return ''; }

	/**
	 * Framework_DateTimePicker_clear
	 * 
	 * @return string "Clear selection"
	 * @return string "Очистить выделение"
	 */
	public static function Framework_DateTimePicker_clear(...$argv): string { return ''; }

	/**
	 * Framework_DateTimePicker_close
	 * 
	 * @return string "Close the picker"
	 * @return string "Закрыть сборщик"
	 */
	public static function Framework_DateTimePicker_close(...$argv): string { return ''; }

	/**
	 * Framework_DateTimePicker_selectMonth
	 * 
	 * @return string "Select Month"
	 * @return string "Выбрать месяц"
	 */
	public static function Framework_DateTimePicker_selectMonth(...$argv): string { return ''; }

	/**
	 * Framework_DateTimePicker_previousMonth
	 * 
	 * @return string "Previous Month"
	 * @return string "Предыдущий месяц"
	 */
	public static function Framework_DateTimePicker_previousMonth(...$argv): string { return ''; }

	/**
	 * Framework_DateTimePicker_nextMonth
	 * 
	 * @return string "Next Month"
	 * @return string "В следующем месяце"
	 */
	public static function Framework_DateTimePicker_nextMonth(...$argv): string { return ''; }

	/**
	 * Framework_DateTimePicker_selectYear
	 * 
	 * @return string "Select Year"
	 * @return string "Выбрать год"
	 */
	public static function Framework_DateTimePicker_selectYear(...$argv): string { return ''; }

	/**
	 * Framework_DateTimePicker_previousYear
	 * 
	 * @return string "Previous Year"
	 * @return string "Предыдущий год"
	 */
	public static function Framework_DateTimePicker_previousYear(...$argv): string { return ''; }

	/**
	 * Framework_DateTimePicker_nextYear
	 * 
	 * @return string "Next Year"
	 * @return string "В следующем году"
	 */
	public static function Framework_DateTimePicker_nextYear(...$argv): string { return ''; }

	/**
	 * Framework_DateTimePicker_selectDecade
	 * 
	 * @return string "Select Decade"
	 * @return string "Выбрать десятилетие"
	 */
	public static function Framework_DateTimePicker_selectDecade(...$argv): string { return ''; }

	/**
	 * Framework_DateTimePicker_previousDecade
	 * 
	 * @return string "Previous Decade"
	 * @return string "Предыдущее десятилетие"
	 */
	public static function Framework_DateTimePicker_previousDecade(...$argv): string { return ''; }

	/**
	 * Framework_DateTimePicker_nextDecade
	 * 
	 * @return string "Next Decade"
	 * @return string "Следующее десятилетие"
	 */
	public static function Framework_DateTimePicker_nextDecade(...$argv): string { return ''; }

	/**
	 * Framework_DateTimePicker_previousCentury
	 * 
	 * @return string "Previous Century"
	 * @return string "Предыдущий век"
	 */
	public static function Framework_DateTimePicker_previousCentury(...$argv): string { return ''; }

	/**
	 * Framework_DateTimePicker_nextCentury
	 * 
	 * @return string "Next Century"
	 * @return string "Следующий век"
	 */
	public static function Framework_DateTimePicker_nextCentury(...$argv): string { return ''; }

	/**
	 * Framework_DateTimePicker_pickHour
	 * 
	 * @return string "Pick Hour"
	 * @return string "Выберите час"
	 */
	public static function Framework_DateTimePicker_pickHour(...$argv): string { return ''; }

	/**
	 * Framework_DateTimePicker_incrementHour
	 * 
	 * @return string "Increment Hour"
	 * @return string "Время увеличения"
	 */
	public static function Framework_DateTimePicker_incrementHour(...$argv): string { return ''; }

	/**
	 * Framework_DateTimePicker_decrementHour
	 * 
	 * @return string "Decrement Hour"
	 * @return string "Уменьшить час"
	 */
	public static function Framework_DateTimePicker_decrementHour(...$argv): string { return ''; }

	/**
	 * Framework_DateTimePicker_pickMinute
	 * 
	 * @return string "Pick Minute"
	 * @return string "Выбрать минуту"
	 */
	public static function Framework_DateTimePicker_pickMinute(...$argv): string { return ''; }

	/**
	 * Framework_DateTimePicker_incrementMinute
	 * 
	 * @return string "Increment Minute"
	 * @return string "Минута приращения"
	 */
	public static function Framework_DateTimePicker_incrementMinute(...$argv): string { return ''; }

	/**
	 * Framework_DateTimePicker_decrementMinute
	 * 
	 * @return string "Decrement Minute"
	 * @return string "Уменьшить минуту"
	 */
	public static function Framework_DateTimePicker_decrementMinute(...$argv): string { return ''; }

	/**
	 * Framework_DateTimePicker_pickSecond
	 * 
	 * @return string "Pick Second"
	 * @return string "Выбрать второй"
	 */
	public static function Framework_DateTimePicker_pickSecond(...$argv): string { return ''; }

	/**
	 * Framework_DateTimePicker_incrementSecond
	 * 
	 * @return string "Increment Second"
	 * @return string "Увеличение секунды"
	 */
	public static function Framework_DateTimePicker_incrementSecond(...$argv): string { return ''; }

	/**
	 * Framework_DateTimePicker_decrementSecond
	 * 
	 * @return string "Decrement Second"
	 * @return string "Уменьшение секунды"
	 */
	public static function Framework_DateTimePicker_decrementSecond(...$argv): string { return ''; }

	/**
	 * Framework_DateTimePicker_toggleMeridiem
	 * 
	 * @return string "Toggle Meridiem"
	 * @return string "Переключить период"
	 */
	public static function Framework_DateTimePicker_toggleMeridiem(...$argv): string { return ''; }

	/**
	 * Framework_DateTimePicker_selectTime
	 * 
	 * @return string "Select Time"
	 * @return string "Выбрать время"
	 */
	public static function Framework_DateTimePicker_selectTime(...$argv): string { return ''; }

	/**
	 * Framework_DateTimePicker_selectDate
	 * 
	 * @return string "Select Date"
	 * @return string "Выбрать дату"
	 */
	public static function Framework_DateTimePicker_selectDate(...$argv): string { return ''; }

	/**
	 * Framework_Help
	 * 
	 * @return string "Help"
	 * @return string "Помощь"
	 */
	public static function Framework_Help(...$argv): string { return ''; }

	/**
	 * Framework_January
	 * 
	 * @return string "January"
	 * @return string "Январь"
	 */
	public static function Framework_January(...$argv): string { return ''; }

	/**
	 * Framework_February
	 * 
	 * @return string "February"
	 * @return string "Февраль"
	 */
	public static function Framework_February(...$argv): string { return ''; }

	/**
	 * Framework_March
	 * 
	 * @return string "March"
	 * @return string "Март"
	 */
	public static function Framework_March(...$argv): string { return ''; }

	/**
	 * Framework_April
	 * 
	 * @return string "April"
	 * @return string "Апрель"
	 */
	public static function Framework_April(...$argv): string { return ''; }

	/**
	 * Framework_May
	 * 
	 * @return string "May"
	 * @return string "Май"
	 */
	public static function Framework_May(...$argv): string { return ''; }

	/**
	 * Framework_June
	 * 
	 * @return string "June"
	 * @return string "Июнь"
	 */
	public static function Framework_June(...$argv): string { return ''; }

	/**
	 * Framework_July
	 * 
	 * @return string "July"
	 * @return string "Июль"
	 */
	public static function Framework_July(...$argv): string { return ''; }

	/**
	 * Framework_August
	 * 
	 * @return string "August"
	 * @return string "Август"
	 */
	public static function Framework_August(...$argv): string { return ''; }

	/**
	 * Framework_September
	 * 
	 * @return string "September"
	 * @return string "Сентябрь"
	 */
	public static function Framework_September(...$argv): string { return ''; }

	/**
	 * Framework_October
	 * 
	 * @return string "October"
	 * @return string "Октябрь"
	 */
	public static function Framework_October(...$argv): string { return ''; }

	/**
	 * Framework_November
	 * 
	 * @return string "November"
	 * @return string "Ноябрь"
	 */
	public static function Framework_November(...$argv): string { return ''; }

	/**
	 * Framework_December
	 * 
	 * @return string "December"
	 * @return string "Декабрь"
	 */
	public static function Framework_December(...$argv): string { return ''; }

	/**
	 * Framework_Jan
	 * 
	 * @return string "Jan"
	 * @return string "Янв"
	 */
	public static function Framework_Jan(...$argv): string { return ''; }

	/**
	 * Framework_Feb
	 * 
	 * @return string "Feb"
	 * @return string "Фев"
	 */
	public static function Framework_Feb(...$argv): string { return ''; }

	/**
	 * Framework_Mar
	 * 
	 * @return string "Mar"
	 * @return string "Мар"
	 */
	public static function Framework_Mar(...$argv): string { return ''; }

	/**
	 * Framework_Apr
	 * 
	 * @return string "Apr"
	 * @return string "Апр"
	 */
	public static function Framework_Apr(...$argv): string { return ''; }

	/**
	 * Framework_Jun
	 * 
	 * @return string "Jun"
	 * @return string "Июн"
	 */
	public static function Framework_Jun(...$argv): string { return ''; }

	/**
	 * Framework_Jul
	 * 
	 * @return string "Jul"
	 * @return string "Июл"
	 */
	public static function Framework_Jul(...$argv): string { return ''; }

	/**
	 * Framework_Aug
	 * 
	 * @return string "Aug"
	 * @return string "Авг"
	 */
	public static function Framework_Aug(...$argv): string { return ''; }

	/**
	 * Framework_Sep
	 * 
	 * @return string "Sep"
	 * @return string "Сен"
	 */
	public static function Framework_Sep(...$argv): string { return ''; }

	/**
	 * Framework_Oct
	 * 
	 * @return string "Oct"
	 * @return string "Окт"
	 */
	public static function Framework_Oct(...$argv): string { return ''; }

	/**
	 * Framework_Nov
	 * 
	 * @return string "Nov"
	 * @return string "Ноя"
	 */
	public static function Framework_Nov(...$argv): string { return ''; }

	/**
	 * Framework_Dec
	 * 
	 * @return string "Dec"
	 * @return string "Дек"
	 */
	public static function Framework_Dec(...$argv): string { return ''; }

	/**
	 * Framework_Weeks_Su
	 * 
	 * @return string "Su"
	 * @return string "Вс"
	 */
	public static function Framework_Weeks_Su(...$argv): string { return ''; }

	/**
	 * Framework_Weeks_Mo
	 * 
	 * @return string "Mo"
	 * @return string "Пн"
	 */
	public static function Framework_Weeks_Mo(...$argv): string { return ''; }

	/**
	 * Framework_Weeks_Tu
	 * 
	 * @return string "Tu"
	 * @return string "Вт"
	 */
	public static function Framework_Weeks_Tu(...$argv): string { return ''; }

	/**
	 * Framework_Weeks_We
	 * 
	 * @return string "We"
	 * @return string "Ср"
	 */
	public static function Framework_Weeks_We(...$argv): string { return ''; }

	/**
	 * Framework_Weeks_Th
	 * 
	 * @return string "Th"
	 * @return string "Чт"
	 */
	public static function Framework_Weeks_Th(...$argv): string { return ''; }

	/**
	 * Framework_Weeks_Fr
	 * 
	 * @return string "Fr"
	 * @return string "Пт"
	 */
	public static function Framework_Weeks_Fr(...$argv): string { return ''; }

	/**
	 * Framework_Weeks_Sa
	 * 
	 * @return string "Sa"
	 * @return string "Сб"
	 */
	public static function Framework_Weeks_Sa(...$argv): string { return ''; }

}

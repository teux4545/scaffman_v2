<?php
/* * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * *
 *                                   ATTENTION! PROD
 * If you see this message in your browser (Internet Explorer, Mozilla Firefox, Google Chrome, etc.)
 * this means that PHP is not properly installed on your web server. Please refer to the PHP manual
 * for more details: http://php.net/manual/install.php 
 *
 * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * *
 */

    include_once dirname(__FILE__) . '/components/startup.php';
    include_once dirname(__FILE__) . '/components/application.php';
    include_once dirname(__FILE__) . '/' . 'authorization.php';


    include_once dirname(__FILE__) . '/' . 'database_engine/pgsql_engine.php';
    include_once dirname(__FILE__) . '/' . 'components/page/page_includes.php';

    function GetConnectionOptions()
    {
        $result = GetGlobalConnectionOptions();
        $result['client_encoding'] = 'utf8';
        GetApplication()->GetUserAuthentication()->applyIdentityToConnectionOptions($result);
        return $result;
    }

    
    
    
    
    // OnBeforePageExecute event handler
    
    
    
    class tr_pricelist_report_tr_r_pricelist_ssPage extends DetailPage
    {
        protected function DoBeforeCreate()
        {
            $this->SetTitle('Stati associati');
            $this->SetMenuLabel('Stati associati');
    
            $this->dataset = new TableDataset(
                PgConnectionFactory::getInstance(),
                GetConnectionOptions(),
                '"tr"."r_pricelist_ss"');
            $this->dataset->addFields(
                array(
                    new IntegerField('ss_id', true, true),
                    new IntegerField('pricelist_report_id', true, true),
                    new IntegerField('s_id'),
                    new DateField('ss_date'),
                    new BooleanField('partial_accounting', true),
                    new BooleanField('only_mont', true),
                    new BooleanField('only_smont', true)
                )
            );
            $this->dataset->AddLookupField('s_id', 'scf.scaffolding', new IntegerField('id'), new StringField('auto_tag', false, false, false, false, 'LA1', 'LT1'), 'LT1');
            $this->dataset->AddLookupField('ss_id', 'scf.scaffolding_state', new IntegerField('id'), new StringField('montsmont', false, false, false, false, 'LA2', 'LT2'), 'LT2');
            $this->dataset->AddLookupField('pricelist_report_id', 'tr.pricelist_report', new IntegerField('id'), new IntegerField('maint_event_id', false, false, false, false, 'LA3', 'LT3'), 'LT3');
        }
    
        protected function DoPrepare() {
    
        }
    
        protected function CreatePageNavigator()
        {
            $result = new CompositePageNavigator($this);
            
            $partitionNavigator = new PageNavigator('pnav', $this, $this->dataset);
            $partitionNavigator->SetRowsPerPage(20);
            $result->AddPageNavigator($partitionNavigator);
            
            return $result;
        }
    
        protected function CreateRssGenerator()
        {
            return null;
        }
    
        protected function setupCharts()
        {
    
        }
    
        protected function getFiltersColumns()
        {
             return array(
                new FilterColumn($this->dataset, 's_id', 'LA1', 'Ponteggio'),
                new FilterColumn($this->dataset, 'ss_id', 'LA2', 'Fase-Stato'),
                new FilterColumn($this->dataset, 'ss_date', 'ss_date', 'Data Stato'),
                new FilterColumn($this->dataset, 'pricelist_report_id', 'LA3', 'Pricelist Report Id'),
                new FilterColumn($this->dataset, 'partial_accounting', 'partial_accounting', 'Partial Accounting'),
                new FilterColumn($this->dataset, 'only_mont', 'only_mont', 'Solo montaggio'),
                new FilterColumn($this->dataset, 'only_smont', 'only_smont', 'Solo smontaggio')
            );
        }
    
        protected function setupQuickFilter(QuickFilter $quickFilter, FixedKeysArray $columns)
        {
            $quickFilter
                ->addColumn($columns['s_id'])
                ->addColumn($columns['ss_id'])
                ->addColumn($columns['ss_date']);
        }
    
        protected function setupColumnFilter(ColumnFilter $columnFilter)
        {
             $columnFilter
                ->setOptionsFor('s_id')
                ->setOptionsFor('ss_id')
                ->setOptionsFor('ss_date')
                ->setOptionsFor('only_mont')
                ->setOptionsFor('only_smont');
        }
    
        protected function setupFilterBuilder(FilterBuilder $filterBuilder, FixedKeysArray $columns)
        {
            $main_editor = new DynamicCombobox('s_id_edit', $this->CreateLinkBuilder());
            $main_editor->setAllowClear(true);
            $main_editor->setMinimumInputLength(0);
            $main_editor->SetAllowNullValue(false);
            $main_editor->SetHandlerName('filter_builder_tr_pricelist_report_tr_r_pricelist_ss_s_id_search');
            
            $multi_value_select_editor = new RemoteMultiValueSelect('s_id', $this->CreateLinkBuilder());
            $multi_value_select_editor->SetHandlerName('filter_builder_tr_pricelist_report_tr_r_pricelist_ss_s_id_search');
            
            $filterBuilder->addColumn(
                $columns['s_id'],
                array(
                    FilterConditionOperator::EQUALS => $main_editor,
                    FilterConditionOperator::DOES_NOT_EQUAL => $main_editor,
                    FilterConditionOperator::IS_GREATER_THAN => $main_editor,
                    FilterConditionOperator::IS_GREATER_THAN_OR_EQUAL_TO => $main_editor,
                    FilterConditionOperator::IS_LESS_THAN => $main_editor,
                    FilterConditionOperator::IS_LESS_THAN_OR_EQUAL_TO => $main_editor,
                    FilterConditionOperator::IS_BETWEEN => $main_editor,
                    FilterConditionOperator::IS_NOT_BETWEEN => $main_editor,
                    FilterConditionOperator::IN => $multi_value_select_editor,
                    FilterConditionOperator::NOT_IN => $multi_value_select_editor,
                    FilterConditionOperator::IS_BLANK => null,
                    FilterConditionOperator::IS_NOT_BLANK => null
                )
            );
            
            $main_editor = new DynamicCombobox('ss_id_edit', $this->CreateLinkBuilder());
            $main_editor->setAllowClear(true);
            $main_editor->setMinimumInputLength(0);
            $main_editor->SetAllowNullValue(false);
            $main_editor->SetHandlerName('filter_builder_tr_pricelist_report_tr_r_pricelist_ss_ss_id_search');
            
            $multi_value_select_editor = new RemoteMultiValueSelect('ss_id', $this->CreateLinkBuilder());
            $multi_value_select_editor->SetHandlerName('filter_builder_tr_pricelist_report_tr_r_pricelist_ss_ss_id_search');
            
            $filterBuilder->addColumn(
                $columns['ss_id'],
                array(
                    FilterConditionOperator::EQUALS => $main_editor,
                    FilterConditionOperator::DOES_NOT_EQUAL => $main_editor,
                    FilterConditionOperator::IS_GREATER_THAN => $main_editor,
                    FilterConditionOperator::IS_GREATER_THAN_OR_EQUAL_TO => $main_editor,
                    FilterConditionOperator::IS_LESS_THAN => $main_editor,
                    FilterConditionOperator::IS_LESS_THAN_OR_EQUAL_TO => $main_editor,
                    FilterConditionOperator::IS_BETWEEN => $main_editor,
                    FilterConditionOperator::IS_NOT_BETWEEN => $main_editor,
                    FilterConditionOperator::IN => $multi_value_select_editor,
                    FilterConditionOperator::NOT_IN => $multi_value_select_editor,
                    FilterConditionOperator::IS_BLANK => null,
                    FilterConditionOperator::IS_NOT_BLANK => null
                )
            );
            
            $main_editor = new DateTimeEdit('ss_date_edit', false, 'Y-m-d');
            
            $filterBuilder->addColumn(
                $columns['ss_date'],
                array(
                    FilterConditionOperator::EQUALS => $main_editor,
                    FilterConditionOperator::DOES_NOT_EQUAL => $main_editor,
                    FilterConditionOperator::IS_GREATER_THAN => $main_editor,
                    FilterConditionOperator::IS_GREATER_THAN_OR_EQUAL_TO => $main_editor,
                    FilterConditionOperator::IS_LESS_THAN => $main_editor,
                    FilterConditionOperator::IS_LESS_THAN_OR_EQUAL_TO => $main_editor,
                    FilterConditionOperator::IS_BETWEEN => $main_editor,
                    FilterConditionOperator::IS_NOT_BETWEEN => $main_editor,
                    FilterConditionOperator::DATE_EQUALS => $main_editor,
                    FilterConditionOperator::DATE_DOES_NOT_EQUAL => $main_editor,
                    FilterConditionOperator::TODAY => null,
                    FilterConditionOperator::IS_BLANK => null,
                    FilterConditionOperator::IS_NOT_BLANK => null
                )
            );
        }
    
        protected function AddOperationsColumns(Grid $grid)
        {
            $actions = $grid->getActions();
            $actions->setCaption($this->GetLocalizerCaptions()->GetMessageString('Actions'));
            $actions->setPosition(ActionList::POSITION_LEFT);
            
            if ($this->GetSecurityInfo()->HasEditGrant())
            {
                $operation = new AjaxOperation(OPERATION_EDIT,
                    $this->GetLocalizerCaptions()->GetMessageString('Edit'),
                    $this->GetLocalizerCaptions()->GetMessageString('Edit'), $this->dataset,
                    $this->GetGridEditHandler(), $grid, AjaxOperation::INLINE);
                $operation->setUseImage(true);
                $actions->addOperation($operation);
                $operation->OnShow->AddListener('ShowEditButtonHandler', $this);
            }
             
            if ($this->deleteOperationIsAllowed()) {
                $operation = new AjaxOperation(OPERATION_DELETE,
                    $this->GetLocalizerCaptions()->GetMessageString('Delete'),
                    $this->GetLocalizerCaptions()->GetMessageString('Delete'), $this->dataset,
                    $this->GetModalGridDeleteHandler(), $grid
                );
                $operation->setUseImage(true);
                $actions->addOperation($operation);
                $operation->OnShow->AddListener('ShowDeleteButtonHandler', $this);
            }
        }
    
        protected function AddFieldColumns(Grid $grid, $withDetails = true)
        {
            //
            // View column for auto_tag field
            //
            $column = new TextViewColumn('s_id', 'LA1', 'Ponteggio', $this->dataset);
            $column->SetOrderable(true);
            $column->setMinimalVisibility(ColumnVisibility::PHONE);
            $grid->AddViewColumn($column);
            //
            // View column for montsmont field
            //
            $column = new TextViewColumn('ss_id', 'LA2', 'Fase-Stato', $this->dataset);
            $column->SetOrderable(true);
            $column->setMinimalVisibility(ColumnVisibility::PHONE);
            $grid->AddViewColumn($column);
            //
            // View column for ss_date field
            //
            $column = new DateTimeViewColumn('ss_date', 'ss_date', 'Data Stato', $this->dataset);
            $column->SetOrderable(true);
            $column->SetDateTimeFormat('Y-m-d');
            $column->setMinimalVisibility(ColumnVisibility::PHONE);
            $grid->AddViewColumn($column);
             //
            // View column for only_mont field
            //
            $column = new CheckboxViewColumn('only_mont', 'only_mont', 'Solo montaggio', $this->dataset);
            $column->SetOrderable(true);
            $column->setDisplayValues('<span class="pg-row-checkbox checked"></span>', '<span class="pg-row-checkbox"></span>');
            $column->setMinimalVisibility(ColumnVisibility::PHONE);
            $grid->AddViewColumn($column);
            //
            // View column for only_smont field
            //
            $column = new CheckboxViewColumn('only_smont', 'only_smont', 'Solo smontaggio', $this->dataset);
            $column->SetOrderable(true);
            $column->setDisplayValues('<span class="pg-row-checkbox checked"></span>', '<span class="pg-row-checkbox"></span>');
            $column->setMinimalVisibility(ColumnVisibility::PHONE);
            $grid->AddViewColumn($column);
        }
    
        protected function AddSingleRecordViewColumns(Grid $grid)
        {
            //
            // View column for auto_tag field
            //
            $column = new TextViewColumn('s_id', 'LA1', 'Ponteggio', $this->dataset);
            $column->SetOrderable(true);
            $grid->AddSingleRecordViewColumn($column);
            
            //
            // View column for montsmont field
            //
            $column = new TextViewColumn('ss_id', 'LA2', 'Fase-Stato', $this->dataset);
            $column->SetOrderable(true);
            $grid->AddSingleRecordViewColumn($column);
            
            //
            // View column for ss_date field
            //
            $column = new DateTimeViewColumn('ss_date', 'ss_date', 'Data Stato', $this->dataset);
            $column->SetOrderable(true);
            $column->SetDateTimeFormat('Y-m-d');
            $grid->AddSingleRecordViewColumn($column);
            
             //
            // View column for only_mont field
            //
            $column = new CheckboxViewColumn('only_mont', 'only_mont', 'Solo montaggio', $this->dataset);
            $column->SetOrderable(true);
            $column->setDisplayValues('<span class="pg-row-checkbox checked"></span>', '<span class="pg-row-checkbox"></span>');
            $grid->AddSingleRecordViewColumn($column);
            
            //
            // View column for only_smont field
            //
            $column = new CheckboxViewColumn('only_smont', 'only_smont', 'Solo smontaggio', $this->dataset);
            $column->SetOrderable(true);
            $column->setDisplayValues('<span class="pg-row-checkbox checked"></span>', '<span class="pg-row-checkbox"></span>');
            $grid->AddSingleRecordViewColumn($column);
        }
    
        protected function AddEditColumns(Grid $grid)
        {
            //
            // Edit column for only_mont field
            //
            $editor = new CheckBox('only_mont_edit');
            $editColumn = new CustomEditColumn('Solo montaggio', 'only_mont', $editor, $this->dataset);
            $validator = new RequiredValidator(StringUtils::Format($this->GetLocalizerCaptions()->GetMessageString('RequiredValidationMessage'), $editColumn->GetCaption()));
            $editor->GetValidatorCollection()->AddValidator($validator);
            $this->ApplyCommonColumnEditProperties($editColumn);
            $grid->AddEditColumn($editColumn);
            
            //
            // Edit column for only_smont field
            //
            $editor = new CheckBox('only_smont_edit');
            $editColumn = new CustomEditColumn('Solo smontaggio', 'only_smont', $editor, $this->dataset);
            $validator = new RequiredValidator(StringUtils::Format($this->GetLocalizerCaptions()->GetMessageString('RequiredValidationMessage'), $editColumn->GetCaption()));
            $editor->GetValidatorCollection()->AddValidator($validator);
            $this->ApplyCommonColumnEditProperties($editColumn);
            $grid->AddEditColumn($editColumn);
        }
    
        protected function AddMultiEditColumns(Grid $grid)
        {
    
        }
    
        protected function AddToggleEditColumns(Grid $grid)
        {
    
        }
    
        protected function AddInsertColumns(Grid $grid)
        {
    
            $grid->SetShowAddButton(false && $this->GetSecurityInfo()->HasAddGrant());
        }
    
        private function AddMultiUploadColumn(Grid $grid)
        {
    
        }
    
        protected function AddPrintColumns(Grid $grid)
        {
            //
            // View column for auto_tag field
            //
            $column = new TextViewColumn('s_id', 'LA1', 'Ponteggio', $this->dataset);
            $column->SetOrderable(true);
            $grid->AddPrintColumn($column);
            
            //
            // View column for montsmont field
            //
            $column = new TextViewColumn('ss_id', 'LA2', 'Fase-Stato', $this->dataset);
            $column->SetOrderable(true);
            $grid->AddPrintColumn($column);
            
            //
            // View column for ss_date field
            //
            $column = new DateTimeViewColumn('ss_date', 'ss_date', 'Data Stato', $this->dataset);
            $column->SetOrderable(true);
            $column->SetDateTimeFormat('Y-m-d');
            $grid->AddPrintColumn($column);
        }
    
        protected function AddExportColumns(Grid $grid)
        {
            //
            // View column for auto_tag field
            //
            $column = new TextViewColumn('s_id', 'LA1', 'Ponteggio', $this->dataset);
            $column->SetOrderable(true);
            $grid->AddExportColumn($column);
            
            //
            // View column for montsmont field
            //
            $column = new TextViewColumn('ss_id', 'LA2', 'Fase-Stato', $this->dataset);
            $column->SetOrderable(true);
            $grid->AddExportColumn($column);
            
            //
            // View column for ss_date field
            //
            $column = new DateTimeViewColumn('ss_date', 'ss_date', 'Data Stato', $this->dataset);
            $column->SetOrderable(true);
            $column->SetDateTimeFormat('Y-m-d');
            $grid->AddExportColumn($column);
        }
    
        private function AddCompareColumns(Grid $grid)
        {
            //
            // View column for auto_tag field
            //
            $column = new TextViewColumn('s_id', 'LA1', 'Ponteggio', $this->dataset);
            $column->SetOrderable(true);
            $grid->AddCompareColumn($column);
            
            //
            // View column for montsmont field
            //
            $column = new TextViewColumn('ss_id', 'LA2', 'Fase-Stato', $this->dataset);
            $column->SetOrderable(true);
            $grid->AddCompareColumn($column);
            
            //
            // View column for ss_date field
            //
            $column = new DateTimeViewColumn('ss_date', 'ss_date', 'Data Stato', $this->dataset);
            $column->SetOrderable(true);
            $column->SetDateTimeFormat('Y-m-d');
            $grid->AddCompareColumn($column);
        }
    
        private function AddCompareHeaderColumns(Grid $grid)
        {
    
        }
    
        public function GetPageDirection()
        {
            return null;
        }
    
        public function isFilterConditionRequired()
        {
            return false;
        }
    
        protected function ApplyCommonColumnEditProperties(CustomEditColumn $column)
        {
            $column->SetDisplaySetToNullCheckBox(false);
            $column->SetDisplaySetToDefaultCheckBox(false);
    		$column->SetVariableContainer($this->GetColumnVariableContainer());
        }
    
        function GetCustomClientScript()
        {
            return ;
        }
        
        function GetOnPageLoadedClientScript()
        {
            return ;
        }
    
        protected function CreateGrid()
        {
            $result = new Grid($this, $this->dataset);
            if ($this->GetSecurityInfo()->HasDeleteGrant())
               $result->SetAllowDeleteSelected(false);
            else
               $result->SetAllowDeleteSelected(false);   
            
            ApplyCommonPageSettings($this, $result);
            
            $result->SetUseImagesForActions(true);
            $defaultSortedColumns = array();
            $defaultSortedColumns[] = new SortColumn('LA1', 'ASC');
            $defaultSortedColumns[] = new SortColumn('ss_date', 'ASC');
            $result->setDefaultOrdering($defaultSortedColumns);
            $result->SetUseFixedHeader(true);
            $result->SetShowLineNumbers(false);
            $result->SetShowKeyColumnsImagesInHeader(false);
            $result->SetViewMode(ViewMode::TABLE);
            $result->setEnableRuntimeCustomization(true);
            $result->setAllowCompare(true);
            $this->AddCompareHeaderColumns($result);
            $this->AddCompareColumns($result);
            $result->setMultiEditAllowed($this->GetSecurityInfo()->HasEditGrant() && false);
            $result->setIncludeAllFieldsForMultiEditByDefault(false);
            $result->setTableBordered(true);
            $result->setTableCondensed(false);
            $result->setReloadPageAfterAjaxOperation(true);
            
            $result->SetHighlightRowAtHover(true);
            $result->SetWidth('');
            $this->AddOperationsColumns($result);
            $this->AddFieldColumns($result);
            $this->AddSingleRecordViewColumns($result);
            $this->AddEditColumns($result);
            $this->AddMultiEditColumns($result);
            $this->AddToggleEditColumns($result);
            $this->AddInsertColumns($result);
            $this->AddPrintColumns($result);
            $this->AddExportColumns($result);
            $this->AddMultiUploadColumn($result);
    
    
            $this->SetShowPageList(true);
            $this->SetShowTopPageNavigator(false);
            $this->SetShowBottomPageNavigator(true);
            $this->setAllowedActions(array('edit', 'delete'));
            $this->setPrintListAvailable(false);
            $this->setPrintListRecordAvailable(true);
            $this->setPrintOneRecordAvailable(true);
            $this->setAllowPrintSelectedRecords(false);
            $this->setExportListAvailable(array());
            $this->setExportSelectedRecordsAvailable(array());
            $this->setExportListRecordAvailable(array());
            $this->setExportOneRecordAvailable(array());
    
            return $result;
        }
     
        protected function setClientSideEvents(Grid $grid) {
    
        }
    
        protected function doRegisterHandlers() {
            
            
            $lookupDataset = new TableDataset(
                PgConnectionFactory::getInstance(),
                GetConnectionOptions(),
                '"scf"."scaffolding"');
            $lookupDataset->addFields(
                array(
                    new IntegerField('id', true, true, true),
                    new StringField('suffix'),
                    new StringField('auto_tag'),
                    new IntegerField('workorder_ponum'),
                    new StringField('eq_section'),
                    new StringField('start_level', true),
                    new BooleanField('is_fixed_price', true),
                    new BooleanField('is_usable', true),
                    new BooleanField('is_mounted', true),
                    new BooleanField('is_closed', true),
                    new IntegerField('auto_work_mont'),
                    new IntegerField('auto_work_smont'),
                    new IntegerField('trg_template_id'),
                    new IntegerField('maint_event'),
                    new StringField('supplier_prefix'),
                    new StringField('note'),
                    new StringField('eq_object_type'),
                    new StringField('eq_fun_loc'),
                    new StringField('scf_label'),
                    new StringField('grid_coords'),
                    new StringField('geolocation'),
                    new StringField('audit_state', true),
                    new StringField('is_safe'),
                    new StringField('responsible'),
                    new BooleanField('spazio_conf'),
                    new BooleanField('int_bacino'),
                    new StringField('pdl'),
                    new IntegerField('responsible_id'),
                    new StringField('temp_eq_section')
                )
            );
            $lookupDataset->setOrderByField('auto_tag', 'ASC');
            $handler = new DynamicSearchHandler($lookupDataset, 'filter_builder_tr_pricelist_report_tr_r_pricelist_ss_s_id_search', 'id', 'auto_tag', null, 20);
            GetApplication()->RegisterHTTPHandler($handler);
            
            $lookupDataset = new TableDataset(
                PgConnectionFactory::getInstance(),
                GetConnectionOptions(),
                '"scf"."scaffolding_state"');
            $lookupDataset->addFields(
                array(
                    new IntegerField('id', true, true, true),
                    new IntegerField('scaffolding_id', true),
                    new StringField('montsmont', true),
                    new DateField('dte_status', true),
                    new BooleanField('is_usable', true),
                    new DateField('dte_usable'),
                    new IntegerField('uid_usable'),
                    new DateTimeField('trace_ts_usable'),
                    new DateField('dte_safe'),
                    new IntegerField('uid_safe'),
                    new DateTimeField('trace_ts_safe'),
                    new DateField('dte_audit'),
                    new IntegerField('uid_audited'),
                    new DateTimeField('trace_ts_audited'),
                    new IntegerField('stepable_installed'),
                    new IntegerField('stepable_standard'),
                    new IntegerField('work_mont'),
                    new IntegerField('work_smont'),
                    new IntegerField('anchorings'),
                    new IntegerField('safework_pdl_id'),
                    new IntegerField('volume_installed'),
                    new StringField('draw_json'),
                    new BooleanField('draw'),
                    new StringField('responsible'),
                    new StringField('audit_notes'),
                    new BooleanField('is_audited', true),
                    new StringField('is_safe'),
                    new IntegerField('scf_request_id'),
                    new BooleanField('capannina'),
                    new BooleanField('telo_antivento'),
                    new StringField('contr_note'),
                    new BooleanField('note_required')
                )
            );
            $lookupDataset->setOrderByField('montsmont', 'ASC');
            $handler = new DynamicSearchHandler($lookupDataset, 'filter_builder_tr_pricelist_report_tr_r_pricelist_ss_ss_id_search', 'id', 'montsmont', null, 20);
            GetApplication()->RegisterHTTPHandler($handler);
        }
       
        protected function doCustomRenderColumn($fieldName, $fieldData, $rowData, &$customText, &$handled)
        { 
    
        }
    
        protected function doCustomRenderPrintColumn($fieldName, $fieldData, $rowData, &$customText, &$handled)
        { 
    
        }
    
        protected function doCustomRenderExportColumn($exportType, $fieldName, $fieldData, $rowData, &$customText, &$handled)
        { 
    
        }
    
        protected function doCustomDrawRow($rowData, &$cellFontColor, &$cellFontSize, &$cellBgColor, &$cellItalicAttr, &$cellBoldAttr)
        {
    
        }
    
        protected function doExtendedCustomDrawRow($rowData, &$rowCellStyles, &$rowStyles, &$rowClasses, &$cellClasses)
        {
    
        }
    
        protected function doCustomRenderTotal($totalValue, $aggregate, $columnName, &$customText, &$handled)
        {
    
        }
    
        protected function doCustomDefaultValues(&$values, &$handled) 
        {
    
        }
    
        protected function doCustomCompareColumn($columnName, $valueA, $valueB, &$result)
        {
    
        }
    
        protected function doBeforeInsertRecord($page, &$rowData, $tableName, &$cancel, &$message, &$messageDisplayTime)
        {
    
        }
    
        protected function doBeforeUpdateRecord($page, $oldRowData, &$rowData, $tableName, &$cancel, &$message, &$messageDisplayTime)
        {
    
        }
    
        protected function doBeforeDeleteRecord($page, &$rowData, $tableName, &$cancel, &$message, &$messageDisplayTime)
        {
    
        }
    
        protected function doAfterInsertRecord($page, $rowData, $tableName, &$success, &$message, &$messageDisplayTime)
        {
    
        }
    
        protected function doAfterUpdateRecord($page, $oldRowData, $rowData, $tableName, &$success, &$message, &$messageDisplayTime)
        {
    
        }
    
        protected function doAfterDeleteRecord($page, $rowData, $tableName, &$success, &$message, &$messageDisplayTime)
        {
    
        }
    
        protected function doCustomHTMLHeader($page, &$customHtmlHeaderText)
        { 
    
        }
    
        protected function doGetCustomTemplate($type, $part, $mode, &$result, &$params)
        {
    if ($part == PagePart::GridRow && $mode == PageMode::ViewAll) {
                 $result = 'single_row_pricelist.tpl';
            }
            
            if ($part == PagePart::Grid && $mode == PageMode::PrintOneRecord) {
            
                $ss_id = GetApplication()->GetGETValue('pk0');  // scaffolding_state_id
                $report_id = GetApplication()->GetGETValue('fk0');  // pricelist_report_id (opzionale)
                
                // 1. Dati stato ponteggio
                $sql = "SELECT 
                            ss.*,
                            s.id as s_id,
                            s.auto_tag,
                            s.scf_label,
                            s.eq_section,
                            s.spazio_conf,
                            s.int_bacino,
                            ms.description as montsmont_desc,
                            c.contractor,
                            c.logo_url,
                            p.cognome || ' ' || p.nome AS prep
                        FROM scf.scaffolding_state ss
                        INNER JOIN scf.scaffolding s ON s.id = ss.scaffolding_id
                        LEFT JOIN x.montsmont ms ON ms.code = ss.montsmont
                        LEFT JOIN x.contractor c ON c.scaffolding_prefix = s.supplier_prefix
                        LEFT JOIN x.x_preposto p ON p.id = s.responsible_id
                        WHERE ss.id = %d;";
                $this->GetConnection()->ExecQueryToArray(sprintf($sql, $ss_id), $state);
                
                if (empty($state)) {
                    echo "<script>alert('Stato ponteggio non trovato.'); window.close();</script>";
                    exit;
                }
                
                $params['scaf'] = $state[0];
                $params['ss'] = $state[0];
                
                // 2. Dati pricelist per questo stato
                $sql = "SELECT * FROM tr.scf_state_pricelist WHERE ss_id = %d;";
                $this->GetConnection()->ExecQueryToArray(sprintf($sql, $ss_id), $pricelist);
                
                if (empty($pricelist)) {
                    echo "<script>
                        alert('Dati contabili non ancora generati per questo stato.\\nEseguire prima la generazione del prezzario.');
                        window.close();
                    </script>";
                    exit;
                }
                
                // Pre-processa sostituendo punti con underscore
                $processed_pricelist = [];
                foreach ($pricelist[0] as $key => $value) {
                    $new_key = str_replace('.', '_', $key);
                    $processed_pricelist[$new_key] = $value;
                }
                $params['pricelist'] = $processed_pricelist;
                
                // 3. Dati report (se presente)
                if ($report_id) {
                    $sql = "SELECT pr.*, c.contractor as contractor_name
                            FROM tr.pricelist_report pr
                            LEFT JOIN x.contractor c ON c.scaffolding_prefix = pr.contractor
                            WHERE pr.id = %d;";
                    $this->GetConnection()->ExecQueryToArray(sprintf($sql, $report_id), $report);
                    $params['report'] = $report[0] ?? null;
                    
                    // 4. Voci aggiuntive filtrate per auto_tag
                    // Escape per PostgreSQL: raddoppia gli apici singoli
                    $auto_tag_escaped = str_replace("'", "''", $state[0]['auto_tag']);
                    
                    $sql = "SELECT prr.*
                            FROM tr.pricelist_report_row prr
                            WHERE prr.pricelist_report_id = %d
                            AND (prr.tag LIKE '%%%s%%' OR prr.note LIKE '%%%s%%')
                            ORDER BY prr.row_key;";
                    $this->GetConnection()->ExecQueryToArray(
                        sprintf($sql, $report_id, $auto_tag_escaped, $auto_tag_escaped), 
                        $report_rows
                    );
                    $params['report_rows'] = $report_rows;
                }
                
                // 5. Data corrente
                $params['current_date'] = date('d/m/Y');
                
                      $result = 'pimus_contabile.tpl';
            }
        }
    
        protected function doGetCustomExportOptions(Page $page, $exportType, $rowData, &$options)
        {
    
        }
    
        protected function doFileUpload($fieldName, $rowData, &$result, &$accept, $originalFileName, $originalFileExtension, $fileSize, $tempFileName)
        {
    
        }
    
        protected function doPrepareChart(Chart $chart)
        {
    
        }
    
        protected function doPrepareColumnFilter(ColumnFilter $columnFilter)
        {
    
        }
    
        protected function doPrepareFilterBuilder(FilterBuilder $filterBuilder, FixedKeysArray $columns)
        {
    
        }
    
        protected function doGetSelectionFilters(FixedKeysArray $columns, &$result)
        {
    
        }
    
        protected function doGetCustomFormLayout($mode, FixedKeysArray $columns, FormLayout $layout)
        {
    
        }
    
        protected function doGetCustomColumnGroup(FixedKeysArray $columns, ViewColumnGroup $columnGroup)
        {
    
        }
    
        protected function doPageLoaded()
        {
    
        }
    
        protected function doCalculateFields($rowData, $fieldName, &$value)
        {
    
        }
    
        protected function doGetCustomRecordPermissions(Page $page, &$usingCondition, $rowData, &$allowEdit, &$allowDelete, &$mergeWithDefault, &$handled)
        {
    
        }
    
        protected function doAddEnvironmentVariables(Page $page, &$variables)
        {
    
        }
    
    }
    
    
    
    
    // OnBeforePageExecute event handler
    
    
    
    class tr_pricelist_report_tr_pricelist_report_rowPage extends DetailPage
    {
        protected function DoBeforeCreate()
        {
            $this->SetTitle('Contenuto Report');
            $this->SetMenuLabel('Contenuto');
    
            $this->dataset = new TableDataset(
                PgConnectionFactory::getInstance(),
                GetConnectionOptions(),
                '"tr"."pricelist_report_row"');
            $this->dataset->addFields(
                array(
                    new IntegerField('id', true, true, true),
                    new IntegerField('pricelist_report_id'),
                    new StringField('row_key'),
                    new StringField('row_value'),
                    new StringField('tag'),
                    new StringField('uom'),
                    new BooleanField('perc_budget'),
                    new StringField('area'),
                    new StringField('fun_loc'),
                    new StringField('note'),
                    new IntegerField('odc')
                )
            );
        }
    
        protected function DoPrepare() {
            $user_role = end(explode('_', $_SESSION["role_to_set"]));
            
            /*===================================================
            COLUMN HIDING LOGIC BASED ON ROLE
            ===================================================*/
            $sql = "SELECT get_hidden_cols('".$user_role."', 'pricelist_report_row');"; 
            $this->GetConnection()->ExecQueryToArray(sprintf($sql), $hidden_cols);
            
            
            if (!empty($hidden_cols) && isset($hidden_cols[0]['get_hidden_cols'])) {
                // Remove curly braces from the PostgreSQL array result
                $cleanString = str_replace(['{', '}'], '', $hidden_cols[0]['get_hidden_cols']);
                $cleanString = str_replace('"', '', $cleanString);
                $hiddenColumnsArray = explode(',', $cleanString);
                // Loop through each hidden column and set its visibility to false
                foreach ($hiddenColumnsArray as $colName) {
                    $colName = trim($colName); // Ensure clean column name
                    $column = $this->GetGrid()->getViewColumn($colName);
                    if ($column) {
                        $column->setVisible(false);
                    }
                    $column = $this->GetGrid()->getEditColumn($colName);
                    if ($column) {
                        $column->SetReadOnly(true);
                        $column->setVisible(false);
                    }
                    $column = $this->GetGrid()->getInsertColumn($colName);
                    if ($column) {
                        $column->SetReadOnly(true);
                        $column->setVisible(false);
                    }
                     
                }
            }
            /*===================================================
            COLUMN NO EDIT LOGIC BASED ON ROLE
            ===================================================*/
            $sql = "SELECT get_readonly_cols('".$user_role."', 'pricelist_report_row');"; 
            $this->GetConnection()->ExecQueryToArray(sprintf($sql), $readonly_cols);
            
            
            if (!empty($readonly_cols) && isset($readonly_cols[0]['get_readonly_cols'])) {
                // Remove curly braces from the PostgreSQL array result
                $cleanString = str_replace(['{', '}'], '', $readonly_cols[0]['get_readonly_cols']);
                $cleanString = str_replace('"', '', $cleanString);
                $readonlyColumnsArray = explode(',', $cleanString);
                // Loop through each hidden column and set its visibility to false
                error_log(print_r($readonlyColumnsArray,true));
                foreach ($readonlyColumnsArray as $colName) {
                    $colName = trim($colName); // Ensure clean column name
                    $column = $this->GetGrid()->getEditColumn($colName);
                    if ($column) {
                       //error_log(print_r($column, true));
                        $column->SetReadOnly(true);
                    }
                }
            }
            
            /*===================================================
            COLUMN NO INSERT LOGIC BASED ON ROLE 
            ===================================================*/
            $sql = "SELECT get_noinsert_cols('".$user_role."', 'pricelist_report_row');"; 
            $this->GetConnection()->ExecQueryToArray(sprintf($sql), $no_insert_cols);
            
            
            if (!empty($no_insert_cols) && isset($no_insert_cols[0]['get_noinsert_cols'])) {
                // Remove curly braces from the PostgreSQL array result
                $cleanString = str_replace(['{', '}'], '', $no_insert_cols[0]['get_noinsert_cols']);
                $cleanString = str_replace('"', '', $cleanString);
                $noinsertColumnsArray = explode(',', $cleanString);
                // Loop through each hidden column and set its visibility to false
                
                foreach ($noinsertColumnsArray as $colName) {
                    $colName = trim($colName); // Ensure clean column name
                    $column = $this->GetGrid()->getInsertColumn($colName);
                    if ($column) {
                       $column->setVisible(false);
                        $column->SetReadOnly(true);
                    }
                }
            }
        }
    
        protected function CreatePageNavigator()
        {
            $result = new CompositePageNavigator($this);
            
            $partitionNavigator = new PageNavigator('pnav', $this, $this->dataset);
            $partitionNavigator->SetRowsPerPage(100);
            $result->AddPageNavigator($partitionNavigator);
            
            return $result;
        }
    
        protected function CreateRssGenerator()
        {
            return null;
        }
    
        protected function setupCharts()
        {
    
        }
    
        protected function getFiltersColumns()
        {
            return array(
                new FilterColumn($this->dataset, 'id', 'id', 'Id'),
                new FilterColumn($this->dataset, 'pricelist_report_id', 'pricelist_report_id', 'Pricelist Report Id'),
                new FilterColumn($this->dataset, 'note', 'note', 'Note'),
                new FilterColumn($this->dataset, 'area', 'area', 'Area'),
                new FilterColumn($this->dataset, 'fun_loc', 'fun_loc', 'Fun Loc'),
                new FilterColumn($this->dataset, 'tag', 'tag', 'Cod. Ponteggio'),
                new FilterColumn($this->dataset, 'row_key', 'row_key', 'Voce Prezziario'),
                new FilterColumn($this->dataset, 'row_value', 'row_value', 'Valore'),
                new FilterColumn($this->dataset, 'uom', 'uom', 'UM'),
                new FilterColumn($this->dataset, 'perc_budget', 'perc_budget', 'Perc Budget'),
                new FilterColumn($this->dataset, 'odc', 'odc', 'OdC')
            );
        }
    
        protected function setupQuickFilter(QuickFilter $quickFilter, FixedKeysArray $columns)
        {
            $quickFilter
                ->addColumn($columns['note'])
                ->addColumn($columns['area'])
                ->addColumn($columns['fun_loc'])
                ->addColumn($columns['tag'])
                ->addColumn($columns['row_key'])
                ->addColumn($columns['row_value'])
                ->addColumn($columns['uom'])
                ->addColumn($columns['odc']);
        }
    
        protected function setupColumnFilter(ColumnFilter $columnFilter)
        {
            $columnFilter
                ->setOptionsFor('tag')
                ->setOptionsFor('row_key')
                ->setOptionsFor('row_value')
                ->setOptionsFor('uom');
        }
    
        protected function setupFilterBuilder(FilterBuilder $filterBuilder, FixedKeysArray $columns)
        {
            $main_editor = new TextEdit('note_edit');
            
            $filterBuilder->addColumn(
                $columns['note'],
                array(
                    FilterConditionOperator::EQUALS => $main_editor,
                    FilterConditionOperator::DOES_NOT_EQUAL => $main_editor,
                    FilterConditionOperator::IS_GREATER_THAN => $main_editor,
                    FilterConditionOperator::IS_GREATER_THAN_OR_EQUAL_TO => $main_editor,
                    FilterConditionOperator::IS_LESS_THAN => $main_editor,
                    FilterConditionOperator::IS_LESS_THAN_OR_EQUAL_TO => $main_editor,
                    FilterConditionOperator::IS_BETWEEN => $main_editor,
                    FilterConditionOperator::IS_NOT_BETWEEN => $main_editor,
                    FilterConditionOperator::CONTAINS => $main_editor,
                    FilterConditionOperator::DOES_NOT_CONTAIN => $main_editor,
                    FilterConditionOperator::BEGINS_WITH => $main_editor,
                    FilterConditionOperator::ENDS_WITH => $main_editor,
                    FilterConditionOperator::IS_LIKE => $main_editor,
                    FilterConditionOperator::IS_NOT_LIKE => $main_editor,
                    FilterConditionOperator::IS_BLANK => null,
                    FilterConditionOperator::IS_NOT_BLANK => null
                )
            );
            
            $main_editor = new TextEdit('area_edit');
            
            $filterBuilder->addColumn(
                $columns['area'],
                array(
                    FilterConditionOperator::EQUALS => $main_editor,
                    FilterConditionOperator::DOES_NOT_EQUAL => $main_editor,
                    FilterConditionOperator::IS_GREATER_THAN => $main_editor,
                    FilterConditionOperator::IS_GREATER_THAN_OR_EQUAL_TO => $main_editor,
                    FilterConditionOperator::IS_LESS_THAN => $main_editor,
                    FilterConditionOperator::IS_LESS_THAN_OR_EQUAL_TO => $main_editor,
                    FilterConditionOperator::IS_BETWEEN => $main_editor,
                    FilterConditionOperator::IS_NOT_BETWEEN => $main_editor,
                    FilterConditionOperator::CONTAINS => $main_editor,
                    FilterConditionOperator::DOES_NOT_CONTAIN => $main_editor,
                    FilterConditionOperator::BEGINS_WITH => $main_editor,
                    FilterConditionOperator::ENDS_WITH => $main_editor,
                    FilterConditionOperator::IS_LIKE => $main_editor,
                    FilterConditionOperator::IS_NOT_LIKE => $main_editor,
                    FilterConditionOperator::IS_BLANK => null,
                    FilterConditionOperator::IS_NOT_BLANK => null
                )
            );
            
            $main_editor = new TextEdit('fun_loc_edit');
            
            $filterBuilder->addColumn(
                $columns['fun_loc'],
                array(
                    FilterConditionOperator::EQUALS => $main_editor,
                    FilterConditionOperator::DOES_NOT_EQUAL => $main_editor,
                    FilterConditionOperator::IS_GREATER_THAN => $main_editor,
                    FilterConditionOperator::IS_GREATER_THAN_OR_EQUAL_TO => $main_editor,
                    FilterConditionOperator::IS_LESS_THAN => $main_editor,
                    FilterConditionOperator::IS_LESS_THAN_OR_EQUAL_TO => $main_editor,
                    FilterConditionOperator::IS_BETWEEN => $main_editor,
                    FilterConditionOperator::IS_NOT_BETWEEN => $main_editor,
                    FilterConditionOperator::CONTAINS => $main_editor,
                    FilterConditionOperator::DOES_NOT_CONTAIN => $main_editor,
                    FilterConditionOperator::BEGINS_WITH => $main_editor,
                    FilterConditionOperator::ENDS_WITH => $main_editor,
                    FilterConditionOperator::IS_LIKE => $main_editor,
                    FilterConditionOperator::IS_NOT_LIKE => $main_editor,
                    FilterConditionOperator::IS_BLANK => null,
                    FilterConditionOperator::IS_NOT_BLANK => null
                )
            );
            
            $main_editor = new TextEdit('tag_edit');
            
            $filterBuilder->addColumn(
                $columns['tag'],
                array(
                    FilterConditionOperator::EQUALS => $main_editor,
                    FilterConditionOperator::DOES_NOT_EQUAL => $main_editor,
                    FilterConditionOperator::IS_GREATER_THAN => $main_editor,
                    FilterConditionOperator::IS_GREATER_THAN_OR_EQUAL_TO => $main_editor,
                    FilterConditionOperator::IS_LESS_THAN => $main_editor,
                    FilterConditionOperator::IS_LESS_THAN_OR_EQUAL_TO => $main_editor,
                    FilterConditionOperator::IS_BETWEEN => $main_editor,
                    FilterConditionOperator::IS_NOT_BETWEEN => $main_editor,
                    FilterConditionOperator::CONTAINS => $main_editor,
                    FilterConditionOperator::DOES_NOT_CONTAIN => $main_editor,
                    FilterConditionOperator::BEGINS_WITH => $main_editor,
                    FilterConditionOperator::ENDS_WITH => $main_editor,
                    FilterConditionOperator::IS_LIKE => $main_editor,
                    FilterConditionOperator::IS_NOT_LIKE => $main_editor,
                    FilterConditionOperator::IS_BLANK => null,
                    FilterConditionOperator::IS_NOT_BLANK => null
                )
            );
            
            $main_editor = new TextEdit('row_key_edit');
            
            $filterBuilder->addColumn(
                $columns['row_key'],
                array(
                    FilterConditionOperator::EQUALS => $main_editor,
                    FilterConditionOperator::DOES_NOT_EQUAL => $main_editor,
                    FilterConditionOperator::IS_GREATER_THAN => $main_editor,
                    FilterConditionOperator::IS_GREATER_THAN_OR_EQUAL_TO => $main_editor,
                    FilterConditionOperator::IS_LESS_THAN => $main_editor,
                    FilterConditionOperator::IS_LESS_THAN_OR_EQUAL_TO => $main_editor,
                    FilterConditionOperator::IS_BETWEEN => $main_editor,
                    FilterConditionOperator::IS_NOT_BETWEEN => $main_editor,
                    FilterConditionOperator::CONTAINS => $main_editor,
                    FilterConditionOperator::DOES_NOT_CONTAIN => $main_editor,
                    FilterConditionOperator::BEGINS_WITH => $main_editor,
                    FilterConditionOperator::ENDS_WITH => $main_editor,
                    FilterConditionOperator::IS_LIKE => $main_editor,
                    FilterConditionOperator::IS_NOT_LIKE => $main_editor,
                    FilterConditionOperator::IS_BLANK => null,
                    FilterConditionOperator::IS_NOT_BLANK => null
                )
            );
            
            $main_editor = new TextEdit('row_value_edit');
            
            $filterBuilder->addColumn(
                $columns['row_value'],
                array(
                    FilterConditionOperator::EQUALS => $main_editor,
                    FilterConditionOperator::DOES_NOT_EQUAL => $main_editor,
                    FilterConditionOperator::IS_GREATER_THAN => $main_editor,
                    FilterConditionOperator::IS_GREATER_THAN_OR_EQUAL_TO => $main_editor,
                    FilterConditionOperator::IS_LESS_THAN => $main_editor,
                    FilterConditionOperator::IS_LESS_THAN_OR_EQUAL_TO => $main_editor,
                    FilterConditionOperator::IS_BETWEEN => $main_editor,
                    FilterConditionOperator::IS_NOT_BETWEEN => $main_editor,
                    FilterConditionOperator::CONTAINS => $main_editor,
                    FilterConditionOperator::DOES_NOT_CONTAIN => $main_editor,
                    FilterConditionOperator::BEGINS_WITH => $main_editor,
                    FilterConditionOperator::ENDS_WITH => $main_editor,
                    FilterConditionOperator::IS_LIKE => $main_editor,
                    FilterConditionOperator::IS_NOT_LIKE => $main_editor,
                    FilterConditionOperator::IS_BLANK => null,
                    FilterConditionOperator::IS_NOT_BLANK => null
                )
            );
            
            $main_editor = new TextEdit('uom_edit');
            
            $filterBuilder->addColumn(
                $columns['uom'],
                array(
                    FilterConditionOperator::EQUALS => $main_editor,
                    FilterConditionOperator::DOES_NOT_EQUAL => $main_editor,
                    FilterConditionOperator::IS_GREATER_THAN => $main_editor,
                    FilterConditionOperator::IS_GREATER_THAN_OR_EQUAL_TO => $main_editor,
                    FilterConditionOperator::IS_LESS_THAN => $main_editor,
                    FilterConditionOperator::IS_LESS_THAN_OR_EQUAL_TO => $main_editor,
                    FilterConditionOperator::IS_BETWEEN => $main_editor,
                    FilterConditionOperator::IS_NOT_BETWEEN => $main_editor,
                    FilterConditionOperator::CONTAINS => $main_editor,
                    FilterConditionOperator::DOES_NOT_CONTAIN => $main_editor,
                    FilterConditionOperator::BEGINS_WITH => $main_editor,
                    FilterConditionOperator::ENDS_WITH => $main_editor,
                    FilterConditionOperator::IS_LIKE => $main_editor,
                    FilterConditionOperator::IS_NOT_LIKE => $main_editor,
                    FilterConditionOperator::IS_BLANK => null,
                    FilterConditionOperator::IS_NOT_BLANK => null
                )
            );
            
            $main_editor = new TextEdit('odc_edit');
            
            $filterBuilder->addColumn(
                $columns['odc'],
                array(
                    FilterConditionOperator::EQUALS => $main_editor,
                    FilterConditionOperator::DOES_NOT_EQUAL => $main_editor,
                    FilterConditionOperator::IS_GREATER_THAN => $main_editor,
                    FilterConditionOperator::IS_GREATER_THAN_OR_EQUAL_TO => $main_editor,
                    FilterConditionOperator::IS_LESS_THAN => $main_editor,
                    FilterConditionOperator::IS_LESS_THAN_OR_EQUAL_TO => $main_editor,
                    FilterConditionOperator::IS_BETWEEN => $main_editor,
                    FilterConditionOperator::IS_NOT_BETWEEN => $main_editor,
                    FilterConditionOperator::IS_BLANK => null,
                    FilterConditionOperator::IS_NOT_BLANK => null
                )
            );
        }
    
        protected function AddOperationsColumns(Grid $grid)
        {
            $actions = $grid->getActions();
            $actions->setCaption($this->GetLocalizerCaptions()->GetMessageString('Actions'));
            $actions->setPosition(ActionList::POSITION_LEFT);
            
            if ($this->GetSecurityInfo()->HasViewGrant()) {
            
                $operation = new AjaxOperation(OPERATION_VIEW,
                    $this->GetLocalizerCaptions()->GetMessageString('View'),
                    $this->GetLocalizerCaptions()->GetMessageString('View'), $this->dataset,
                    $this->GetModalGridViewHandler(), $grid);
                $operation->setUseImage(true);
                $actions->addOperation($operation);
            }
            
            if ($this->GetSecurityInfo()->HasEditGrant())
            {
                $operation = new AjaxOperation(OPERATION_EDIT,
                    $this->GetLocalizerCaptions()->GetMessageString('Edit'),
                    $this->GetLocalizerCaptions()->GetMessageString('Edit'), $this->dataset,
                    $this->GetGridEditHandler(), $grid);
                $operation->setUseImage(true);
                $actions->addOperation($operation);
                $operation->OnShow->AddListener('ShowEditButtonHandler', $this);
            }
            
            if ($this->deleteOperationIsAllowed()) {
                $operation = new AjaxOperation(OPERATION_DELETE,
                    $this->GetLocalizerCaptions()->GetMessageString('Delete'),
                    $this->GetLocalizerCaptions()->GetMessageString('Delete'), $this->dataset,
                    $this->GetModalGridDeleteHandler(), $grid
                );
                $operation->setUseImage(true);
                $actions->addOperation($operation);
                $operation->OnShow->AddListener('ShowDeleteButtonHandler', $this);
            }
            
            
            if ($this->GetSecurityInfo()->HasAddGrant())
            {
                $operation = new AjaxOperation(OPERATION_COPY,
                    $this->GetLocalizerCaptions()->GetMessageString('Copy'),
                    $this->GetLocalizerCaptions()->GetMessageString('Copy'), $this->dataset,
                    $this->GetModalGridCopyHandler(), $grid);
                $operation->setUseImage(true);
                $actions->addOperation($operation);
            }
        }
    
        protected function AddFieldColumns(Grid $grid, $withDetails = true)
        {
            //
            // View column for note field
            //
            $column = new TextViewColumn('note', 'note', 'Note', $this->dataset);
            $column->SetOrderable(true);
            $column->setMinimalVisibility(ColumnVisibility::PHONE);
            $grid->AddViewColumn($column);
            //
            // View column for area field
            //
            $column = new TextViewColumn('area', 'area', 'Area', $this->dataset);
            $column->SetOrderable(true);
            $column->setMinimalVisibility(ColumnVisibility::PHONE);
            $grid->AddViewColumn($column);
            //
            // View column for fun_loc field
            //
            $column = new TextViewColumn('fun_loc', 'fun_loc', 'Fun Loc', $this->dataset);
            $column->SetOrderable(true);
            $column->setMinimalVisibility(ColumnVisibility::PHONE);
            $grid->AddViewColumn($column);
            //
            // View column for tag field
            //
            $column = new TextViewColumn('tag', 'tag', 'Cod. Ponteggio', $this->dataset);
            $column->SetOrderable(false);
            $column->setMinimalVisibility(ColumnVisibility::PHONE);
            $grid->AddViewColumn($column);
            //
            // View column for row_key field
            //
            $column = new TextViewColumn('row_key', 'row_key', 'Voce Prezziario', $this->dataset);
            $column->SetOrderable(false);
            $column->setMinimalVisibility(ColumnVisibility::PHONE);
            $grid->AddViewColumn($column);
            //
            // View column for row_value field
            //
            $column = new TextViewColumn('row_value', 'row_value', 'Valore', $this->dataset);
            $column->SetOrderable(false);
            $column->setMinimalVisibility(ColumnVisibility::PHONE);
            $grid->AddViewColumn($column);
            //
            // View column for uom field
            //
            $column = new TextViewColumn('uom', 'uom', 'UM', $this->dataset);
            $column->SetOrderable(false);
            $column->setMinimalVisibility(ColumnVisibility::PHONE);
            $grid->AddViewColumn($column);
            //
            // View column for odc field
            //
            $column = new NumberViewColumn('odc', 'odc', 'OdC', $this->dataset);
            $column->SetOrderable(true);
            $column->setNumberAfterDecimal(0);
            $column->setThousandsSeparator(',');
            $column->setDecimalSeparator('');
            $column->setMinimalVisibility(ColumnVisibility::PHONE);
            $grid->AddViewColumn($column);
        }
    
        protected function AddSingleRecordViewColumns(Grid $grid)
        {
            //
            // View column for note field
            //
            $column = new TextViewColumn('note', 'note', 'Note', $this->dataset);
            $column->SetOrderable(true);
            $grid->AddSingleRecordViewColumn($column);
            
            //
            // View column for area field
            //
            $column = new TextViewColumn('area', 'area', 'Area', $this->dataset);
            $column->SetOrderable(true);
            $grid->AddSingleRecordViewColumn($column);
            
            //
            // View column for fun_loc field
            //
            $column = new TextViewColumn('fun_loc', 'fun_loc', 'Fun Loc', $this->dataset);
            $column->SetOrderable(true);
            $grid->AddSingleRecordViewColumn($column);
            
            //
            // View column for tag field
            //
            $column = new TextViewColumn('tag', 'tag', 'Cod. Ponteggio', $this->dataset);
            $column->SetOrderable(false);
            $grid->AddSingleRecordViewColumn($column);
            
            //
            // View column for row_key field
            //
            $column = new TextViewColumn('row_key', 'row_key', 'Voce Prezziario', $this->dataset);
            $column->SetOrderable(false);
            $grid->AddSingleRecordViewColumn($column);
            
            //
            // View column for row_value field
            //
            $column = new TextViewColumn('row_value', 'row_value', 'Valore', $this->dataset);
            $column->SetOrderable(false);
            $grid->AddSingleRecordViewColumn($column);
            
            //
            // View column for uom field
            //
            $column = new TextViewColumn('uom', 'uom', 'UM', $this->dataset);
            $column->SetOrderable(false);
            $grid->AddSingleRecordViewColumn($column);
            
            //
            // View column for odc field
            //
            $column = new NumberViewColumn('odc', 'odc', 'OdC', $this->dataset);
            $column->SetOrderable(true);
            $column->setNumberAfterDecimal(0);
            $column->setThousandsSeparator(',');
            $column->setDecimalSeparator('');
            $grid->AddSingleRecordViewColumn($column);
        }
    
        protected function AddEditColumns(Grid $grid)
        {

        }
    
        protected function AddMultiEditColumns(Grid $grid)
        {
 
        }
    
        protected function AddToggleEditColumns(Grid $grid)
        {
    
        }
    
        protected function AddInsertColumns(Grid $grid)
        {
   
            $grid->SetShowAddButton(true && $this->GetSecurityInfo()->HasAddGrant());
        }
    
        private function AddMultiUploadColumn(Grid $grid)
        {
    
        }
    
        protected function AddPrintColumns(Grid $grid)
        {
            //
            // View column for note field
            //
            $column = new TextViewColumn('note', 'note', 'Note', $this->dataset);
            $column->SetOrderable(true);
            $grid->AddPrintColumn($column);
            
            //
            // View column for area field
            //
            $column = new TextViewColumn('area', 'area', 'Area', $this->dataset);
            $column->SetOrderable(true);
            $grid->AddPrintColumn($column);
            
            //
            // View column for fun_loc field
            //
            $column = new TextViewColumn('fun_loc', 'fun_loc', 'Fun Loc', $this->dataset);
            $column->SetOrderable(true);
            $grid->AddPrintColumn($column);
            
            //
            // View column for tag field
            //
            $column = new TextViewColumn('tag', 'tag', 'Cod. Ponteggio', $this->dataset);
            $column->SetOrderable(false);
            $grid->AddPrintColumn($column);
            
            //
            // View column for row_key field
            //
            $column = new TextViewColumn('row_key', 'row_key', 'Voce Prezziario', $this->dataset);
            $column->SetOrderable(false);
            $grid->AddPrintColumn($column);
            
            //
            // View column for row_value field
            //
            $column = new TextViewColumn('row_value', 'row_value', 'Valore', $this->dataset);
            $column->SetOrderable(false);
            $grid->AddPrintColumn($column);
            
            //
            // View column for uom field
            //
            $column = new TextViewColumn('uom', 'uom', 'UM', $this->dataset);
            $column->SetOrderable(false);
            $grid->AddPrintColumn($column);
            
            //
            // View column for odc field
            //
            $column = new NumberViewColumn('odc', 'odc', 'OdC', $this->dataset);
            $column->SetOrderable(true);
            $column->setNumberAfterDecimal(0);
            $column->setThousandsSeparator(',');
            $column->setDecimalSeparator('');
            $grid->AddPrintColumn($column);
        }
    
        protected function AddExportColumns(Grid $grid)
        {
            //
            // View column for note field
            //
            $column = new TextViewColumn('note', 'note', 'Note', $this->dataset);
            $column->SetOrderable(true);
            $grid->AddExportColumn($column);
            
            //
            // View column for area field
            //
            $column = new TextViewColumn('area', 'area', 'Area', $this->dataset);
            $column->SetOrderable(true);
            $grid->AddExportColumn($column);
            
            //
            // View column for fun_loc field
            //
            $column = new TextViewColumn('fun_loc', 'fun_loc', 'Fun Loc', $this->dataset);
            $column->SetOrderable(true);
            $grid->AddExportColumn($column);
            
            //
            // View column for tag field
            //
            $column = new TextViewColumn('tag', 'tag', 'Cod. Ponteggio', $this->dataset);
            $column->SetOrderable(false);
            $grid->AddExportColumn($column);
            
            //
            // View column for row_key field
            //
            $column = new TextViewColumn('row_key', 'row_key', 'Voce Prezziario', $this->dataset);
            $column->SetOrderable(false);
            $grid->AddExportColumn($column);
            
            //
            // View column for row_value field
            //
            $column = new TextViewColumn('row_value', 'row_value', 'Valore', $this->dataset);
            $column->SetOrderable(false);
            $grid->AddExportColumn($column);
            
            //
            // View column for uom field
            //
            $column = new TextViewColumn('uom', 'uom', 'UM', $this->dataset);
            $column->SetOrderable(false);
            $grid->AddExportColumn($column);
            
            //
            // View column for odc field
            //
            $column = new NumberViewColumn('odc', 'odc', 'OdC', $this->dataset);
            $column->SetOrderable(true);
            $column->setNumberAfterDecimal(0);
            $column->setThousandsSeparator(',');
            $column->setDecimalSeparator('');
            $grid->AddExportColumn($column);
        }
    
        private function AddCompareColumns(Grid $grid)
        {
            //
            // View column for note field
            //
            $column = new TextViewColumn('note', 'note', 'Note', $this->dataset);
            $column->SetOrderable(true);
            $grid->AddCompareColumn($column);
            
            //
            // View column for area field
            //
            $column = new TextViewColumn('area', 'area', 'Area', $this->dataset);
            $column->SetOrderable(true);
            $grid->AddCompareColumn($column);
            
            //
            // View column for fun_loc field
            //
            $column = new TextViewColumn('fun_loc', 'fun_loc', 'Fun Loc', $this->dataset);
            $column->SetOrderable(true);
            $grid->AddCompareColumn($column);
            
            //
            // View column for tag field
            //
            $column = new TextViewColumn('tag', 'tag', 'Cod. Ponteggio', $this->dataset);
            $column->SetOrderable(false);
            $grid->AddCompareColumn($column);
            
            //
            // View column for row_key field
            //
            $column = new TextViewColumn('row_key', 'row_key', 'Voce Prezziario', $this->dataset);
            $column->SetOrderable(false);
            $grid->AddCompareColumn($column);
            
            //
            // View column for row_value field
            //
            $column = new TextViewColumn('row_value', 'row_value', 'Valore', $this->dataset);
            $column->SetOrderable(false);
            $grid->AddCompareColumn($column);
            
            //
            // View column for uom field
            //
            $column = new TextViewColumn('uom', 'uom', 'UM', $this->dataset);
            $column->SetOrderable(false);
            $grid->AddCompareColumn($column);
            
            //
            // View column for odc field
            //
            $column = new NumberViewColumn('odc', 'odc', 'OdC', $this->dataset);
            $column->SetOrderable(true);
            $column->setNumberAfterDecimal(0);
            $column->setThousandsSeparator(',');
            $column->setDecimalSeparator('');
            $grid->AddCompareColumn($column);
        }
    
        private function AddCompareHeaderColumns(Grid $grid)
        {
    
        }
    
        public function GetPageDirection()
        {
            return null;
        }
    
        public function isFilterConditionRequired()
        {
            return false;
        }
    
        protected function ApplyCommonColumnEditProperties(CustomEditColumn $column)
        {
            $column->SetDisplaySetToNullCheckBox(false);
            $column->SetDisplaySetToDefaultCheckBox(false);
    		$column->SetVariableContainer($this->GetColumnVariableContainer());
        }
    
        function GetCustomClientScript()
        {
            return ;
        }
        
        function GetOnPageLoadedClientScript()
        {
            return ;
        }
        
        public function GetEnableModalGridInsert() { return true; }
        public function GetEnableModalSingleRecordView() { return true; }
        
        public function GetEnableModalGridCopy() { return true; }
    
        protected function CreateGrid()
        {
            $result = new Grid($this, $this->dataset);
            if ($this->GetSecurityInfo()->HasDeleteGrant())
               $result->SetAllowDeleteSelected(true);
            else
               $result->SetAllowDeleteSelected(false);   
            
            ApplyCommonPageSettings($this, $result);
            
            $result->SetUseImagesForActions(true);
            $defaultSortedColumns = array();
            $defaultSortedColumns[] = new SortColumn('id', 'ASC');
            $result->setDefaultOrdering($defaultSortedColumns);
            $result->SetUseFixedHeader(true);
            $result->SetShowLineNumbers(false);
            $result->SetShowKeyColumnsImagesInHeader(false);
            $result->SetViewMode(ViewMode::TABLE);
            $result->setEnableRuntimeCustomization(true);
            $result->setAllowCompare(true);
            $this->AddCompareHeaderColumns($result);
            $this->AddCompareColumns($result);
            $result->setMultiEditAllowed($this->GetSecurityInfo()->HasEditGrant() && true);
            $result->setIncludeAllFieldsForMultiEditByDefault(false);
            $result->setUseModalMultiEdit(true);
            $result->setTableBordered(true);
            $result->setTableCondensed(false);
            $result->setReloadPageAfterAjaxOperation(true);
            
            $result->SetHighlightRowAtHover(true);
            $result->SetWidth('800px');
            $this->AddOperationsColumns($result);
            $this->AddFieldColumns($result);
            $this->AddSingleRecordViewColumns($result);
            $this->AddEditColumns($result);
            $this->AddMultiEditColumns($result);
            $this->AddToggleEditColumns($result);
            $this->AddInsertColumns($result);
            $this->AddPrintColumns($result);
            $this->AddExportColumns($result);
            $this->AddMultiUploadColumn($result);
    
    
            $this->SetShowPageList(true);
            $this->SetShowTopPageNavigator(false);
            $this->SetShowBottomPageNavigator(true);
            $this->setAllowedActions(array('view', 'insert', 'copy', 'edit', 'multi-edit', 'delete', 'multi-delete'));
            $this->setPrintListAvailable(true);
            $this->setPrintListRecordAvailable(false);
            $this->setPrintOneRecordAvailable(true);
            $this->setAllowPrintSelectedRecords(true);
            $this->setExportListAvailable(array('pdf', 'excel', 'word', 'xml', 'csv'));
            $this->setExportSelectedRecordsAvailable(array('pdf', 'excel', 'word', 'xml', 'csv'));
            $this->setExportListRecordAvailable(array());
            $this->setExportOneRecordAvailable(array('pdf', 'excel', 'word', 'xml', 'csv'));
    
            return $result;
        }
     
        protected function setClientSideEvents(Grid $grid) {
    
        }
    
        protected function doRegisterHandlers() {
            
            
        }
       
        protected function doCustomRenderColumn($fieldName, $fieldData, $rowData, &$customText, &$handled)
        { 
            if($rowData["row_value"]==='0'){
                   // $customText = '~';
                   // $handled = true;
            }
        }
    
        protected function doCustomRenderPrintColumn($fieldName, $fieldData, $rowData, &$customText, &$handled)
        { 
    
        }
    
        protected function doCustomRenderExportColumn($exportType, $fieldName, $fieldData, $rowData, &$customText, &$handled)
        { 
    
        }
    
        protected function doCustomDrawRow($rowData, &$cellFontColor, &$cellFontSize, &$cellBgColor, &$cellItalicAttr, &$cellBoldAttr)
        {
    
        }
    
        protected function doExtendedCustomDrawRow($rowData, &$rowCellStyles, &$rowStyles, &$rowClasses, &$cellClasses)
        {
    
        }
    
        protected function doCustomRenderTotal($totalValue, $aggregate, $columnName, &$customText, &$handled)
        {
    
        }
    
        protected function doCustomDefaultValues(&$values, &$handled) 
        {
    
        }
    
        protected function doCustomCompareColumn($columnName, $valueA, $valueB, &$result)
        {
    
        }
    
        protected function doBeforeInsertRecord($page, &$rowData, $tableName, &$cancel, &$message, &$messageDisplayTime)
        {
    
        }
    
        protected function doBeforeUpdateRecord($page, $oldRowData, &$rowData, $tableName, &$cancel, &$message, &$messageDisplayTime)
        {
    
        }
    
        protected function doBeforeDeleteRecord($page, &$rowData, $tableName, &$cancel, &$message, &$messageDisplayTime)
        {
    
        }
    
        protected function doAfterInsertRecord($page, $rowData, $tableName, &$success, &$message, &$messageDisplayTime)
        {
    
        }
    
        protected function doAfterUpdateRecord($page, $oldRowData, $rowData, $tableName, &$success, &$message, &$messageDisplayTime)
        {
    
        }
    
        protected function doAfterDeleteRecord($page, $rowData, $tableName, &$success, &$message, &$messageDisplayTime)
        {
    
        }
    
        protected function doCustomHTMLHeader($page, &$customHtmlHeaderText)
        { 
    
        }
    
        protected function doGetCustomTemplate($type, $part, $mode, &$result, &$params)
        {
    
        }
    
        protected function doGetCustomExportOptions(Page $page, $exportType, $rowData, &$options)
        {
    
        }
    
        protected function doFileUpload($fieldName, $rowData, &$result, &$accept, $originalFileName, $originalFileExtension, $fileSize, $tempFileName)
        {
    
        }
    
        protected function doPrepareChart(Chart $chart)
        {
    
        }
    
        protected function doPrepareColumnFilter(ColumnFilter $columnFilter)
        {
    
        }
    
        protected function doPrepareFilterBuilder(FilterBuilder $filterBuilder, FixedKeysArray $columns)
        {
    
        }
    
        protected function doGetSelectionFilters(FixedKeysArray $columns, &$result)
        {
    
        }
    
        protected function doGetCustomFormLayout($mode, FixedKeysArray $columns, FormLayout $layout)
        {
    
        }
    
        protected function doGetCustomColumnGroup(FixedKeysArray $columns, ViewColumnGroup $columnGroup)
        {
    
        }
    
        protected function doPageLoaded()
        {
    
        }
    
        protected function doCalculateFields($rowData, $fieldName, &$value)
        {
    
        }
    
        protected function doGetCustomRecordPermissions(Page $page, &$usingCondition, $rowData, &$allowEdit, &$allowDelete, &$mergeWithDefault, &$handled)
        {
    
        }
    
        protected function doAddEnvironmentVariables(Page $page, &$variables)
        {
    
        }
    
    }
    
    // OnBeforePageExecute event handler
    
    
    
    class tr_pricelist_reportPage extends Page
    {
        protected function DoBeforeCreate()
        {
            $this->SetTitle('Generazione Report Volumetrie');
            $this->SetMenuLabel('Volumetrie');
    
            $this->dataset = new TableDataset(
                PgConnectionFactory::getInstance(),
                GetConnectionOptions(),
                '"tr"."pricelist_report"');
            $this->dataset->addFields(
                array(
                    new IntegerField('id', true, true, true),
                    new IntegerField('maint_event_id'),
                    new DateField('date_start'),
                    new DateField('date_end'),
                    new StringField('note'),
                    new StringField('contractor'),
                    new BooleanField('include_bdgt'),
                    new StringField('eq_section'),
                    new BooleanField('closed'),
                    new StringField('odc'),
                    new BooleanField('only_scf_closed'),
                    new StringField('temp_eq_section'),
                    new IntegerField('single_scf')
                )
            );
            $this->dataset->AddLookupField('maint_event_id', 'x.maintenance_events', new IntegerField('id'), new StringField('event_name', false, false, false, false, 'LA1', 'LT1'), 'LT1');
            $this->dataset->AddLookupField('contractor', 'x.contractor', new StringField('scaffolding_prefix'), new StringField('contractor', false, false, false, false, 'LA2', 'LT2'), 'LT2');
            $this->dataset->AddLookupField('single_scf', 'scf.scaffolding', new IntegerField('id'), new StringField('auto_tag', false, false, false, false, 'LA3', 'LT3'), 'LT3');
        }
    
        protected function DoPrepare() {
            $user_role = end(explode('_', $_SESSION["role_to_set"]));
            
            /*===================================================
            COLUMN HIDING LOGIC BASED ON ROLE
            ===================================================*/
            $sql = "SELECT get_hidden_cols('".$user_role."', 'pricelist_report');"; 
            $this->GetConnection()->ExecQueryToArray(sprintf($sql), $hidden_cols);
            
            
            if (!empty($hidden_cols) && isset($hidden_cols[0]['get_hidden_cols'])) {
                // Remove curly braces from the PostgreSQL array result
                $cleanString = str_replace(['{', '}'], '', $hidden_cols[0]['get_hidden_cols']);
                $cleanString = str_replace('"', '', $cleanString);
                $hiddenColumnsArray = explode(',', $cleanString);
                // Loop through each hidden column and set its visibility to false
                foreach ($hiddenColumnsArray as $colName) {
                    $colName = trim($colName); // Ensure clean column name
                    $column = $this->GetGrid()->getViewColumn($colName);
                    if ($column) {
                        $column->setVisible(false);
                    }
                    $column = $this->GetGrid()->getEditColumn($colName);
                    if ($column) {
                        $column->SetReadOnly(true);
                        $column->setVisible(false);
                    }
                    $column = $this->GetGrid()->getInsertColumn($colName);
                    if ($column) {
                        $column->SetReadOnly(true);
                        $column->setVisible(false);
                    }
                     
                }
            }
            /*===================================================
            COLUMN NO EDIT LOGIC BASED ON ROLE
            ===================================================*/
            $sql = "SELECT get_readonly_cols('".$user_role."', 'pricelist_report');"; 
            $this->GetConnection()->ExecQueryToArray(sprintf($sql), $readonly_cols);
            
            
            if (!empty($readonly_cols) && isset($readonly_cols[0]['get_readonly_cols'])) {
                // Remove curly braces from the PostgreSQL array result
                $cleanString = str_replace(['{', '}'], '', $readonly_cols[0]['get_readonly_cols']);
                $cleanString = str_replace('"', '', $cleanString);
                $readonlyColumnsArray = explode(',', $cleanString);
                // Loop through each hidden column and set its visibility to false
                
                foreach ($readonlyColumnsArray as $colName) {
                    $colName = trim($colName); // Ensure clean column name
                    $column = $this->GetGrid()->getEditColumn($colName);
                    if ($column) {
                        $column->SetReadOnly(true);
                        $column->setVisible(false);
                    }
                }
            }
            
            /*===================================================
            COLUMN NO INSERT LOGIC BASED ON ROLE 
            ===================================================*/
            $sql = "SELECT get_noinsert_cols('".$user_role."', 'pricelist_report');"; 
            $this->GetConnection()->ExecQueryToArray(sprintf($sql), $no_insert_cols);
            
            
            if (!empty($no_insert_cols) && isset($no_insert_cols[0]['get_noinsert_cols'])) {
                // Remove curly braces from the PostgreSQL array result
                $cleanString = str_replace(['{', '}'], '', $no_insert_cols[0]['get_noinsert_cols']);
                $cleanString = str_replace('"', '', $cleanString);
                $noinsertColumnsArray = explode(',', $cleanString);
                // Loop through each hidden column and set its visibility to false
                foreach ($noinsertColumnsArray as $colName) {
                    $colName = trim($colName); // Ensure clean column name
                    $column = $this->GetGrid()->getInsertColumn($colName);
                    if ($column) {
                        $column->SetReadOnly(true);
                    }
                }
	    }




	    
	    if (GetApplication()->IsGETValueSet('id') && GetApplication()->IsGETValueSet('toggle_closed')) {
                $id = intval(GetApplication()->GetGETValue('id'));
                $closedValue = GetApplication()->GetGETValue('toggle_closed') === '1';

                // Usa ExecSQL come nel tuo esempio
                if ($closedValue) {
                    // Chiudi il report
                    $sql = "UPDATE tr.pricelist_report
                            SET closed = TRUE
                            WHERE id = $id";
                } else {
                    // Riapri il report
                    $sql = "UPDATE tr.pricelist_report
                            SET closed = FALSE
                            WHERE id = $id";
                }

                $this->GetConnection()->ExecSQL($sql);

                // Redirect pulito (rimuovi i parametri dall'URL)
                $params = $_GET;
                unset($params['id']);
                unset($params['toggle_closed']);

                $cleanUrl = $_SERVER['PHP_SELF'];
                if (!empty($params)) {
                    $cleanUrl .= '?' . http_build_query($params);
                }

                header("Location: $cleanUrl");
                exit;
            }
        }
    
        protected function CreatePageNavigator()
        {
            $result = new CompositePageNavigator($this);
            
            $partitionNavigator = new PageNavigator('pnav', $this, $this->dataset);
            $partitionNavigator->SetRowsPerPage(20);
            $result->AddPageNavigator($partitionNavigator);
            
            return $result;
        }
    
        protected function CreateRssGenerator()
        {
            return null;
        }
    
        protected function setupCharts()
        {
    
        }
    
        protected function getFiltersColumns()
        {
            return array(
                new FilterColumn($this->dataset, 'id', 'id', 'Id'),
                new FilterColumn($this->dataset, 'maint_event_id', 'LA1', 'Evento di manutenzione'),
                new FilterColumn($this->dataset, 'contractor', 'LA2', 'Contrattista'),
                new FilterColumn($this->dataset, 'date_start', 'date_start', 'Data Iniziale'),
                new FilterColumn($this->dataset, 'date_end', 'date_end', 'Data Finale'),
                new FilterColumn($this->dataset, 'include_bdgt', 'include_bdgt', 'Includi Stime Budgettarie'),
                new FilterColumn($this->dataset, 'eq_section', 'eq_section', 'Area Impianto'),
                new FilterColumn($this->dataset, 'odc', 'odc', 'ODC'),
                new FilterColumn($this->dataset, 'single_scf', 'LA3', 'Ponteggio singolo'),
                new FilterColumn($this->dataset, 'only_scf_closed', 'only_scf_closed', 'Solo Ponteggi smontati'),
                new FilterColumn($this->dataset, 'note', 'note', 'Note Report'),
                new FilterColumn($this->dataset, 'closed', 'closed', 'Report'),
                new FilterColumn($this->dataset, 'temp_eq_section', 'temp_eq_section', 'Temp Eq Section')
            );
        }
    
        protected function setupQuickFilter(QuickFilter $quickFilter, FixedKeysArray $columns)
        {
            $quickFilter
                ->addColumn($columns['id'])
                ->addColumn($columns['maint_event_id'])
                ->addColumn($columns['contractor'])
                ->addColumn($columns['date_start'])
                ->addColumn($columns['date_end'])
                ->addColumn($columns['eq_section'])
                ->addColumn($columns['odc'])
                ->addColumn($columns['single_scf'])
                ->addColumn($columns['only_scf_closed'])
                ->addColumn($columns['note'])
                ->addColumn($columns['closed']);
        }
    
        protected function setupColumnFilter(ColumnFilter $columnFilter)
        {
            $columnFilter
                ->setOptionsFor('maint_event_id')
                ->setOptionsFor('contractor')
                ->setOptionsFor('date_start')
                ->setOptionsFor('date_end')
                ->setOptionsFor('single_scf')
                ->setOptionsFor('only_scf_closed')
                ->setOptionsFor('closed');
        }
    
        protected function setupFilterBuilder(FilterBuilder $filterBuilder, FixedKeysArray $columns)
        {
            $main_editor = new TextEdit('id_edit');
            
            $filterBuilder->addColumn(
                $columns['id'],
                array(
                    FilterConditionOperator::EQUALS => $main_editor,
                    FilterConditionOperator::DOES_NOT_EQUAL => $main_editor,
                    FilterConditionOperator::IS_GREATER_THAN => $main_editor,
                    FilterConditionOperator::IS_GREATER_THAN_OR_EQUAL_TO => $main_editor,
                    FilterConditionOperator::IS_LESS_THAN => $main_editor,
                    FilterConditionOperator::IS_LESS_THAN_OR_EQUAL_TO => $main_editor,
                    FilterConditionOperator::IS_BETWEEN => $main_editor,
                    FilterConditionOperator::IS_NOT_BETWEEN => $main_editor,
                    FilterConditionOperator::IS_BLANK => null,
                    FilterConditionOperator::IS_NOT_BLANK => null
                )
            );
            
            $main_editor = new DynamicCombobox('maint_event_id_edit', $this->CreateLinkBuilder());
            $main_editor->setAllowClear(true);
            $main_editor->setMinimumInputLength(0);
            $main_editor->SetAllowNullValue(false);
            $main_editor->SetHandlerName('filter_builder_tr_pricelist_report_maint_event_id_search');
            
            $multi_value_select_editor = new RemoteMultiValueSelect('maint_event_id', $this->CreateLinkBuilder());
            $multi_value_select_editor->SetHandlerName('filter_builder_tr_pricelist_report_maint_event_id_search');
            
            $filterBuilder->addColumn(
                $columns['maint_event_id'],
                array(
                    FilterConditionOperator::EQUALS => $main_editor,
                    FilterConditionOperator::DOES_NOT_EQUAL => $main_editor,
                    FilterConditionOperator::IS_GREATER_THAN => $main_editor,
                    FilterConditionOperator::IS_GREATER_THAN_OR_EQUAL_TO => $main_editor,
                    FilterConditionOperator::IS_LESS_THAN => $main_editor,
                    FilterConditionOperator::IS_LESS_THAN_OR_EQUAL_TO => $main_editor,
                    FilterConditionOperator::IS_BETWEEN => $main_editor,
                    FilterConditionOperator::IS_NOT_BETWEEN => $main_editor,
                    FilterConditionOperator::IN => $multi_value_select_editor,
                    FilterConditionOperator::NOT_IN => $multi_value_select_editor,
                    FilterConditionOperator::IS_BLANK => null,
                    FilterConditionOperator::IS_NOT_BLANK => null
                )
            );
            
            $main_editor = new DynamicCombobox('contractor_edit', $this->CreateLinkBuilder());
            $main_editor->setAllowClear(true);
            $main_editor->setMinimumInputLength(0);
            $main_editor->SetAllowNullValue(false);
            $main_editor->SetHandlerName('filter_builder_tr_pricelist_report_contractor_search');
            
            $multi_value_select_editor = new RemoteMultiValueSelect('contractor', $this->CreateLinkBuilder());
            $multi_value_select_editor->SetHandlerName('filter_builder_tr_pricelist_report_contractor_search');
            
            $text_editor = new TextEdit('contractor');
            
            $filterBuilder->addColumn(
                $columns['contractor'],
                array(
                    FilterConditionOperator::EQUALS => $main_editor,
                    FilterConditionOperator::DOES_NOT_EQUAL => $main_editor,
                    FilterConditionOperator::IS_GREATER_THAN => $main_editor,
                    FilterConditionOperator::IS_GREATER_THAN_OR_EQUAL_TO => $main_editor,
                    FilterConditionOperator::IS_LESS_THAN => $main_editor,
                    FilterConditionOperator::IS_LESS_THAN_OR_EQUAL_TO => $main_editor,
                    FilterConditionOperator::IS_BETWEEN => $main_editor,
                    FilterConditionOperator::IS_NOT_BETWEEN => $main_editor,
                    FilterConditionOperator::CONTAINS => $text_editor,
                    FilterConditionOperator::DOES_NOT_CONTAIN => $text_editor,
                    FilterConditionOperator::BEGINS_WITH => $text_editor,
                    FilterConditionOperator::ENDS_WITH => $text_editor,
                    FilterConditionOperator::IS_LIKE => $text_editor,
                    FilterConditionOperator::IS_NOT_LIKE => $text_editor,
                    FilterConditionOperator::IN => $multi_value_select_editor,
                    FilterConditionOperator::NOT_IN => $multi_value_select_editor,
                    FilterConditionOperator::IS_BLANK => null,
                    FilterConditionOperator::IS_NOT_BLANK => null
                )
            );
            
            $main_editor = new DateTimeEdit('date_start_edit', false, 'Y-m-d');
            
            $filterBuilder->addColumn(
                $columns['date_start'],
                array(
                    FilterConditionOperator::EQUALS => $main_editor,
                    FilterConditionOperator::DOES_NOT_EQUAL => $main_editor,
                    FilterConditionOperator::IS_GREATER_THAN => $main_editor,
                    FilterConditionOperator::IS_GREATER_THAN_OR_EQUAL_TO => $main_editor,
                    FilterConditionOperator::IS_LESS_THAN => $main_editor,
                    FilterConditionOperator::IS_LESS_THAN_OR_EQUAL_TO => $main_editor,
                    FilterConditionOperator::IS_BETWEEN => $main_editor,
                    FilterConditionOperator::IS_NOT_BETWEEN => $main_editor,
                    FilterConditionOperator::DATE_EQUALS => $main_editor,
                    FilterConditionOperator::DATE_DOES_NOT_EQUAL => $main_editor,
                    FilterConditionOperator::TODAY => null,
                    FilterConditionOperator::IS_BLANK => null,
                    FilterConditionOperator::IS_NOT_BLANK => null
                )
            );
            
            $main_editor = new DateTimeEdit('date_end_edit', false, 'Y-m-d');
            
            $filterBuilder->addColumn(
                $columns['date_end'],
                array(
                    FilterConditionOperator::EQUALS => $main_editor,
                    FilterConditionOperator::DOES_NOT_EQUAL => $main_editor,
                    FilterConditionOperator::IS_GREATER_THAN => $main_editor,
                    FilterConditionOperator::IS_GREATER_THAN_OR_EQUAL_TO => $main_editor,
                    FilterConditionOperator::IS_LESS_THAN => $main_editor,
                    FilterConditionOperator::IS_LESS_THAN_OR_EQUAL_TO => $main_editor,
                    FilterConditionOperator::IS_BETWEEN => $main_editor,
                    FilterConditionOperator::IS_NOT_BETWEEN => $main_editor,
                    FilterConditionOperator::DATE_EQUALS => $main_editor,
                    FilterConditionOperator::DATE_DOES_NOT_EQUAL => $main_editor,
                    FilterConditionOperator::TODAY => null,
                    FilterConditionOperator::IS_BLANK => null,
                    FilterConditionOperator::IS_NOT_BLANK => null
                )
            );
            
            $main_editor = new ComboBox('eq_section_edit', $this->GetLocalizerCaptions()->GetMessageString('PleaseSelect'));
            $main_editor->SetAllowNullValue(false);
            
            $multi_value_select_editor = new MultiValueSelect('eq_section');
            $multi_value_select_editor->setChoices($main_editor->getChoices());
            
            $text_editor = new TextEdit('eq_section');
            
            $filterBuilder->addColumn(
                $columns['eq_section'],
                array(
                    FilterConditionOperator::EQUALS => $main_editor,
                    FilterConditionOperator::DOES_NOT_EQUAL => $main_editor,
                    FilterConditionOperator::IS_GREATER_THAN => $main_editor,
                    FilterConditionOperator::IS_GREATER_THAN_OR_EQUAL_TO => $main_editor,
                    FilterConditionOperator::IS_LESS_THAN => $main_editor,
                    FilterConditionOperator::IS_LESS_THAN_OR_EQUAL_TO => $main_editor,
                    FilterConditionOperator::IS_BETWEEN => $main_editor,
                    FilterConditionOperator::IS_NOT_BETWEEN => $main_editor,
                    FilterConditionOperator::CONTAINS => $text_editor,
                    FilterConditionOperator::DOES_NOT_CONTAIN => $text_editor,
                    FilterConditionOperator::BEGINS_WITH => $text_editor,
                    FilterConditionOperator::ENDS_WITH => $text_editor,
                    FilterConditionOperator::IS_LIKE => $text_editor,
                    FilterConditionOperator::IS_NOT_LIKE => $text_editor,
                    FilterConditionOperator::IN => $multi_value_select_editor,
                    FilterConditionOperator::NOT_IN => $multi_value_select_editor,
                    FilterConditionOperator::IS_BLANK => null,
                    FilterConditionOperator::IS_NOT_BLANK => null
                )
            );
            
            $main_editor = new TextEdit('odc_edit');
            
            $filterBuilder->addColumn(
                $columns['odc'],
                array(
                    FilterConditionOperator::EQUALS => $main_editor,
                    FilterConditionOperator::DOES_NOT_EQUAL => $main_editor,
                    FilterConditionOperator::IS_GREATER_THAN => $main_editor,
                    FilterConditionOperator::IS_GREATER_THAN_OR_EQUAL_TO => $main_editor,
                    FilterConditionOperator::IS_LESS_THAN => $main_editor,
                    FilterConditionOperator::IS_LESS_THAN_OR_EQUAL_TO => $main_editor,
                    FilterConditionOperator::IS_BETWEEN => $main_editor,
                    FilterConditionOperator::IS_NOT_BETWEEN => $main_editor,
                    FilterConditionOperator::CONTAINS => $main_editor,
                    FilterConditionOperator::DOES_NOT_CONTAIN => $main_editor,
                    FilterConditionOperator::BEGINS_WITH => $main_editor,
                    FilterConditionOperator::ENDS_WITH => $main_editor,
                    FilterConditionOperator::IS_LIKE => $main_editor,
                    FilterConditionOperator::IS_NOT_LIKE => $main_editor,
                    FilterConditionOperator::IS_BLANK => null,
                    FilterConditionOperator::IS_NOT_BLANK => null
                )
            );

            $main_editor = new DynamicCombobox('single_scf_edit', $this->CreateLinkBuilder());
            $main_editor->setAllowClear(true);
            $main_editor->setMinimumInputLength(0);
            $main_editor->SetAllowNullValue(false);
            $main_editor->SetHandlerName('filter_builder_tr_pricelist_report_single_scf_search');
            
            $multi_value_select_editor = new RemoteMultiValueSelect('single_scf', $this->CreateLinkBuilder());
            $multi_value_select_editor->SetHandlerName('filter_builder_tr_pricelist_report_single_scf_search');
            
            $text_editor = new TextEdit('single_scf');
            
            $filterBuilder->addColumn(
                $columns['single_scf'],
                array(
                    FilterConditionOperator::EQUALS => $main_editor,
                    FilterConditionOperator::DOES_NOT_EQUAL => $main_editor,
                    FilterConditionOperator::IS_GREATER_THAN => $main_editor,
                    FilterConditionOperator::IS_GREATER_THAN_OR_EQUAL_TO => $main_editor,
                    FilterConditionOperator::IS_LESS_THAN => $main_editor,
                    FilterConditionOperator::IS_LESS_THAN_OR_EQUAL_TO => $main_editor,
                    FilterConditionOperator::IS_BETWEEN => $main_editor,
                    FilterConditionOperator::IS_NOT_BETWEEN => $main_editor,
                    FilterConditionOperator::CONTAINS => $text_editor,
                    FilterConditionOperator::DOES_NOT_CONTAIN => $text_editor,
                    FilterConditionOperator::BEGINS_WITH => $text_editor,
                    FilterConditionOperator::ENDS_WITH => $text_editor,
                    FilterConditionOperator::IS_LIKE => $text_editor,
                    FilterConditionOperator::IS_NOT_LIKE => $text_editor,
                    FilterConditionOperator::IN => $multi_value_select_editor,
                    FilterConditionOperator::NOT_IN => $multi_value_select_editor,
                    FilterConditionOperator::IS_BLANK => null,
                    FilterConditionOperator::IS_NOT_BLANK => null
                )
            );
            
            $main_editor = new ComboBox('only_scf_closed');
            $main_editor->SetAllowNullValue(false);
            $main_editor->addChoice(true, $this->GetLocalizerCaptions()->GetMessageString('True'));
            $main_editor->addChoice(false, $this->GetLocalizerCaptions()->GetMessageString('False'));
            
            $filterBuilder->addColumn(
                $columns['only_scf_closed'],
                array(
                    FilterConditionOperator::EQUALS => $main_editor,
                    FilterConditionOperator::DOES_NOT_EQUAL => $main_editor,
                    FilterConditionOperator::IS_BLANK => null,
                    FilterConditionOperator::IS_NOT_BLANK => null
                )
            );
            
            $main_editor = new TextEdit('note');
            
            $filterBuilder->addColumn(
                $columns['note'],
                array(
                    FilterConditionOperator::EQUALS => $main_editor,
                    FilterConditionOperator::DOES_NOT_EQUAL => $main_editor,
                    FilterConditionOperator::IS_GREATER_THAN => $main_editor,
                    FilterConditionOperator::IS_GREATER_THAN_OR_EQUAL_TO => $main_editor,
                    FilterConditionOperator::IS_LESS_THAN => $main_editor,
                    FilterConditionOperator::IS_LESS_THAN_OR_EQUAL_TO => $main_editor,
                    FilterConditionOperator::IS_BETWEEN => $main_editor,
                    FilterConditionOperator::IS_NOT_BETWEEN => $main_editor,
                    FilterConditionOperator::CONTAINS => $main_editor,
                    FilterConditionOperator::DOES_NOT_CONTAIN => $main_editor,
                    FilterConditionOperator::BEGINS_WITH => $main_editor,
                    FilterConditionOperator::ENDS_WITH => $main_editor,
                    FilterConditionOperator::IS_LIKE => $main_editor,
                    FilterConditionOperator::IS_NOT_LIKE => $main_editor,
                    FilterConditionOperator::IS_BLANK => null,
                    FilterConditionOperator::IS_NOT_BLANK => null
                )
            );
            
            $main_editor = new ComboBox('closed');
            $main_editor->SetAllowNullValue(false);
            $main_editor->addChoice(true, $this->GetLocalizerCaptions()->GetMessageString('True'));
            $main_editor->addChoice(false, $this->GetLocalizerCaptions()->GetMessageString('False'));
            
            $filterBuilder->addColumn(
                $columns['closed'],
                array(
                    FilterConditionOperator::EQUALS => $main_editor,
                    FilterConditionOperator::DOES_NOT_EQUAL => $main_editor,
                    FilterConditionOperator::IS_BLANK => null,
                    FilterConditionOperator::IS_NOT_BLANK => null
                )
            );
        }
    
        protected function AddOperationsColumns(Grid $grid)
        {
            $actions = $grid->getActions();
            $actions->setCaption($this->GetLocalizerCaptions()->GetMessageString('Actions'));
            $actions->setPosition(ActionList::POSITION_LEFT);
            
            if ($this->GetSecurityInfo()->HasViewGrant()) {
            
                $operation = new AjaxOperation(OPERATION_VIEW,
                    $this->GetLocalizerCaptions()->GetMessageString('View'),
                    $this->GetLocalizerCaptions()->GetMessageString('View'), $this->dataset,
                    $this->GetModalGridViewHandler(), $grid);
                $operation->setUseImage(true);
                $actions->addOperation($operation);
            }
            
            if ($this->GetSecurityInfo()->HasEditGrant())
            {
                $operation = new AjaxOperation(OPERATION_EDIT,
                    $this->GetLocalizerCaptions()->GetMessageString('Edit'),
                    $this->GetLocalizerCaptions()->GetMessageString('Edit'), $this->dataset,
                    $this->GetGridEditHandler(), $grid);
                $operation->setUseImage(true);
                $actions->addOperation($operation);
                $operation->OnShow->AddListener('ShowEditButtonHandler', $this);
            }
            
            if ($this->deleteOperationIsAllowed()) {
                $operation = new AjaxOperation(OPERATION_DELETE,
                    $this->GetLocalizerCaptions()->GetMessageString('Delete'),
                    $this->GetLocalizerCaptions()->GetMessageString('Delete'), $this->dataset,
                    $this->GetModalGridDeleteHandler(), $grid
                );
                $operation->setUseImage(true);
                $actions->addOperation($operation);
                $operation->OnShow->AddListener('ShowDeleteButtonHandler', $this);
            }
            
            
            if ($this->GetSecurityInfo()->HasAddGrant())
            {
                $operation = new AjaxOperation(OPERATION_COPY,
                    $this->GetLocalizerCaptions()->GetMessageString('Copy'),
                    $this->GetLocalizerCaptions()->GetMessageString('Copy'), $this->dataset,
                    $this->GetModalGridCopyHandler(), $grid);
                $operation->setUseImage(true);
                $actions->addOperation($operation);
            }
        }
    
        protected function AddFieldColumns(Grid $grid, $withDetails = true)
        {
            if (GetCurrentUserPermissionsForPage('tr.pricelist_report.tr.r_pricelist_ss')->HasViewGrant() && $withDetails)
            {
            //
            // View column for tr_pricelist_report_tr_r_pricelist_ss detail
            //
            $column = new DetailColumn(array('id'), 'tr.pricelist_report.tr.r_pricelist_ss', 'tr_pricelist_report_tr_r_pricelist_ss_handler', $this->dataset, 'Stati associati');
            $column->setMinimalVisibility(ColumnVisibility::PHONE);
            $grid->AddViewColumn($column);
            }
            
            if (GetCurrentUserPermissionsForPage('tr.pricelist_report.tr.pricelist_report_row')->HasViewGrant() && $withDetails)
            {
            //
            // View column for tr_pricelist_report_tr_pricelist_report_row detail
            //
            $column = new DetailColumn(array('id'), 'tr.pricelist_report.tr.pricelist_report_row', 'tr_pricelist_report_tr_pricelist_report_row_handler', $this->dataset, 'Contenuto');
            $column->setMinimalVisibility(ColumnVisibility::PHONE);
            $grid->AddViewColumn($column);
            }
            
            //
            // View column for id field
            //
            $column = new NumberViewColumn('id', 'id', 'Id', $this->dataset);
            $column->SetOrderable(true);
            $column->setNumberAfterDecimal(0);
            $column->setThousandsSeparator(',');
            $column->setDecimalSeparator('');
            $column->setMinimalVisibility(ColumnVisibility::PHONE);
            $grid->AddViewColumn($column);
            //
            // View column for event_name field
            //
            $column = new TextViewColumn('maint_event_id', 'LA1', 'Evento di manutenzione', $this->dataset);
            $column->SetOrderable(true);
            $column->setMinimalVisibility(ColumnVisibility::PHONE);
            $grid->AddViewColumn($column);
            //
            // View column for contractor field
            //
            $column = new TextViewColumn('contractor', 'LA2', 'Contrattista', $this->dataset);
            $column->SetOrderable(true);
            $column->setMinimalVisibility(ColumnVisibility::PHONE);
            $grid->AddViewColumn($column);
            //
            // View column for date_start field
            //
            $column = new DateTimeViewColumn('date_start', 'date_start', 'Data Iniziale', $this->dataset);
            $column->SetOrderable(true);
            $column->SetDateTimeFormat('Y-m-d');
            $column->setMinimalVisibility(ColumnVisibility::PHONE);
            $grid->AddViewColumn($column);
            //
            // View column for date_end field
            //
            $column = new DateTimeViewColumn('date_end', 'date_end', 'Data Finale', $this->dataset);
            $column->SetOrderable(true);
            $column->SetDateTimeFormat('Y-m-d');
            $column->setMinimalVisibility(ColumnVisibility::PHONE);
            $grid->AddViewColumn($column);
            //
            // View column for eq_section field
            //
            $column = new TextViewColumn('eq_section', 'eq_section', 'Area Impianto', $this->dataset);
            $column->SetOrderable(true);
            $column->setMinimalVisibility(ColumnVisibility::PHONE);
            $grid->AddViewColumn($column);
            //
            // View column for odc field
            //
            $column = new TextViewColumn('odc', 'odc', 'ODC', $this->dataset);
            $column->SetOrderable(true);
            $column->setMinimalVisibility(ColumnVisibility::PHONE);
            $grid->AddViewColumn($column);
            //
            // View column for auto_tag field
            //
            $column = new TextViewColumn('single_scf', 'LA3', 'Ponteggio singolo', $this->dataset);
            $column->SetOrderable(true);
            $column->setMinimalVisibility(ColumnVisibility::PHONE);
            $grid->AddViewColumn($column);
            //
            // View column for only_scf_closed field
            //
            $column = new CheckboxViewColumn('only_scf_closed', 'only_scf_closed', 'Solo Ponteggi smontati', $this->dataset);
            $column->SetOrderable(true);
            $column->setDisplayValues('<span class="pg-row-checkbox checked"></span>', '<span class="pg-row-checkbox"></span>');
            $column->setMinimalVisibility(ColumnVisibility::PHONE);
            $grid->AddViewColumn($column);
            //
            // View column for note field
            //
            $column = new TextViewColumn('note', 'note', 'Note Report', $this->dataset);
            $column->SetOrderable(true);
            $column->setMinimalVisibility(ColumnVisibility::PHONE);
            $grid->AddViewColumn($column);
            //
            // View column for closed field
            //
            $column = new CheckboxViewColumn('closed', 'closed', 'Report', $this->dataset);
            $column->SetOrderable(true);
            $column->setDisplayValues('<span class="pg-row-checkbox checked"></span>', '<span class="pg-row-checkbox"></span>');
            $column->setMinimalVisibility(ColumnVisibility::PHONE);
            $grid->AddViewColumn($column);
        }
    
        protected function AddSingleRecordViewColumns(Grid $grid)
        {
            //
            // View column for id field
            //
            $column = new NumberViewColumn('id', 'id', 'Id', $this->dataset);
            $column->SetOrderable(true);
            $column->setNumberAfterDecimal(0);
            $column->setThousandsSeparator(',');
            $column->setDecimalSeparator('');
            $grid->AddSingleRecordViewColumn($column);
            
            //
            // View column for event_name field
            //
            $column = new TextViewColumn('maint_event_id', 'LA1', 'Evento di manutenzione', $this->dataset);
            $column->SetOrderable(true);
            $grid->AddSingleRecordViewColumn($column);
            
            //
            // View column for contractor field
            //
            $column = new TextViewColumn('contractor', 'LA2', 'Contrattista', $this->dataset);
            $column->SetOrderable(true);
            $grid->AddSingleRecordViewColumn($column);
            
            //
            // View column for date_start field
            //
            $column = new DateTimeViewColumn('date_start', 'date_start', 'Data Iniziale', $this->dataset);
            $column->SetOrderable(true);
            $column->SetDateTimeFormat('Y-m-d');
            $grid->AddSingleRecordViewColumn($column);
            
            //
            // View column for date_end field
            //
            $column = new DateTimeViewColumn('date_end', 'date_end', 'Data Finale', $this->dataset);
            $column->SetOrderable(true);
            $column->SetDateTimeFormat('Y-m-d');
            $grid->AddSingleRecordViewColumn($column);
            
            //
            // View column for eq_section field
            //
            $column = new TextViewColumn('eq_section', 'eq_section', 'Area Impianto', $this->dataset);
            $column->SetOrderable(true);
            $grid->AddSingleRecordViewColumn($column);
            
            //
            // View column for odc field
            //
            $column = new TextViewColumn('odc', 'odc', 'ODC', $this->dataset);
            $column->SetOrderable(true);
            $grid->AddSingleRecordViewColumn($column);
            
            //
            // View column for auto_tag field
            //
            $column = new TextViewColumn('single_scf', 'LA3', 'Ponteggio singolo', $this->dataset);
            $column->SetOrderable(true);
            $grid->AddSingleRecordViewColumn($column);
            
            //
            // View column for only_scf_closed field
            //
            $column = new CheckboxViewColumn('only_scf_closed', 'only_scf_closed', 'Solo Ponteggi smontati', $this->dataset);
            $column->SetOrderable(true);
            $column->setDisplayValues('<span class="pg-row-checkbox checked"></span>', '<span class="pg-row-checkbox"></span>');
            $grid->AddSingleRecordViewColumn($column);
            
            //
            // View column for note field
            //
            $column = new TextViewColumn('note', 'note', 'Note Report', $this->dataset);
            $column->SetOrderable(true);
            $grid->AddSingleRecordViewColumn($column);
            
            //
            // View column for closed field
            //
            $column = new CheckboxViewColumn('closed', 'closed', 'Report', $this->dataset);
            $column->SetOrderable(true);
            $column->setDisplayValues('<span class="pg-row-checkbox checked"></span>', '<span class="pg-row-checkbox"></span>');
            $grid->AddSingleRecordViewColumn($column);
        }
    
        protected function AddEditColumns(Grid $grid)
        {
            //
            // Edit column for maint_event_id field
            //
            $editor = new DynamicCombobox('maint_event_id_edit', $this->CreateLinkBuilder());
            $editor->setAllowClear(true);
            $editor->setMinimumInputLength(0);
            $lookupDataset = new TableDataset(
                PgConnectionFactory::getInstance(),
                GetConnectionOptions(),
                '"x"."maintenance_events"');
            $lookupDataset->addFields(
                array(
                    new IntegerField('id', true, true, true),
                    new StringField('event_name'),
                    new BooleanField('is_active', true)
                )
            );
            $lookupDataset->setOrderByField('event_name', 'ASC');
            $editColumn = new DynamicLookupEditColumn('Evento di manutenzione', 'maint_event_id', 'LA1', 'edit_tr_pricelist_report_maint_event_id_search', $editor, $this->dataset, $lookupDataset, 'id', 'event_name', '');
            $editColumn->SetAllowSetToNull(true);
            $this->ApplyCommonColumnEditProperties($editColumn);
            $grid->AddEditColumn($editColumn);
            
            //
            // Edit column for contractor field
            //
            $editor = new DynamicCombobox('contractor_edit', $this->CreateLinkBuilder());
            $editor->setAllowClear(true);
            $editor->setMinimumInputLength(0);
            $lookupDataset = new TableDataset(
                PgConnectionFactory::getInstance(),
                GetConnectionOptions(),
                '"x"."contractor"');
            $lookupDataset->addFields(
                array(
                    new IntegerField('id', true, false, true),
                    new StringField('contractor', true),
                    new StringField('scaffolding_prefix', true, true),
                    new StringField('role_prefix', true),
                    new DateTimeField('created_at', true),
                    new DateTimeField('modified_at'),
                    new BooleanField('is_active', true),
                    new StringField('logo_url'),
                    new StringField('ram_id')
                )
            );
            $lookupDataset->setOrderByField('contractor', 'ASC');
            $editColumn = new DynamicLookupEditColumn('Contrattista', 'contractor', 'LA2', 'edit_tr_pricelist_report_contractor_search', $editor, $this->dataset, $lookupDataset, 'scaffolding_prefix', 'contractor', '');
            $editColumn->SetAllowSetToNull(true);
            $this->ApplyCommonColumnEditProperties($editColumn);
            $grid->AddEditColumn($editColumn);
            
            //
            // Edit column for date_start field
            //
            $editor = new DateTimeEdit('date_start_edit', false, 'Y-m-d');
            $editColumn = new CustomEditColumn('Data Iniziale', 'date_start', $editor, $this->dataset);
            $editColumn->SetAllowSetToNull(true);
            $this->ApplyCommonColumnEditProperties($editColumn);
            $grid->AddEditColumn($editColumn);
            
            //
            // Edit column for date_end field
            //
            $editor = new DateTimeEdit('date_end_edit', false, 'Y-m-d');
            $editColumn = new CustomEditColumn('Data Finale', 'date_end', $editor, $this->dataset);
            $editColumn->SetAllowSetToNull(true);
            $this->ApplyCommonColumnEditProperties($editColumn);
            $grid->AddEditColumn($editColumn);
            
            //
            // Edit column for eq_section field
            //
            $editor = new ComboBox('eq_section_edit', $this->GetLocalizerCaptions()->GetMessageString('PleaseSelect'));
            $editColumn = new CustomEditColumn('Area Impianto', 'eq_section', $editor, $this->dataset);
            $editColumn->SetAllowSetToNull(true);
            $this->ApplyCommonColumnEditProperties($editColumn);
            $grid->AddEditColumn($editColumn);
            
            //
            // Edit column for odc field
            //
            $editor = new TextEdit('odc_edit');
            $editColumn = new CustomEditColumn('ODC', 'odc', $editor, $this->dataset);
             $editColumn->SetAllowSetToNull(true);
            $this->ApplyCommonColumnEditProperties($editColumn);
            $grid->AddEditColumn($editColumn);
            
            //
            // Edit column for single_scf field
            //
            $editor = new DynamicCombobox('single_scf_edit', $this->CreateLinkBuilder());
            $editor->setAllowClear(true);
            $editor->setMinimumInputLength(0);
            $lookupDataset = new TableDataset(
                PgConnectionFactory::getInstance(),
                GetConnectionOptions(),
                '"scf"."scaffolding"');
            $lookupDataset->addFields(
                array(
                    new IntegerField('id', true, true, true),
                    new StringField('suffix'),
                    new StringField('auto_tag'),
                    new IntegerField('workorder_ponum'),
                    new StringField('eq_section'),
                    new StringField('start_level', true),
                    new BooleanField('is_fixed_price', true),
                    new BooleanField('is_usable', true),
                    new BooleanField('is_mounted', true),
                    new BooleanField('is_closed', true),
                    new IntegerField('auto_work_mont'),
                    new IntegerField('auto_work_smont'),
                    new IntegerField('trg_template_id'),
                    new IntegerField('maint_event'),
                    new StringField('supplier_prefix'),
                    new StringField('note'),
                    new StringField('eq_object_type'),
                    new StringField('eq_fun_loc'),
                    new StringField('scf_label'),
                    new StringField('grid_coords'),
                    new StringField('geolocation'),
                    new StringField('audit_state', true),
                    new StringField('is_safe'),
                    new StringField('responsible'),
                    new BooleanField('spazio_conf'),
                    new BooleanField('int_bacino'),
                    new StringField('pdl'),
                    new IntegerField('responsible_id'),
                    new StringField('temp_eq_section')
                )
            );
            $lookupDataset->setOrderByField('auto_tag', 'ASC');
            $editColumn = new DynamicLookupEditColumn('Ponteggio singolo', 'single_scf', 'LA3', 'edit_tr_pricelist_report_single_scf_search', $editor, $this->dataset, $lookupDataset, 'id', 'auto_tag', '');
            $editColumn->SetAllowSetToNull(true);
            $this->ApplyCommonColumnEditProperties($editColumn);
            $grid->AddEditColumn($editColumn);
            
            //
            // Edit column for only_scf_closed field
            //
            $editor = new CheckBox('only_scf_closed_edit');
            $editColumn = new CustomEditColumn('Solo Ponteggi smontati', 'only_scf_closed', $editor, $this->dataset);
            $editColumn->SetAllowSetToNull(true);
            $this->ApplyCommonColumnEditProperties($editColumn);
            $grid->AddEditColumn($editColumn);
            
            //
            // Edit column for note field
            //
            $editor = new TextAreaEdit('note_edit', 50, 8);
            $editColumn = new CustomEditColumn('Note Report', 'note', $editor, $this->dataset);
            $editColumn->SetAllowSetToNull(true);
            $this->ApplyCommonColumnEditProperties($editColumn);
            $grid->AddEditColumn($editColumn);
            
            //
            // Edit column for temp_eq_section field
            //
            $editor = new TextEdit('temp_eq_section_edit');
            $editColumn = new CustomEditColumn('Temp Eq Section', 'temp_eq_section', $editor, $this->dataset);
            $editColumn->setVisible(false);
            $editColumn->SetAllowSetToNull(true);
            $this->ApplyCommonColumnEditProperties($editColumn);
            $grid->AddEditColumn($editColumn);
        }
    
        protected function AddMultiEditColumns(Grid $grid)
        {
             //
            // Edit column for single_scf field
            //
            $editor = new DynamicCombobox('single_scf_edit', $this->CreateLinkBuilder());
            $editor->setAllowClear(true);
            $editor->setMinimumInputLength(0);
            $lookupDataset = new TableDataset(
                PgConnectionFactory::getInstance(),
                GetConnectionOptions(),
                '"scf"."scaffolding"');
            $lookupDataset->addFields(
                array(
                    new IntegerField('id', true, true, true),
                    new StringField('suffix'),
                    new StringField('auto_tag'),
                    new IntegerField('workorder_ponum'),
                    new StringField('eq_section'),
                    new StringField('start_level', true),
                    new BooleanField('is_fixed_price', true),
                    new BooleanField('is_usable', true),
                    new BooleanField('is_mounted', true),
                    new BooleanField('is_closed', true),
                    new IntegerField('auto_work_mont'),
                    new IntegerField('auto_work_smont'),
                    new IntegerField('trg_template_id'),
                    new IntegerField('maint_event'),
                    new StringField('supplier_prefix'),
                    new StringField('note'),
                    new StringField('eq_object_type'),
                    new StringField('eq_fun_loc'),
                    new StringField('scf_label'),
                    new StringField('grid_coords'),
                    new StringField('geolocation'),
                    new StringField('audit_state', true),
                    new StringField('is_safe'),
                    new StringField('responsible'),
                    new BooleanField('spazio_conf'),
                    new BooleanField('int_bacino'),
                    new StringField('pdl'),
                    new IntegerField('responsible_id'),
                    new StringField('temp_eq_section')
                )
            );
            $lookupDataset->setOrderByField('auto_tag', 'ASC');
            $editColumn = new DynamicLookupEditColumn('Ponteggio singolo', 'single_scf', 'LA3', 'multi_edit_tr_pricelist_report_single_scf_search', $editor, $this->dataset, $lookupDataset, 'id', 'auto_tag', '');
            $editColumn->SetAllowSetToNull(true);
            $this->ApplyCommonColumnEditProperties($editColumn);
            $grid->AddMultiEditColumn($editColumn);
        }
    
        protected function AddToggleEditColumns(Grid $grid)
        {
    
        }
    
        protected function AddInsertColumns(Grid $grid)
        {
            //
            // Edit column for maint_event_id field
            //
            $editor = new DynamicCombobox('maint_event_id_edit', $this->CreateLinkBuilder());
            $editor->setAllowClear(true);
            $editor->setMinimumInputLength(0);
            $lookupDataset = new TableDataset(
                PgConnectionFactory::getInstance(),
                GetConnectionOptions(),
                '"x"."maintenance_events"');
            $lookupDataset->addFields(
                array(
                    new IntegerField('id', true, true, true),
                    new StringField('event_name'),
                    new BooleanField('is_active', true)
                )
            );
            $lookupDataset->setOrderByField('event_name', 'ASC');
            $editColumn = new DynamicLookupEditColumn('Evento di manutenzione', 'maint_event_id', 'LA1', 'insert_tr_pricelist_report_maint_event_id_search', $editor, $this->dataset, $lookupDataset, 'id', 'event_name', '');
            $editColumn->SetAllowSetToNull(true);
            $this->ApplyCommonColumnEditProperties($editColumn);
            $grid->AddInsertColumn($editColumn);
            
            //
            // Edit column for contractor field
            //
            $editor = new DynamicCombobox('contractor_edit', $this->CreateLinkBuilder());
            $editor->setAllowClear(true);
            $editor->setMinimumInputLength(0);
            $lookupDataset = new TableDataset(
                PgConnectionFactory::getInstance(),
                GetConnectionOptions(),
                '"x"."contractor"');
            $lookupDataset->addFields(
                array(
                    new IntegerField('id', true, false, true),
                    new StringField('contractor', true),
                    new StringField('scaffolding_prefix', true, true),
                    new StringField('role_prefix', true),
                    new DateTimeField('created_at', true),
                    new DateTimeField('modified_at'),
                    new BooleanField('is_active', true),
                    new StringField('logo_url'),
                    new StringField('ram_id')
                )
            );
            $lookupDataset->setOrderByField('contractor', 'ASC');
            $editColumn = new DynamicLookupEditColumn('Contrattista', 'contractor', 'LA2', 'insert_tr_pricelist_report_contractor_search', $editor, $this->dataset, $lookupDataset, 'scaffolding_prefix', 'contractor', '');
            $editColumn->SetAllowSetToNull(true);
            $this->ApplyCommonColumnEditProperties($editColumn);
            $grid->AddInsertColumn($editColumn);
            
            //
            // Edit column for date_start field
            //
            $editor = new DateTimeEdit('date_start_edit', false, 'Y-m-d');
            $editColumn = new CustomEditColumn('Data Iniziale', 'date_start', $editor, $this->dataset);
            $editColumn->SetAllowSetToNull(true);
            $this->ApplyCommonColumnEditProperties($editColumn);
            $grid->AddInsertColumn($editColumn);
            
            //
            // Edit column for date_end field
            //
            $editor = new DateTimeEdit('date_end_edit', false, 'Y-m-d');
            $editColumn = new CustomEditColumn('Data Finale', 'date_end', $editor, $this->dataset);
            $editColumn->SetAllowSetToNull(true);
            $this->ApplyCommonColumnEditProperties($editColumn);
            $grid->AddInsertColumn($editColumn);
            
            //
            // Edit column for eq_section field
            //
            $editor = new ComboBox('eq_section_edit', $this->GetLocalizerCaptions()->GetMessageString('PleaseSelect'));
            $editColumn = new CustomEditColumn('Area Impianto', 'eq_section', $editor, $this->dataset);
            $editColumn->SetAllowSetToNull(true);
            $this->ApplyCommonColumnEditProperties($editColumn);
            $grid->AddInsertColumn($editColumn);
            
            //
            // Edit column for odc field
            //
            $editor = new TextEdit('odc_edit');
            $editColumn = new CustomEditColumn('ODC', 'odc', $editor, $this->dataset);
            $editColumn->SetAllowSetToNull(true);
            $this->ApplyCommonColumnEditProperties($editColumn);
            $grid->AddInsertColumn($editColumn);
            
            //
            // Edit column for single_scf field
            //
            $editor = new DynamicCombobox('single_scf_edit', $this->CreateLinkBuilder());
            $editor->setAllowClear(true);
            $editor->setMinimumInputLength(0);
            $lookupDataset = new TableDataset(
                PgConnectionFactory::getInstance(),
                GetConnectionOptions(),
                '"scf"."scaffolding"');
            $lookupDataset->addFields(
                array(
                    new IntegerField('id', true, true, true),
                    new StringField('suffix'),
                    new StringField('auto_tag'),
                    new IntegerField('workorder_ponum'),
                    new StringField('eq_section'),
                    new StringField('start_level', true),
                    new BooleanField('is_fixed_price', true),
                    new BooleanField('is_usable', true),
                    new BooleanField('is_mounted', true),
                    new BooleanField('is_closed', true),
                    new IntegerField('auto_work_mont'),
                    new IntegerField('auto_work_smont'),
                    new IntegerField('trg_template_id'),
                    new IntegerField('maint_event'),
                    new StringField('supplier_prefix'),
                    new StringField('note'),
                    new StringField('eq_object_type'),
                    new StringField('eq_fun_loc'),
                    new StringField('scf_label'),
                    new StringField('grid_coords'),
                    new StringField('geolocation'),
                    new StringField('audit_state', true),
                    new StringField('is_safe'),
                    new StringField('responsible'),
                    new BooleanField('spazio_conf'),
                    new BooleanField('int_bacino'),
                    new StringField('pdl'),
                    new IntegerField('responsible_id'),
                    new StringField('temp_eq_section')
                )
            );
            $lookupDataset->setOrderByField('auto_tag', 'ASC');
            $editColumn = new DynamicLookupEditColumn('Ponteggio singolo', 'single_scf', 'LA3', 'insert_tr_pricelist_report_single_scf_search', $editor, $this->dataset, $lookupDataset, 'id', 'auto_tag', '');
            $editColumn->SetAllowSetToNull(true);
            $this->ApplyCommonColumnEditProperties($editColumn);
            $grid->AddInsertColumn($editColumn);
            
            //
            // Edit column for only_scf_closed field
            //
            $editor = new CheckBox('only_scf_closed_edit');
            $editColumn = new CustomEditColumn('Solo Ponteggi smontati', 'only_scf_closed', $editor, $this->dataset);
            $editColumn->SetAllowSetToNull(true);
            $this->ApplyCommonColumnEditProperties($editColumn);
            $grid->AddInsertColumn($editColumn);
            
            //
            // Edit column for note field
            //
            $editor = new TextAreaEdit('note_edit', 50, 8);
            $editColumn = new CustomEditColumn('Note Report', 'note', $editor, $this->dataset);
            $editColumn->SetAllowSetToNull(true);
            $this->ApplyCommonColumnEditProperties($editColumn);
            $grid->AddInsertColumn($editColumn);
            $grid->SetShowAddButton(true && $this->GetSecurityInfo()->HasAddGrant());
        }
    
        private function AddMultiUploadColumn(Grid $grid)
        {
    
        }
    
        protected function AddPrintColumns(Grid $grid)
        {
            //
            // View column for id field
            //
            $column = new NumberViewColumn('id', 'id', 'Id', $this->dataset);
            $column->SetOrderable(true);
            $column->setNumberAfterDecimal(0);
            $column->setThousandsSeparator(',');
            $column->setDecimalSeparator('');
            $grid->AddPrintColumn($column);
            
            //
            // View column for event_name field
            //
            $column = new TextViewColumn('maint_event_id', 'LA1', 'Evento di manutenzione', $this->dataset);
            $column->SetOrderable(true);
            $grid->AddPrintColumn($column);
            
            //
            // View column for contractor field
            //
            $column = new TextViewColumn('contractor', 'LA2', 'Contrattista', $this->dataset);
            $column->SetOrderable(true);
            $grid->AddPrintColumn($column);
            
            //
            // View column for date_start field
            //
            $column = new DateTimeViewColumn('date_start', 'date_start', 'Data Iniziale', $this->dataset);
            $column->SetOrderable(true);
            $column->SetDateTimeFormat('Y-m-d');
            $grid->AddPrintColumn($column);
            
            //
            // View column for date_end field
            //
            $column = new DateTimeViewColumn('date_end', 'date_end', 'Data Finale', $this->dataset);
            $column->SetOrderable(true);
            $column->SetDateTimeFormat('Y-m-d');
            $grid->AddPrintColumn($column);
            
            //
            // View column for eq_section field
            //
            $column = new TextViewColumn('eq_section', 'eq_section', 'Area Impianto', $this->dataset);
            $column->SetOrderable(true);
            $grid->AddPrintColumn($column);
            
            //
            // View column for odc field
            //
            $column = new TextViewColumn('odc', 'odc', 'ODC', $this->dataset);
            $column->SetOrderable(true);
            $grid->AddPrintColumn($column);
            
            //
            // View column for auto_tag field
            //
            $column = new TextViewColumn('single_scf', 'LA3', 'Ponteggio singolo', $this->dataset);
            $column->SetOrderable(true);
            $grid->AddPrintColumn($column);
            
            //
            // View column for only_scf_closed field
            //
            $column = new CheckboxViewColumn('only_scf_closed', 'only_scf_closed', 'Solo Ponteggi smontati', $this->dataset);
            $column->SetOrderable(true);
            $column->setDisplayValues('<span class="pg-row-checkbox checked"></span>', '<span class="pg-row-checkbox"></span>');
            $grid->AddPrintColumn($column);
            
            //
            // View column for note field
            //
            $column = new TextViewColumn('note', 'note', 'Note Report', $this->dataset);
            $column->SetOrderable(true);
            $grid->AddPrintColumn($column);
            
            //
            // View column for closed field
            //
            $column = new CheckboxViewColumn('closed', 'closed', 'Report', $this->dataset);
            $column->SetOrderable(true);
            $column->setDisplayValues('<span class="pg-row-checkbox checked"></span>', '<span class="pg-row-checkbox"></span>');
            $grid->AddPrintColumn($column);
        }
    
        protected function AddExportColumns(Grid $grid)
        {
            //
            // View column for id field
            //
            $column = new NumberViewColumn('id', 'id', 'Id', $this->dataset);
            $column->SetOrderable(true);
            $column->setNumberAfterDecimal(0);
            $column->setThousandsSeparator(',');
            $column->setDecimalSeparator('');
            $grid->AddExportColumn($column);
            
            //
            // View column for event_name field
            //
            $column = new TextViewColumn('maint_event_id', 'LA1', 'Evento di manutenzione', $this->dataset);
            $column->SetOrderable(true);
            $grid->AddExportColumn($column);
            
            //
            // View column for contractor field
            //
            $column = new TextViewColumn('contractor', 'LA2', 'Contrattista', $this->dataset);
            $column->SetOrderable(true);
            $grid->AddExportColumn($column);
            
            //
            // View column for date_start field
            //
            $column = new DateTimeViewColumn('date_start', 'date_start', 'Data Iniziale', $this->dataset);
            $column->SetOrderable(true);
            $column->SetDateTimeFormat('Y-m-d');
            $grid->AddExportColumn($column);
            
            //
            // View column for date_end field
            //
            $column = new DateTimeViewColumn('date_end', 'date_end', 'Data Finale', $this->dataset);
            $column->SetOrderable(true);
            $column->SetDateTimeFormat('Y-m-d');
            $grid->AddExportColumn($column);
            
            //
            // View column for eq_section field
            //
            $column = new TextViewColumn('eq_section', 'eq_section', 'Area Impianto', $this->dataset);
            $column->SetOrderable(true);
            $grid->AddExportColumn($column);
            
             //
            // View column for odc field
            //
            $column = new TextViewColumn('odc', 'odc', 'ODC', $this->dataset);
            $column->SetOrderable(true);
            $grid->AddExportColumn($column);
            
            //
            // View column for auto_tag field
            //
            $column = new TextViewColumn('single_scf', 'LA3', 'Ponteggio singolo', $this->dataset);
            $column->SetOrderable(true);
            $grid->AddExportColumn($column);
            
            //
            // View column for only_scf_closed field
            //
            $column = new CheckboxViewColumn('only_scf_closed', 'only_scf_closed', 'Solo Ponteggi smontati', $this->dataset);
            $column->SetOrderable(true);
            $column->setDisplayValues('<span class="pg-row-checkbox checked"></span>', '<span class="pg-row-checkbox"></span>');
            $grid->AddExportColumn($column);
            
            //
            // View column for note field
            //
            $column = new TextViewColumn('note', 'note', 'Note Report', $this->dataset);
            $column->SetOrderable(true);
            $grid->AddExportColumn($column);
            
            //
            // View column for closed field
            //
            $column = new CheckboxViewColumn('closed', 'closed', 'Report', $this->dataset);
            $column->SetOrderable(true);
            $column->setDisplayValues('<span class="pg-row-checkbox checked"></span>', '<span class="pg-row-checkbox"></span>');
            $grid->AddExportColumn($column);
        }
    
        private function AddCompareColumns(Grid $grid)
        {
            //
            // View column for event_name field
            //
            $column = new TextViewColumn('maint_event_id', 'LA1', 'Evento di manutenzione', $this->dataset);
            $column->SetOrderable(true);
            $grid->AddCompareColumn($column);
            
            //
            // View column for contractor field
            //
            $column = new TextViewColumn('contractor', 'LA2', 'Contrattista', $this->dataset);
            $column->SetOrderable(true);
            $grid->AddCompareColumn($column);
            
            //
            // View column for date_start field
            //
            $column = new DateTimeViewColumn('date_start', 'date_start', 'Data Iniziale', $this->dataset);
            $column->SetOrderable(true);
            $column->SetDateTimeFormat('Y-m-d');
            $grid->AddCompareColumn($column);
            
            //
            // View column for date_end field
            //
            $column = new DateTimeViewColumn('date_end', 'date_end', 'Data Finale', $this->dataset);
            $column->SetOrderable(true);
            $column->SetDateTimeFormat('Y-m-d');
            $grid->AddCompareColumn($column);
            
            //
            // View column for eq_section field
            //
            $column = new TextViewColumn('eq_section', 'eq_section', 'Area Impianto', $this->dataset);
            $column->SetOrderable(true);
            $grid->AddCompareColumn($column);
            
            //
            // View column for odc field
            //
            $column = new TextViewColumn('odc', 'odc', 'ODC', $this->dataset);
            $column->SetOrderable(true);
            $grid->AddCompareColumn($column);
            
            //
            // View column for auto_tag field
            //
            $column = new TextViewColumn('single_scf', 'LA3', 'Ponteggio singolo', $this->dataset);
            $column->SetOrderable(true);
            $grid->AddCompareColumn($column);
            
            //
            // View column for only_scf_closed field
            //
            $column = new CheckboxViewColumn('only_scf_closed', 'only_scf_closed', 'Solo Ponteggi smontati', $this->dataset);
            $column->SetOrderable(true);
            $column->setDisplayValues('<span class="pg-row-checkbox checked"></span>', '<span class="pg-row-checkbox"></span>');
            $grid->AddCompareColumn($column);
            
            //
            // View column for note field
            //
            $column = new TextViewColumn('note', 'note', 'Note Report', $this->dataset);
            $column->SetOrderable(true);
            $grid->AddCompareColumn($column);
            
            //
            // View column for closed field
            //
            $column = new CheckboxViewColumn('closed', 'closed', 'Report', $this->dataset);
            $column->SetOrderable(true);
            $column->setDisplayValues('<span class="pg-row-checkbox checked"></span>', '<span class="pg-row-checkbox"></span>');
            $grid->AddCompareColumn($column);
        }
    
        private function AddCompareHeaderColumns(Grid $grid)
        {
    
        }
    
        public function GetPageDirection()
        {
            return null;
        }
    
        public function isFilterConditionRequired()
        {
            return false;
        }
    
        protected function ApplyCommonColumnEditProperties(CustomEditColumn $column)
        {
            $column->SetDisplaySetToNullCheckBox(false);
            $column->SetDisplaySetToDefaultCheckBox(false);
    		$column->SetVariableContainer($this->GetColumnVariableContainer());
        }
    
        function CreateMasterDetailRecordGrid()
        {
            $result = new Grid($this, $this->dataset);
            
            $this->AddFieldColumns($result, false);
            $this->AddPrintColumns($result);
            $this->AddExportColumns($result);
            
            $result->SetAllowDeleteSelected(false);
            $result->SetShowUpdateLink(false);
            $result->SetShowKeyColumnsImagesInHeader(false);
            $result->SetViewMode(ViewMode::TABLE);
            $result->setEnableRuntimeCustomization(false);
            $result->setTableBordered(true);
            $result->setTableCondensed(false);
            
            $this->setupGridColumnGroup($result);
            $this->attachGridEventHandlers($result);
            
            return $result;
        }
        
        function GetCustomClientScript()
        {
            return ;
        }
        
        function GetOnPageLoadedClientScript()
        {
            return ;
        }
        
        public function GetEnableModalGridInsert() { return true; }
        public function GetEnableModalSingleRecordView() { return true; }
        
        public function GetEnableModalGridCopy() { return true; }
    
        protected function CreateGrid()
        {
            $result = new Grid($this, $this->dataset);
            if ($this->GetSecurityInfo()->HasDeleteGrant())
               $result->SetAllowDeleteSelected(true);
            else
               $result->SetAllowDeleteSelected(false);   
            
            ApplyCommonPageSettings($this, $result);
            
            $result->SetUseImagesForActions(true);
            $defaultSortedColumns = array();
            $defaultSortedColumns[] = new SortColumn('id', 'DESC');
            $result->setDefaultOrdering($defaultSortedColumns);
            $result->SetUseFixedHeader(true);
            $result->SetShowLineNumbers(false);
            $result->SetShowKeyColumnsImagesInHeader(false);
            $result->SetViewMode(ViewMode::TABLE);
            $result->setEnableRuntimeCustomization(true);
            $result->setAllowCompare(true);
            $this->AddCompareHeaderColumns($result);
            $this->AddCompareColumns($result);
            $result->setMultiEditAllowed($this->GetSecurityInfo()->HasEditGrant() && true);
            $result->setIncludeAllFieldsForMultiEditByDefault(false);
            $result->setUseModalMultiEdit(true);
            $result->setTableBordered(true);
            $result->setTableCondensed(false);
            $result->setReloadPageAfterAjaxOperation(true);
            
            $result->SetHighlightRowAtHover(true);
            $result->SetWidth('1000px');
            $this->AddOperationsColumns($result);
            $this->AddFieldColumns($result);
            $this->AddSingleRecordViewColumns($result);
            $this->AddEditColumns($result);
            $this->AddMultiEditColumns($result);
            $this->AddToggleEditColumns($result);
            $this->AddInsertColumns($result);
            $this->AddPrintColumns($result);
            $this->AddExportColumns($result);
            $this->AddMultiUploadColumn($result);
    
    
            $this->SetInsertFormTitle('Filtri Generazione REPORT');
            $this->SetShowPageList(true);
            $this->SetShowTopPageNavigator(false);
            $this->SetShowBottomPageNavigator(true);
            $this->setAllowedActions(array('view', 'insert', 'copy', 'edit', 'multi-edit', 'delete', 'multi-delete'));
            $this->setPrintListAvailable(false);
            $this->setPrintListRecordAvailable(false);
            $this->setPrintOneRecordAvailable(false);
            $this->setAllowPrintSelectedRecords(false);
            $this->setExportListAvailable(array());
            $this->setExportSelectedRecordsAvailable(array());
            $this->setExportListRecordAvailable(array());
            $this->setExportOneRecordAvailable(array());
    
            return $result;
        }
     
        protected function setClientSideEvents(Grid $grid) {
            $grid->SetInsertClientFormLoadedScript('getPlants().then(plantsArray => {
                 plantsArray.forEach(plant => {
                        const label = plant.description;
                        const id = plant.unitGroup;       
                        editors[\'eq_section\'].addItem(id, label);
                    });
            });');
            
            $grid->SetEditClientFormLoadedScript('var eq_sect = editors[\'temp_eq_section\'][\'rootElement\'][0].defaultValue;
            console.log(editors);
            getPlants().then(plantsArray => {
                plantsArray.forEach(plant => {
                    const label = plant.description;
                    const id = plant.unitGroup; 
                    editors[\'eq_section\'].addItem(id, label);
                    if(id === eq_sect){
                            editors[\'eq_section\'].setValue(id);
                    }
                });
            });');
        }
    
        protected function doRegisterHandlers() {
            $detailPage = new tr_pricelist_report_tr_r_pricelist_ssPage('tr_pricelist_report_tr_r_pricelist_ss', $this, array('pricelist_report_id'), array('id'), $this->GetForeignKeyFields(), $this->CreateMasterDetailRecordGrid(), $this->dataset, GetCurrentUserPermissionsForPage('tr.pricelist_report.tr.r_pricelist_ss'), 'UTF-8');
            $detailPage->SetRecordPermission(GetCurrentUserRecordPermissionsForDataSource('tr.pricelist_report.tr.r_pricelist_ss'));
            $detailPage->SetHttpHandlerName('tr_pricelist_report_tr_r_pricelist_ss_handler');
            $handler = new PageHTTPHandler('tr_pricelist_report_tr_r_pricelist_ss_handler', $detailPage);
            GetApplication()->RegisterHTTPHandler($handler);
            
            $detailPage = new tr_pricelist_report_tr_pricelist_report_rowPage('tr_pricelist_report_tr_pricelist_report_row', $this, array('pricelist_report_id'), array('id'), $this->GetForeignKeyFields(), $this->CreateMasterDetailRecordGrid(), $this->dataset, GetCurrentUserPermissionsForPage('tr.pricelist_report.tr.pricelist_report_row'), 'UTF-8');
            $detailPage->SetRecordPermission(GetCurrentUserRecordPermissionsForDataSource('tr.pricelist_report.tr.pricelist_report_row'));
            $detailPage->SetHttpHandlerName('tr_pricelist_report_tr_pricelist_report_row_handler');
            $handler = new PageHTTPHandler('tr_pricelist_report_tr_pricelist_report_row_handler', $detailPage);
            GetApplication()->RegisterHTTPHandler($handler);
            
            $lookupDataset = new TableDataset(
                PgConnectionFactory::getInstance(),
                GetConnectionOptions(),
                '"x"."maintenance_events"');
            $lookupDataset->addFields(
                array(
                    new IntegerField('id', true, true, true),
                    new StringField('event_name'),
                    new BooleanField('is_active', true)
                )
            );
            $lookupDataset->setOrderByField('event_name', 'ASC');
            $handler = new DynamicSearchHandler($lookupDataset, 'insert_tr_pricelist_report_maint_event_id_search', 'id', 'event_name', null, 20);
            GetApplication()->RegisterHTTPHandler($handler);
            
            $lookupDataset = new TableDataset(
                PgConnectionFactory::getInstance(),
                GetConnectionOptions(),
                '"x"."contractor"');
            $lookupDataset->addFields(
                array(
                    new IntegerField('id', true, false, true),
                    new StringField('contractor', true),
                    new StringField('scaffolding_prefix', true, true),
                    new StringField('role_prefix', true),
                    new DateTimeField('created_at', true),
                    new DateTimeField('modified_at'),
                    new BooleanField('is_active', true),
                    new StringField('logo_url'),
                    new StringField('ram_id')
                )
            );
            $lookupDataset->setOrderByField('contractor', 'ASC');
            $handler = new DynamicSearchHandler($lookupDataset, 'insert_tr_pricelist_report_contractor_search', 'scaffolding_prefix', 'contractor', null, 20);
            GetApplication()->RegisterHTTPHandler($handler);
            
            $lookupDataset = new TableDataset(
                PgConnectionFactory::getInstance(),
                GetConnectionOptions(),
                '"scf"."scaffolding"');
            $lookupDataset->addFields(
                array(
                    new IntegerField('id', true, true, true),
                    new StringField('suffix'),
                    new StringField('auto_tag'),
                    new IntegerField('workorder_ponum'),
                    new StringField('eq_section'),
                    new StringField('start_level', true),
                    new BooleanField('is_fixed_price', true),
                    new BooleanField('is_usable', true),
                    new BooleanField('is_mounted', true),
                    new BooleanField('is_closed', true),
                    new IntegerField('auto_work_mont'),
                    new IntegerField('auto_work_smont'),
                    new IntegerField('trg_template_id'),
                    new IntegerField('maint_event'),
                    new StringField('supplier_prefix'),
                    new StringField('note'),
                    new StringField('eq_object_type'),
                    new StringField('eq_fun_loc'),
                    new StringField('scf_label'),
                    new StringField('grid_coords'),
                    new StringField('geolocation'),
                    new StringField('audit_state', true),
                    new StringField('is_safe'),
                    new StringField('responsible'),
                    new BooleanField('spazio_conf'),
                    new BooleanField('int_bacino'),
                    new StringField('pdl'),
                    new IntegerField('responsible_id'),
                    new StringField('temp_eq_section')
                )
            );
            $lookupDataset->setOrderByField('auto_tag', 'ASC');
            $handler = new DynamicSearchHandler($lookupDataset, 'insert_tr_pricelist_report_single_scf_search', 'id', 'auto_tag', null, 20);
            GetApplication()->RegisterHTTPHandler($handler);
            
            $lookupDataset = new TableDataset(
                PgConnectionFactory::getInstance(),
                GetConnectionOptions(),
                '"x"."maintenance_events"');
            $lookupDataset->addFields(
                array(
                    new IntegerField('id', true, true, true),
                    new StringField('event_name'),
                    new BooleanField('is_active', true)
                )
            );
            $lookupDataset->setOrderByField('event_name', 'ASC');
            $handler = new DynamicSearchHandler($lookupDataset, 'filter_builder_tr_pricelist_report_maint_event_id_search', 'id', 'event_name', null, 20);
            GetApplication()->RegisterHTTPHandler($handler);
            
            $lookupDataset = new TableDataset(
                PgConnectionFactory::getInstance(),
                GetConnectionOptions(),
                '"x"."contractor"');
            $lookupDataset->addFields(
                array(
                    new IntegerField('id', true, false, true),
                    new StringField('contractor', true),
                    new StringField('scaffolding_prefix', true, true),
                    new StringField('role_prefix', true),
                    new DateTimeField('created_at', true),
                    new DateTimeField('modified_at'),
                    new BooleanField('is_active', true),
                    new StringField('logo_url'),
                    new StringField('ram_id')
                )
            );
            $lookupDataset->setOrderByField('contractor', 'ASC');
            $handler = new DynamicSearchHandler($lookupDataset, 'filter_builder_tr_pricelist_report_contractor_search', 'scaffolding_prefix', 'contractor', null, 20);
            GetApplication()->RegisterHTTPHandler($handler);
            
            $lookupDataset = new TableDataset(
                PgConnectionFactory::getInstance(),
                GetConnectionOptions(),
                '"scf"."scaffolding"');
            $lookupDataset->addFields(
                array(
                    new IntegerField('id', true, true, true),
                    new StringField('suffix'),
                    new StringField('auto_tag'),
                    new IntegerField('workorder_ponum'),
                    new StringField('eq_section'),
                    new StringField('start_level', true),
                    new BooleanField('is_fixed_price', true),
                    new BooleanField('is_usable', true),
                    new BooleanField('is_mounted', true),
                    new BooleanField('is_closed', true),
                    new IntegerField('auto_work_mont'),
                    new IntegerField('auto_work_smont'),
                    new IntegerField('trg_template_id'),
                    new IntegerField('maint_event'),
                    new StringField('supplier_prefix'),
                    new StringField('note'),
                    new StringField('eq_object_type'),
                    new StringField('eq_fun_loc'),
                    new StringField('scf_label'),
                    new StringField('grid_coords'),
                    new StringField('geolocation'),
                    new StringField('audit_state', true),
                    new StringField('is_safe'),
                    new StringField('responsible'),
                    new BooleanField('spazio_conf'),
                    new BooleanField('int_bacino'),
                    new StringField('pdl'),
                    new IntegerField('responsible_id'),
                    new StringField('temp_eq_section')
                )
            );
            $lookupDataset->setOrderByField('auto_tag', 'ASC');
            $handler = new DynamicSearchHandler($lookupDataset, 'filter_builder_tr_pricelist_report_single_scf_search', 'id', 'auto_tag', null, 20);
            GetApplication()->RegisterHTTPHandler($handler);
            
            $lookupDataset = new TableDataset(
                PgConnectionFactory::getInstance(),
                GetConnectionOptions(),
                '"scf"."scaffolding"');
            $lookupDataset->addFields(
                array(
                    new IntegerField('id', true, true, true),
                    new StringField('suffix'),
                    new StringField('auto_tag'),
                    new IntegerField('workorder_ponum'),
                    new StringField('eq_section'),
                    new StringField('start_level', true),
                    new BooleanField('is_fixed_price', true),
                    new BooleanField('is_usable', true),
                    new BooleanField('is_mounted', true),
                    new BooleanField('is_closed', true),
                    new IntegerField('auto_work_mont'),
                    new IntegerField('auto_work_smont'),
                    new IntegerField('trg_template_id'),
                    new IntegerField('maint_event'),
                    new StringField('supplier_prefix'),
                    new StringField('note'),
                    new StringField('eq_object_type'),
                    new StringField('eq_fun_loc'),
                    new StringField('scf_label'),
                    new StringField('grid_coords'),
                    new StringField('geolocation'),
                    new StringField('audit_state', true),
                    new StringField('is_safe'),
                    new StringField('responsible'),
                    new BooleanField('spazio_conf'),
                    new BooleanField('int_bacino'),
                    new StringField('pdl'),
                    new IntegerField('responsible_id'),
                    new StringField('temp_eq_section')
                )
            );
            $lookupDataset->setOrderByField('auto_tag', 'ASC');
            $handler = new DynamicSearchHandler($lookupDataset, 'filter_builder_tr_pricelist_report_single_scf_search', 'id', 'auto_tag', null, 20);
            GetApplication()->RegisterHTTPHandler($handler);
            
            $lookupDataset = new TableDataset(
                PgConnectionFactory::getInstance(),
                GetConnectionOptions(),
                '"scf"."scaffolding"');
            $lookupDataset->addFields(
                array(
                    new IntegerField('id', true, true, true),
                    new StringField('suffix'),
                    new StringField('auto_tag'),
                    new IntegerField('workorder_ponum'),
                    new StringField('eq_section'),
                    new StringField('start_level', true),
                    new BooleanField('is_fixed_price', true),
                    new BooleanField('is_usable', true),
                    new BooleanField('is_mounted', true),
                    new BooleanField('is_closed', true),
                    new IntegerField('auto_work_mont'),
                    new IntegerField('auto_work_smont'),
                    new IntegerField('trg_template_id'),
                    new IntegerField('maint_event'),
                    new StringField('supplier_prefix'),
                    new StringField('note'),
                    new StringField('eq_object_type'),
                    new StringField('eq_fun_loc'),
                    new StringField('scf_label'),
                    new StringField('grid_coords'),
                    new StringField('geolocation'),
                    new StringField('audit_state', true),
                    new StringField('is_safe'),
                    new StringField('responsible'),
                    new BooleanField('spazio_conf'),
                    new BooleanField('int_bacino'),
                    new StringField('pdl'),
                    new IntegerField('responsible_id'),
                    new StringField('temp_eq_section')
                )
            );
            $lookupDataset->setOrderByField('auto_tag', 'ASC');
            $handler = new DynamicSearchHandler($lookupDataset, 'filter_builder_tr_pricelist_report_single_scf_search', 'id', 'auto_tag', null, 20);
            GetApplication()->RegisterHTTPHandler($handler);
            
            $lookupDataset = new TableDataset(
                PgConnectionFactory::getInstance(),
                GetConnectionOptions(),
                '"scf"."scaffolding"');
            $lookupDataset->addFields(
                array(
                    new IntegerField('id', true, true, true),
                    new StringField('suffix'),
                    new StringField('auto_tag'),
                    new IntegerField('workorder_ponum'),
                    new StringField('eq_section'),
                    new StringField('start_level', true),
                    new BooleanField('is_fixed_price', true),
                    new BooleanField('is_usable', true),
                    new BooleanField('is_mounted', true),
                    new BooleanField('is_closed', true),
                    new IntegerField('auto_work_mont'),
                    new IntegerField('auto_work_smont'),
                    new IntegerField('trg_template_id'),
                    new IntegerField('maint_event'),
                    new StringField('supplier_prefix'),
                    new StringField('note'),
                    new StringField('eq_object_type'),
                    new StringField('eq_fun_loc'),
                    new StringField('scf_label'),
                    new StringField('grid_coords'),
                    new StringField('geolocation'),
                    new StringField('audit_state', true),
                    new StringField('is_safe'),
                    new StringField('responsible'),
                    new BooleanField('spazio_conf'),
                    new BooleanField('int_bacino'),
                    new StringField('pdl'),
                    new IntegerField('responsible_id'),
                    new StringField('temp_eq_section')
                )
            );
            $lookupDataset->setOrderByField('auto_tag', 'ASC');
            $handler = new DynamicSearchHandler($lookupDataset, 'filter_builder_tr_pricelist_report_single_scf_search', 'id', 'auto_tag', null, 20);
            GetApplication()->RegisterHTTPHandler($handler);
            
            $lookupDataset = new TableDataset(
                PgConnectionFactory::getInstance(),
                GetConnectionOptions(),
                '"x"."maintenance_events"');
            $lookupDataset->addFields(
                array(
                    new IntegerField('id', true, true, true),
                    new StringField('event_name'),
                    new BooleanField('is_active', true)
                )
            );
            $lookupDataset->setOrderByField('event_name', 'ASC');
            $handler = new DynamicSearchHandler($lookupDataset, 'edit_tr_pricelist_report_maint_event_id_search', 'id', 'event_name', null, 20);
            GetApplication()->RegisterHTTPHandler($handler);
            
            $lookupDataset = new TableDataset(
                PgConnectionFactory::getInstance(),
                GetConnectionOptions(),
                '"x"."contractor"');
            $lookupDataset->addFields(
                array(
                    new IntegerField('id', true, false, true),
                    new StringField('contractor', true),
                    new StringField('scaffolding_prefix', true, true),
                    new StringField('role_prefix', true),
                    new DateTimeField('created_at', true),
                    new DateTimeField('modified_at'),
                    new BooleanField('is_active', true),
                    new StringField('logo_url'),
                    new StringField('ram_id')
                )
            );
            $lookupDataset->setOrderByField('contractor', 'ASC');
            $handler = new DynamicSearchHandler($lookupDataset, 'edit_tr_pricelist_report_contractor_search', 'scaffolding_prefix', 'contractor', null, 20);
            GetApplication()->RegisterHTTPHandler($handler);
            
            $lookupDataset = new TableDataset(
                PgConnectionFactory::getInstance(),
                GetConnectionOptions(),
                '"scf"."scaffolding"');
            $lookupDataset->addFields(
                array(
                    new IntegerField('id', true, true, true),
                    new StringField('suffix'),
                    new StringField('auto_tag'),
                    new IntegerField('workorder_ponum'),
                    new StringField('eq_section'),
                    new StringField('start_level', true),
                    new BooleanField('is_fixed_price', true),
                    new BooleanField('is_usable', true),
                    new BooleanField('is_mounted', true),
                    new BooleanField('is_closed', true),
                    new IntegerField('auto_work_mont'),
                    new IntegerField('auto_work_smont'),
                    new IntegerField('trg_template_id'),
                    new IntegerField('maint_event'),
                    new StringField('supplier_prefix'),
                    new StringField('note'),
                    new StringField('eq_object_type'),
                    new StringField('eq_fun_loc'),
                    new StringField('scf_label'),
                    new StringField('grid_coords'),
                    new StringField('geolocation'),
                    new StringField('audit_state', true),
                    new StringField('is_safe'),
                    new StringField('responsible'),
                    new BooleanField('spazio_conf'),
                    new BooleanField('int_bacino'),
                    new StringField('pdl'),
                    new IntegerField('responsible_id'),
                    new StringField('temp_eq_section')
                )
            );
            $lookupDataset->setOrderByField('auto_tag', 'ASC');
            $handler = new DynamicSearchHandler($lookupDataset, 'edit_tr_pricelist_report_single_scf_search', 'id', 'auto_tag', null, 20);
            GetApplication()->RegisterHTTPHandler($handler);
            
            $lookupDataset = new TableDataset(
                PgConnectionFactory::getInstance(),
                GetConnectionOptions(),
                '"scf"."scaffolding"');
            $lookupDataset->addFields(
                array(
                    new IntegerField('id', true, true, true),
                    new StringField('suffix'),
                    new StringField('auto_tag'),
                    new IntegerField('workorder_ponum'),
                    new StringField('eq_section'),
                    new StringField('start_level', true),
                    new BooleanField('is_fixed_price', true),
                    new BooleanField('is_usable', true),
                    new BooleanField('is_mounted', true),
                    new BooleanField('is_closed', true),
                    new IntegerField('auto_work_mont'),
                    new IntegerField('auto_work_smont'),
                    new IntegerField('trg_template_id'),
                    new IntegerField('maint_event'),
                    new StringField('supplier_prefix'),
                    new StringField('note'),
                    new StringField('eq_object_type'),
                    new StringField('eq_fun_loc'),
                    new StringField('scf_label'),
                    new StringField('grid_coords'),
                    new StringField('geolocation'),
                    new StringField('audit_state', true),
                    new StringField('is_safe'),
                    new StringField('responsible'),
                    new BooleanField('spazio_conf'),
                    new BooleanField('int_bacino'),
                    new StringField('pdl'),
                    new IntegerField('responsible_id'),
                    new StringField('temp_eq_section')
                )
            );
            $lookupDataset->setOrderByField('auto_tag', 'ASC');
            $handler = new DynamicSearchHandler($lookupDataset, 'multi_edit_tr_pricelist_report_single_scf_search', 'id', 'auto_tag', null, 20);
            GetApplication()->RegisterHTTPHandler($handler);
        }
       
        protected function doCustomRenderColumn($fieldName, $fieldData, $rowData, &$customText, &$handled)
        { 
    	    if ($fieldName == 'closed') {
                $recordId = $rowData['id'];
                $isClosed = ($fieldData == 1 || $fieldData == true || $fieldData == 't');
                
                $newValue = $isClosed ? '0' : '1';
                $buttonText = $isClosed ? 'GENERATO' : 'GENERA REPORT';
                $buttonColor = $isClosed ? '#28a745' : '#be1e2d';
                
                $customText = '<a href="?id=' . $recordId . '&toggle_closed=' . $newValue . '" 
                    class="btn btn-sm" 
                    style="padding: 6px 14px; border: none; background: ' . $buttonColor . '; 
                           color: white; font-weight: 600; text-decoration: none; border-radius: 3px;
                           font-size: 11px; text-transform: uppercase; display: inline-block;"
                    onclick="return confirm(\'Confermi?\');">' . 
                    $buttonText . 
                    '</a>';
                
                $handled = true;
            }
        }
    
        protected function doCustomRenderPrintColumn($fieldName, $fieldData, $rowData, &$customText, &$handled)
        { 
    
        }
    
        protected function doCustomRenderExportColumn($exportType, $fieldName, $fieldData, $rowData, &$customText, &$handled)
        { 
    
        }
    
        protected function doCustomDrawRow($rowData, &$cellFontColor, &$cellFontSize, &$cellBgColor, &$cellItalicAttr, &$cellBoldAttr)
        {
    
        }
    
        protected function doExtendedCustomDrawRow($rowData, &$rowCellStyles, &$rowStyles, &$rowClasses, &$cellClasses)
        {
    
        }
    
        protected function doCustomRenderTotal($totalValue, $aggregate, $columnName, &$customText, &$handled)
        {
    
        }
    
        protected function doCustomDefaultValues(&$values, &$handled) 
        {
    
        }
    
        protected function doCustomCompareColumn($columnName, $valueA, $valueB, &$result)
        {
    
        }
    
        protected function doBeforeInsertRecord($page, &$rowData, $tableName, &$cancel, &$message, &$messageDisplayTime)
        {
            //SETTING DEFAULT supplier for new scaffolding, IF user has company data related to him
            if(!is_null($_SESSION['company_data'])){
               $rowData['contractor'] = $_SESSION["company_data"]["scaffolding_prefix"];                                     
            }
        }
    
        protected function doBeforeUpdateRecord($page, $oldRowData, &$rowData, $tableName, &$cancel, &$message, &$messageDisplayTime)
        {
    
        }
    
        protected function doBeforeDeleteRecord($page, &$rowData, $tableName, &$cancel, &$message, &$messageDisplayTime)
        {
    
        }
    
        protected function doAfterInsertRecord($page, $rowData, $tableName, &$success, &$message, &$messageDisplayTime)
        {
    
        }
    
        protected function doAfterUpdateRecord($page, $oldRowData, $rowData, $tableName, &$success, &$message, &$messageDisplayTime)
        {
    
        }
    
        protected function doAfterDeleteRecord($page, $rowData, $tableName, &$success, &$message, &$messageDisplayTime)
        {
    
        }
    
        protected function doCustomHTMLHeader($page, &$customHtmlHeaderText)
        { 
    
        }
    
        protected function doGetCustomTemplate($type, $part, $mode, &$result, &$params)
        {
    
        }
    
        protected function doGetCustomExportOptions(Page $page, $exportType, $rowData, &$options)
        {
    
        }
    
        protected function doFileUpload($fieldName, $rowData, &$result, &$accept, $originalFileName, $originalFileExtension, $fileSize, $tempFileName)
        {
    
        }
    
        protected function doPrepareChart(Chart $chart)
        {
    
        }
    
        protected function doPrepareColumnFilter(ColumnFilter $columnFilter)
        {
    
        }
    
        protected function doPrepareFilterBuilder(FilterBuilder $filterBuilder, FixedKeysArray $columns)
        {
    
        }
    
        protected function doGetSelectionFilters(FixedKeysArray $columns, &$result)
        {
    
        }
    
        protected function doGetCustomFormLayout($mode, FixedKeysArray $columns, FormLayout $layout)
        {
    
        }
    
        protected function doGetCustomColumnGroup(FixedKeysArray $columns, ViewColumnGroup $columnGroup)
        {
    
        }
    
        protected function doPageLoaded()
        {
    
        }
    
        protected function doCalculateFields($rowData, $fieldName, &$value)
        {     
        }
    
        protected function doGetCustomRecordPermissions(Page $page, &$usingCondition, $rowData, &$allowEdit, &$allowDelete, &$mergeWithDefault, &$handled)
        {
    
        }
    
        protected function doAddEnvironmentVariables(Page $page, &$variables)
        {
    
        }
    
    }

    SetUpUserAuthorization();

    try
    {
        $Page = new tr_pricelist_reportPage("tr_pricelist_report", "scf_volumes_pricelist.php", GetCurrentUserPermissionsForPage("tr.pricelist_report"), 'UTF-8');
        $Page->SetRecordPermission(GetCurrentUserRecordPermissionsForDataSource("tr.pricelist_report"));
        GetApplication()->SetMainPage($Page);
        GetApplication()->Run();
    }
    catch(Exception $e)
    {
        ShowErrorPage($e);
    }
	

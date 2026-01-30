<?php
/* * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * *
 *                                   ATTENTION!prod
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
    
    
    
    class scf_scaffolding_scf_scaffolding_state_scf_scaffolding_columnPage extends DetailPage
    {
        protected function DoBeforeCreate()
        {
            $this->SetTitle('Colonne');
            $this->SetMenuLabel('Colonne');
    
            $this->dataset = new TableDataset(
                PgConnectionFactory::getInstance(),
                GetConnectionOptions(),
                '"scf"."scaffolding_column"');
            $this->dataset->addFields(
                array(
                    new IntegerField('id', true, true, true),
                    new IntegerField('scaffolding_id'),
                    new IntegerField('scaffolding_state_id', true),
                    new IntegerField('column_no', true),
                    new IntegerField('row_no', true),
                    new StringField('hid'),
                    new IntegerField('cells', true),
                    new StringField('cell_heights', true),
                    new IntegerField('auto_total_height'),
                    new IntegerField('width_mm', true),
                    new IntegerField('depth_mm', true),
                    new IntegerField('auto_volume_m3'),
                    new IntegerField('starting_height', true),
                    new IntegerField('auto_stepable_m2'),
                    new IntegerField('work_mont'),
                    new IntegerField('work_smont'),
                    new StringField('remarks'),
                    new StringField('use_cells_rel'),
                    new IntegerField('auto_stepable_std_m2'),
                    new BooleanField('r_align'),
                    new BooleanField('v_align'),
                    new StringField('shape'),
                    new IntegerField('col_row_counter', true),
                    new StringField('parapet_flags'),
                    new StringField('stairs_data'),
                    new StringField('pole_data'),
                    new StringField('pulley_data'),
                    new BooleanField('check_special_insert', true),
                    new StringField('special_insert_data')
                )
            );
            $this->dataset->AddLookupField('scaffolding_id', 'scf.scaffolding', new IntegerField('id'), new StringField('suffix', false, false, false, false, 'LA1', 'LT1'), 'LT1');
            $this->dataset->AddLookupField('scaffolding_state_id', 'scf.scaffolding_state', new IntegerField('id'), new IntegerField('scaffolding_id', false, false, false, false, 'LA2', 'LT2'), 'LT2');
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
                new FilterColumn($this->dataset, 'id', 'id', 'Id'),
                new FilterColumn($this->dataset, 'scaffolding_id', 'LA1', 'Scaffolding Id'),
                new FilterColumn($this->dataset, 'scaffolding_state_id', 'LA2', 'Scaffolding State Id'),
                new FilterColumn($this->dataset, 'column_no', 'column_no', 'No° Col'),
                new FilterColumn($this->dataset, 'row_no', 'row_no', 'No° Riga'),
                new FilterColumn($this->dataset, 'hid', 'hid', 'Ind. Colonna'),
                new FilterColumn($this->dataset, 'cells', 'cells', 'No° Celle'),
                new FilterColumn($this->dataset, 'cell_heights', 'cell_heights', 'Altezze celle (mm)'),
                new FilterColumn($this->dataset, 'width_mm', 'width_mm', 'Larghezza (mm)'),
                new FilterColumn($this->dataset, 'depth_mm', 'depth_mm', 'Profondità (mm)'),
                new FilterColumn($this->dataset, 'starting_height', 'starting_height', 'Altezza iniziale (mm)'),
                new FilterColumn($this->dataset, 'auto_total_height', 'auto_total_height', 'Altezza tot. (mm)'),
                new FilterColumn($this->dataset, 'auto_stepable_m2', 'auto_stepable_m2', 'Calpestabile (m2)'),
                new FilterColumn($this->dataset, 'auto_stepable_std_m2', 'auto_stepable_std_m2', 'Calpestabile Std (m2)'),
                new FilterColumn($this->dataset, 'auto_volume_m3', 'auto_volume_m3', 'Volume (m3)'),
                new FilterColumn($this->dataset, 'work_mont', 'work_mont', 'Vol. Montato'),
                new FilterColumn($this->dataset, 'work_smont', 'work_smont', 'Vol. Smontato'),
                new FilterColumn($this->dataset, 'remarks', 'remarks', 'Note'),
                new FilterColumn($this->dataset, 'use_cells_rel', 'use_cells_rel', 'Use Cells Rel'),
                new FilterColumn($this->dataset, 'r_align', 'r_align', 'AO'),
                new FilterColumn($this->dataset, 'v_align', 'v_align', 'AV'),
                new FilterColumn($this->dataset, 'shape', 'shape', 'Shape'),
                new FilterColumn($this->dataset, 'col_row_counter', 'col_row_counter', 'Col Row Counter'),
                new FilterColumn($this->dataset, 'parapet_flags', 'parapet_flags', 'Parapet Flags'),
                new FilterColumn($this->dataset, 'stairs_data', 'stairs_data', 'Stairs Data'),
                new FilterColumn($this->dataset, 'pole_data', 'pole_data', 'Pole Data'),
                new FilterColumn($this->dataset, 'pulley_data', 'pulley_data', 'Pulley Data'),
                new FilterColumn($this->dataset, 'check_special_insert', 'check_special_insert', 'Check Special Insert'),
                new FilterColumn($this->dataset, 'special_insert_data', 'special_insert_data', 'Special Insert Data')
            );
        }
    
        protected function setupQuickFilter(QuickFilter $quickFilter, FixedKeysArray $columns)
        {
            $quickFilter
                ->addColumn($columns['column_no'])
                ->addColumn($columns['row_no'])
                ->addColumn($columns['hid'])
                ->addColumn($columns['cells'])
                ->addColumn($columns['cell_heights'])
                ->addColumn($columns['width_mm'])
                ->addColumn($columns['depth_mm'])
                ->addColumn($columns['starting_height'])
                ->addColumn($columns['auto_total_height'])
                ->addColumn($columns['auto_stepable_std_m2'])
                ->addColumn($columns['auto_volume_m3'])
                ->addColumn($columns['remarks'])
                ->addColumn($columns['check_special_insert']);
        }
    
        protected function setupColumnFilter(ColumnFilter $columnFilter)
        {
    
        }
    
        protected function setupFilterBuilder(FilterBuilder $filterBuilder, FixedKeysArray $columns)
        {
            $main_editor = new TextEdit('column_no_edit');
            
            $filterBuilder->addColumn(
                $columns['column_no'],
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
            
            $main_editor = new TextEdit('row_no_edit');
            
            $filterBuilder->addColumn(
                $columns['row_no'],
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
            
            $main_editor = new TextEdit('hid_edit');
            $main_editor->SetMaxLength(5);
            
            $filterBuilder->addColumn(
                $columns['hid'],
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
            
            $main_editor = new SpinEdit('cells_edit');
            
            $filterBuilder->addColumn(
                $columns['cells'],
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
            
            $main_editor = new TextEdit('cell_heights_edit');
            
            $filterBuilder->addColumn(
                $columns['cell_heights'],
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
            
            $main_editor = new TextEdit('width_mm_edit');
            
            $filterBuilder->addColumn(
                $columns['width_mm'],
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
            
            $main_editor = new TextEdit('depth_mm_edit');
            
            $filterBuilder->addColumn(
                $columns['depth_mm'],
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
            
            $main_editor = new TextEdit('starting_height_edit');
            
            $filterBuilder->addColumn(
                $columns['starting_height'],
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
            
            $main_editor = new TextEdit('auto_total_height_edit');
            
            $filterBuilder->addColumn(
                $columns['auto_total_height'],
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
            
            $main_editor = new TextEdit('auto_stepable_std_m2_edit');
            
            $filterBuilder->addColumn(
                $columns['auto_stepable_std_m2'],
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
            
            $main_editor = new TextEdit('auto_volume_m3_edit');
            
            $filterBuilder->addColumn(
                $columns['auto_volume_m3'],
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
            
            $main_editor = new TextEdit('remarks');
            
            $filterBuilder->addColumn(
                $columns['remarks'],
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
            
            $main_editor = new ComboBox('check_special_insert');
            $main_editor->SetAllowNullValue(false);
            $main_editor->addChoice(true, $this->GetLocalizerCaptions()->GetMessageString('True'));
            $main_editor->addChoice(false, $this->GetLocalizerCaptions()->GetMessageString('False'));
            
            $filterBuilder->addColumn(
                $columns['check_special_insert'],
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
            //
            // View column for hid field
            //
            $column = new TextViewColumn('hid', 'hid', 'Ind. Colonna', $this->dataset);
            $column->SetOrderable(true);
            $column->setMinimalVisibility(ColumnVisibility::PHONE);
            $grid->AddViewColumn($column);
            //
            // View column for cell_heights field
            //
            $column = new TextViewColumn('cell_heights', 'cell_heights', 'Altezze celle (mm)', $this->dataset);
            $column->SetOrderable(true);
            $column->setMinimalVisibility(ColumnVisibility::PHONE);
            $grid->AddViewColumn($column);
            //
            // View column for width_mm field
            //
            $column = new NumberViewColumn('width_mm', 'width_mm', 'Larghezza (mm)', $this->dataset);
            $column->SetOrderable(true);
            $column->setNumberAfterDecimal(0);
            $column->setThousandsSeparator('');
            $column->setDecimalSeparator('');
            $column->setMinimalVisibility(ColumnVisibility::PHONE);
            $grid->AddViewColumn($column);
            //
            // View column for depth_mm field
            //
            $column = new NumberViewColumn('depth_mm', 'depth_mm', 'Profondità (mm)', $this->dataset);
            $column->SetOrderable(true);
            $column->setNumberAfterDecimal(0);
            $column->setThousandsSeparator('');
            $column->setDecimalSeparator('');
            $column->setMinimalVisibility(ColumnVisibility::PHONE);
            $grid->AddViewColumn($column);
            //
            // View column for starting_height field
            //
            $column = new NumberViewColumn('starting_height', 'starting_height', 'Altezza iniziale (mm)', $this->dataset);
            $column->SetOrderable(true);
            $column->setNumberAfterDecimal(0);
            $column->setThousandsSeparator(',');
            $column->setDecimalSeparator('');
            $column->setMinimalVisibility(ColumnVisibility::PHONE);
            $grid->AddViewColumn($column);
            //
            // View column for auto_total_height field
            //
            $column = new NumberViewColumn('auto_total_height', 'auto_total_height', 'Altezza tot. (mm)', $this->dataset);
            $column->SetOrderable(true);
            $column->setNumberAfterDecimal(0);
            $column->setThousandsSeparator('');
            $column->setDecimalSeparator('.');
            $column->setMinimalVisibility(ColumnVisibility::PHONE);
            $grid->AddViewColumn($column);
            //
            // View column for auto_stepable_std_m2 field
            //
            $column = new NumberViewColumn('auto_stepable_std_m2', 'auto_stepable_std_m2', 'Calpestabile Std (m2)', $this->dataset);
            $column->SetOrderable(true);
            $column->setNumberAfterDecimal(2);
            $column->setThousandsSeparator(',');
            $column->setDecimalSeparator('.');
            $column->setMinimalVisibility(ColumnVisibility::PHONE);
            $grid->AddViewColumn($column);
            //
            // View column for auto_volume_m3 field
            //
            $column = new NumberViewColumn('auto_volume_m3', 'auto_volume_m3', 'Volume (m3)', $this->dataset);
            $column->SetOrderable(true);
            $column->setNumberAfterDecimal(2);
            $column->setThousandsSeparator(',');
            $column->setDecimalSeparator('.');
            $column->setMinimalVisibility(ColumnVisibility::PHONE);
            $grid->AddViewColumn($column);
            //
            // View column for remarks field
            //
            $column = new TextViewColumn('remarks', 'remarks', 'Note', $this->dataset);
            $column->SetOrderable(true);
            $column->SetMaxLength(75);
            $column->setMinimalVisibility(ColumnVisibility::PHONE);
            $grid->AddViewColumn($column);
        }
    
        protected function AddSingleRecordViewColumns(Grid $grid)
        {
            //
            // View column for hid field
            //
            $column = new TextViewColumn('hid', 'hid', 'Ind. Colonna', $this->dataset);
            $column->SetOrderable(true);
            $grid->AddSingleRecordViewColumn($column);
            
            //
            // View column for cell_heights field
            //
            $column = new TextViewColumn('cell_heights', 'cell_heights', 'Altezze celle (mm)', $this->dataset);
            $column->SetOrderable(true);
            $grid->AddSingleRecordViewColumn($column);
            
            //
            // View column for width_mm field
            //
            $column = new NumberViewColumn('width_mm', 'width_mm', 'Larghezza (mm)', $this->dataset);
            $column->SetOrderable(true);
            $column->setNumberAfterDecimal(0);
            $column->setThousandsSeparator('');
            $column->setDecimalSeparator('');
            $grid->AddSingleRecordViewColumn($column);
            
            //
            // View column for depth_mm field
            //
            $column = new NumberViewColumn('depth_mm', 'depth_mm', 'Profondità (mm)', $this->dataset);
            $column->SetOrderable(true);
            $column->setNumberAfterDecimal(0);
            $column->setThousandsSeparator('');
            $column->setDecimalSeparator('');
            $grid->AddSingleRecordViewColumn($column);
            
            //
            // View column for starting_height field
            //
            $column = new NumberViewColumn('starting_height', 'starting_height', 'Altezza iniziale (mm)', $this->dataset);
            $column->SetOrderable(true);
            $column->setNumberAfterDecimal(0);
            $column->setThousandsSeparator(',');
            $column->setDecimalSeparator('');
            $grid->AddSingleRecordViewColumn($column);
            
            //
            // View column for auto_total_height field
            //
            $column = new NumberViewColumn('auto_total_height', 'auto_total_height', 'Altezza tot. (mm)', $this->dataset);
            $column->SetOrderable(true);
            $column->setNumberAfterDecimal(0);
            $column->setThousandsSeparator('');
            $column->setDecimalSeparator('.');
            $grid->AddSingleRecordViewColumn($column);
            
            //
            // View column for auto_stepable_std_m2 field
            //
            $column = new NumberViewColumn('auto_stepable_std_m2', 'auto_stepable_std_m2', 'Calpestabile Std (m2)', $this->dataset);
            $column->SetOrderable(true);
            $column->setNumberAfterDecimal(2);
            $column->setThousandsSeparator(',');
            $column->setDecimalSeparator('.');
            $grid->AddSingleRecordViewColumn($column);
            
            //
            // View column for auto_volume_m3 field
            //
            $column = new NumberViewColumn('auto_volume_m3', 'auto_volume_m3', 'Volume (m3)', $this->dataset);
            $column->SetOrderable(true);
            $column->setNumberAfterDecimal(2);
            $column->setThousandsSeparator(',');
            $column->setDecimalSeparator('.');
            $grid->AddSingleRecordViewColumn($column);
            
            //
            // View column for remarks field
            //
            $column = new TextViewColumn('remarks', 'remarks', 'Note', $this->dataset);
            $column->SetOrderable(true);
            $column->SetMaxLength(75);
            $grid->AddSingleRecordViewColumn($column);
        }
    
        protected function AddEditColumns(Grid $grid)
        {
            //
            // Edit column for column_no field
            //
            $editor = new TextEdit('column_no_edit');
            $editColumn = new CustomEditColumn('No° Col', 'column_no', $editor, $this->dataset);
            $validator = new RequiredValidator(StringUtils::Format($this->GetLocalizerCaptions()->GetMessageString('RequiredValidationMessage'), $editColumn->GetCaption()));
            $editor->GetValidatorCollection()->AddValidator($validator);
            $editColumn->setAllowListCellEdit(false);
            $editColumn->setAllowSingleViewCellEdit(false);
            $this->ApplyCommonColumnEditProperties($editColumn);
            $grid->AddEditColumn($editColumn);
            
            //
            // Edit column for row_no field
            //
            $editor = new TextEdit('row_no_edit');
            $editColumn = new CustomEditColumn('No° Riga', 'row_no', $editor, $this->dataset);
            $validator = new RequiredValidator(StringUtils::Format($this->GetLocalizerCaptions()->GetMessageString('RequiredValidationMessage'), $editColumn->GetCaption()));
            $editor->GetValidatorCollection()->AddValidator($validator);
            $editColumn->setAllowListCellEdit(false);
            $editColumn->setAllowSingleViewCellEdit(false);
            $this->ApplyCommonColumnEditProperties($editColumn);
            $grid->AddEditColumn($editColumn);
            
            //
            // Edit column for cells field
            //
            $editor = new SpinEdit('cells_edit');
            $editColumn = new CustomEditColumn('No° Celle', 'cells', $editor, $this->dataset);
            $validator = new RequiredValidator(StringUtils::Format($this->GetLocalizerCaptions()->GetMessageString('RequiredValidationMessage'), $editColumn->GetCaption()));
            $editor->GetValidatorCollection()->AddValidator($validator);
            $editColumn->setAllowListCellEdit(false);
            $editColumn->setAllowSingleViewCellEdit(false);
            $this->ApplyCommonColumnEditProperties($editColumn);
            $grid->AddEditColumn($editColumn);
            
            //
            // Edit column for cell_heights field
            //
            $editor = new TextEdit('cell_heights_edit');
            $editColumn = new CustomEditColumn('Altezze celle (mm)', 'cell_heights', $editor, $this->dataset);
            $editColumn->setVisible(false);
            $validator = new RequiredValidator(StringUtils::Format($this->GetLocalizerCaptions()->GetMessageString('RequiredValidationMessage'), $editColumn->GetCaption()));
            $editor->GetValidatorCollection()->AddValidator($validator);
            $editColumn->setAllowListCellEdit(false);
            $editColumn->setAllowSingleViewCellEdit(false);
            $this->ApplyCommonColumnEditProperties($editColumn);
            $grid->AddEditColumn($editColumn);
            
            //
            // Edit column for width_mm field
            //
            $editor = new TextEdit('width_mm_edit');
            $editColumn = new CustomEditColumn('Larghezza (mm)', 'width_mm', $editor, $this->dataset);
            $validator = new RequiredValidator(StringUtils::Format($this->GetLocalizerCaptions()->GetMessageString('RequiredValidationMessage'), $editColumn->GetCaption()));
            $editor->GetValidatorCollection()->AddValidator($validator);
            $editColumn->setAllowListCellEdit(false);
            $editColumn->setAllowSingleViewCellEdit(false);
            $this->ApplyCommonColumnEditProperties($editColumn);
            $grid->AddEditColumn($editColumn);
            
            //
            // Edit column for depth_mm field
            //
            $editor = new TextEdit('depth_mm_edit');
            $editColumn = new CustomEditColumn('Profondità (mm)', 'depth_mm', $editor, $this->dataset);
            $validator = new RequiredValidator(StringUtils::Format($this->GetLocalizerCaptions()->GetMessageString('RequiredValidationMessage'), $editColumn->GetCaption()));
            $editor->GetValidatorCollection()->AddValidator($validator);
            $editColumn->setAllowListCellEdit(false);
            $editColumn->setAllowSingleViewCellEdit(false);
            $this->ApplyCommonColumnEditProperties($editColumn);
            $grid->AddEditColumn($editColumn);
            
            //
            // Edit column for starting_height field
            //
            $editor = new TextEdit('starting_height_edit');
            $editColumn = new CustomEditColumn('Altezza iniziale (mm)', 'starting_height', $editor, $this->dataset);
            $validator = new RequiredValidator(StringUtils::Format($this->GetLocalizerCaptions()->GetMessageString('RequiredValidationMessage'), $editColumn->GetCaption()));
            $editor->GetValidatorCollection()->AddValidator($validator);
            $editColumn->setAllowListCellEdit(false);
            $editColumn->setAllowSingleViewCellEdit(false);
            $this->ApplyCommonColumnEditProperties($editColumn);
            $grid->AddEditColumn($editColumn);
            
            //
            // Edit column for remarks field
            //
            $editor = new TextAreaEdit('remarks_edit', 50, 8);
            $editColumn = new CustomEditColumn('Note', 'remarks', $editor, $this->dataset);
            $editColumn->SetAllowSetToNull(true);
            $editColumn->setAllowListCellEdit(false);
            $editColumn->setAllowSingleViewCellEdit(false);
            $this->ApplyCommonColumnEditProperties($editColumn);
            $grid->AddEditColumn($editColumn);

	        //
            // Edit column for check_special_insert field
            //
            $editor = new CheckBox('check_special_insert_edit');
            $editColumn = new CustomEditColumn('Check Special Insert', 'check_special_insert', $editor, $this->dataset);
            $editColumn->SetAllowSetToNull(true);
            $editColumn->setAllowListCellEdit(false);
            $editColumn->setAllowSingleViewCellEdit(false);
            $this->ApplyCommonColumnEditProperties($editColumn);
            $grid->AddEditColumn($editColumn);

            //
            // Edit column for special_insert_data field
            //
            $editor = new TextEdit('special_insert_data_edit');
            $editColumn = new CustomEditColumn('Special Insert Data', 'special_insert_data', $editor, $this->dataset);
            $editColumn->SetAllowSetToNull(true);
            $editColumn->setAllowListCellEdit(false);
            $editColumn->setAllowSingleViewCellEdit(false);
            $this->ApplyCommonColumnEditProperties($editColumn);
            $grid->AddEditColumn($editColumn);
        }
    
        protected function AddMultiEditColumns(Grid $grid)
        {
            //
            // Edit column for column_no field
            //
            $editor = new TextEdit('column_no_edit');
            $editColumn = new CustomEditColumn('No° Col', 'column_no', $editor, $this->dataset);
            $validator = new RequiredValidator(StringUtils::Format($this->GetLocalizerCaptions()->GetMessageString('RequiredValidationMessage'), $editColumn->GetCaption()));
            $editor->GetValidatorCollection()->AddValidator($validator);
            $this->ApplyCommonColumnEditProperties($editColumn);
            $grid->AddMultiEditColumn($editColumn);
            
            //
            // Edit column for row_no field
            //
            $editor = new TextEdit('row_no_edit');
            $editColumn = new CustomEditColumn('No° Riga', 'row_no', $editor, $this->dataset);
            $validator = new RequiredValidator(StringUtils::Format($this->GetLocalizerCaptions()->GetMessageString('RequiredValidationMessage'), $editColumn->GetCaption()));
            $editor->GetValidatorCollection()->AddValidator($validator);
            $this->ApplyCommonColumnEditProperties($editColumn);
            $grid->AddMultiEditColumn($editColumn);
            
            //
            // Edit column for cells field
            //
            $editor = new SpinEdit('cells_edit');
            $editColumn = new CustomEditColumn('No° Celle', 'cells', $editor, $this->dataset);
            $validator = new RequiredValidator(StringUtils::Format($this->GetLocalizerCaptions()->GetMessageString('RequiredValidationMessage'), $editColumn->GetCaption()));
            $editor->GetValidatorCollection()->AddValidator($validator);
            $this->ApplyCommonColumnEditProperties($editColumn);
            $grid->AddMultiEditColumn($editColumn);
            
            //
            // Edit column for cell_heights field
            //
            $editor = new TextEdit('cell_heights_edit');
            $editColumn = new CustomEditColumn('Altezze celle (mm)', 'cell_heights', $editor, $this->dataset);
            $editColumn->setVisible(false);
            $validator = new RequiredValidator(StringUtils::Format($this->GetLocalizerCaptions()->GetMessageString('RequiredValidationMessage'), $editColumn->GetCaption()));
            $editor->GetValidatorCollection()->AddValidator($validator);
            $this->ApplyCommonColumnEditProperties($editColumn);
            $grid->AddMultiEditColumn($editColumn);
            
            //
            // Edit column for width_mm field
            //
            $editor = new TextEdit('width_mm_edit');
            $editColumn = new CustomEditColumn('Larghezza (mm)', 'width_mm', $editor, $this->dataset);
            $validator = new RequiredValidator(StringUtils::Format($this->GetLocalizerCaptions()->GetMessageString('RequiredValidationMessage'), $editColumn->GetCaption()));
            $editor->GetValidatorCollection()->AddValidator($validator);
            $this->ApplyCommonColumnEditProperties($editColumn);
            $grid->AddMultiEditColumn($editColumn);
            
            //
            // Edit column for depth_mm field
            //
            $editor = new TextEdit('depth_mm_edit');
            $editColumn = new CustomEditColumn('Profondità (mm)', 'depth_mm', $editor, $this->dataset);
            $validator = new RequiredValidator(StringUtils::Format($this->GetLocalizerCaptions()->GetMessageString('RequiredValidationMessage'), $editColumn->GetCaption()));
            $editor->GetValidatorCollection()->AddValidator($validator);
            $this->ApplyCommonColumnEditProperties($editColumn);
            $grid->AddMultiEditColumn($editColumn);
            
            //
            // Edit column for starting_height field
            //
            $editor = new TextEdit('starting_height_edit');
            $editColumn = new CustomEditColumn('Altezza iniziale (mm)', 'starting_height', $editor, $this->dataset);
            $validator = new RequiredValidator(StringUtils::Format($this->GetLocalizerCaptions()->GetMessageString('RequiredValidationMessage'), $editColumn->GetCaption()));
            $editor->GetValidatorCollection()->AddValidator($validator);
            $this->ApplyCommonColumnEditProperties($editColumn);
            $grid->AddMultiEditColumn($editColumn);
            
            //
            // Edit column for remarks field
            //
            $editor = new TextAreaEdit('remarks_edit', 50, 8);
            $editColumn = new CustomEditColumn('Note', 'remarks', $editor, $this->dataset);
            $editColumn->SetAllowSetToNull(true);
            $this->ApplyCommonColumnEditProperties($editColumn);
            $grid->AddMultiEditColumn($editColumn);

	        //
            // Edit column for check_special_insert field
            //
            $editor = new CheckBox('check_special_insert_edit');
            $editColumn = new CustomEditColumn('Check Special Insert', 'check_special_insert', $editor, $this->dataset);
            $editColumn->SetAllowSetToNull(true);
            $this->ApplyCommonColumnEditProperties($editColumn);
            $grid->AddMultiEditColumn($editColumn);

            //
            // Edit column for special_insert_data field
            //
            $editor = new TextEdit('special_insert_data_edit');
            $editColumn = new CustomEditColumn('Special Insert Data', 'special_insert_data', $editor, $this->dataset);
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
            // Edit column for column_no field
            //
            $editor = new TextEdit('column_no_edit');
            $editColumn = new CustomEditColumn('No° Col', 'column_no', $editor, $this->dataset);
            $validator = new RequiredValidator(StringUtils::Format($this->GetLocalizerCaptions()->GetMessageString('RequiredValidationMessage'), $editColumn->GetCaption()));
            $editor->GetValidatorCollection()->AddValidator($validator);
            $this->ApplyCommonColumnEditProperties($editColumn);
            $grid->AddInsertColumn($editColumn);
            
            //
            // Edit column for row_no field
            //
            $editor = new TextEdit('row_no_edit');
            $editColumn = new CustomEditColumn('No° Riga', 'row_no', $editor, $this->dataset);
            $validator = new RequiredValidator(StringUtils::Format($this->GetLocalizerCaptions()->GetMessageString('RequiredValidationMessage'), $editColumn->GetCaption()));
            $editor->GetValidatorCollection()->AddValidator($validator);
            $this->ApplyCommonColumnEditProperties($editColumn);
            $grid->AddInsertColumn($editColumn);
            
            //
            // Edit column for cells field
            //
            $editor = new SpinEdit('cells_edit');
            $editColumn = new CustomEditColumn('No° Celle', 'cells', $editor, $this->dataset);
            $validator = new RequiredValidator(StringUtils::Format($this->GetLocalizerCaptions()->GetMessageString('RequiredValidationMessage'), $editColumn->GetCaption()));
            $editor->GetValidatorCollection()->AddValidator($validator);
            $this->ApplyCommonColumnEditProperties($editColumn);
            $grid->AddInsertColumn($editColumn);
            
            //
            // Edit column for cell_heights field
            //
            $editor = new TextEdit('cell_heights_edit');
            $editColumn = new CustomEditColumn('Altezze celle (mm)', 'cell_heights', $editor, $this->dataset);
            $editColumn->setVisible(false);
            $validator = new RequiredValidator(StringUtils::Format($this->GetLocalizerCaptions()->GetMessageString('RequiredValidationMessage'), $editColumn->GetCaption()));
            $editor->GetValidatorCollection()->AddValidator($validator);
            $this->ApplyCommonColumnEditProperties($editColumn);
            $grid->AddInsertColumn($editColumn);
            
            //
            // Edit column for width_mm field
            //
            $editor = new TextEdit('width_mm_edit');
            $editColumn = new CustomEditColumn('Larghezza (mm)', 'width_mm', $editor, $this->dataset);
            $validator = new RequiredValidator(StringUtils::Format($this->GetLocalizerCaptions()->GetMessageString('RequiredValidationMessage'), $editColumn->GetCaption()));
            $editor->GetValidatorCollection()->AddValidator($validator);
            $this->ApplyCommonColumnEditProperties($editColumn);
            $grid->AddInsertColumn($editColumn);
            
            //
            // Edit column for depth_mm field
            //
            $editor = new TextEdit('depth_mm_edit');
            $editColumn = new CustomEditColumn('Profondità (mm)', 'depth_mm', $editor, $this->dataset);
            $validator = new RequiredValidator(StringUtils::Format($this->GetLocalizerCaptions()->GetMessageString('RequiredValidationMessage'), $editColumn->GetCaption()));
            $editor->GetValidatorCollection()->AddValidator($validator);
            $this->ApplyCommonColumnEditProperties($editColumn);
            $grid->AddInsertColumn($editColumn);
            
            //
            // Edit column for starting_height field
            //
            $editor = new TextEdit('starting_height_edit');
            $editColumn = new CustomEditColumn('Altezza iniziale (mm)', 'starting_height', $editor, $this->dataset);
            $validator = new RequiredValidator(StringUtils::Format($this->GetLocalizerCaptions()->GetMessageString('RequiredValidationMessage'), $editColumn->GetCaption()));
            $editor->GetValidatorCollection()->AddValidator($validator);
            $this->ApplyCommonColumnEditProperties($editColumn);
            $grid->AddInsertColumn($editColumn);

	        //
            // Edit column for check_special_insert field
            //
            $editor = new CheckBox('check_special_insert_edit');
            $editColumn = new CustomEditColumn('Check Special Insert', 'check_special_insert', $editor, $this->dataset);
            $editColumn->SetAllowSetToNull(true);
            $this->ApplyCommonColumnEditProperties($editColumn);
            $grid->AddInsertColumn($editColumn);

            //
            // Edit column for special_insert_data field
            //
            $editor = new TextEdit('special_insert_data_edit');
            $editColumn = new CustomEditColumn('Special Insert Data', 'special_insert_data', $editor, $this->dataset);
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
            // View column for column_no field
            //
            $column = new NumberViewColumn('column_no', 'column_no', 'No° Col', $this->dataset);
            $column->SetOrderable(true);
            $column->setNumberAfterDecimal(0);
            $column->setThousandsSeparator(',');
            $column->setDecimalSeparator('');
            $grid->AddPrintColumn($column);
            
            //
            // View column for row_no field
            //
            $column = new NumberViewColumn('row_no', 'row_no', 'No° Riga', $this->dataset);
            $column->SetOrderable(true);
            $column->setNumberAfterDecimal(0);
            $column->setThousandsSeparator(',');
            $column->setDecimalSeparator('');
            $grid->AddPrintColumn($column);
            
            //
            // View column for hid field
            //
            $column = new TextViewColumn('hid', 'hid', 'Ind. Colonna', $this->dataset);
            $column->SetOrderable(true);
            $grid->AddPrintColumn($column);
            
            //
            // View column for cells field
            //
            $column = new NumberViewColumn('cells', 'cells', 'No° Celle', $this->dataset);
            $column->SetOrderable(true);
            $column->setNumberAfterDecimal(0);
            $column->setThousandsSeparator(',');
            $column->setDecimalSeparator('');
            $grid->AddPrintColumn($column);
            
            //
            // View column for cell_heights field
            //
            $column = new TextViewColumn('cell_heights', 'cell_heights', 'Altezze celle (mm)', $this->dataset);
            $column->SetOrderable(true);
            $grid->AddPrintColumn($column);
            
            //
            // View column for width_mm field
            //
            $column = new NumberViewColumn('width_mm', 'width_mm', 'Larghezza (mm)', $this->dataset);
            $column->SetOrderable(true);
            $column->setNumberAfterDecimal(0);
            $column->setThousandsSeparator('');
            $column->setDecimalSeparator('');
            $grid->AddPrintColumn($column);
            
            //
            // View column for depth_mm field
            //
            $column = new NumberViewColumn('depth_mm', 'depth_mm', 'Profondità (mm)', $this->dataset);
            $column->SetOrderable(true);
            $column->setNumberAfterDecimal(0);
            $column->setThousandsSeparator('');
            $column->setDecimalSeparator('');
            $grid->AddPrintColumn($column);
            
            //
            // View column for starting_height field
            //
            $column = new NumberViewColumn('starting_height', 'starting_height', 'Altezza iniziale (mm)', $this->dataset);
            $column->SetOrderable(true);
            $column->setNumberAfterDecimal(0);
            $column->setThousandsSeparator(',');
            $column->setDecimalSeparator('');
            $grid->AddPrintColumn($column);
            
            //
            // View column for auto_total_height field
            //
            $column = new NumberViewColumn('auto_total_height', 'auto_total_height', 'Altezza tot. (mm)', $this->dataset);
            $column->SetOrderable(true);
            $column->setNumberAfterDecimal(0);
            $column->setThousandsSeparator('');
            $column->setDecimalSeparator('.');
            $grid->AddPrintColumn($column);
            
            //
            // View column for auto_stepable_std_m2 field
            //
            $column = new NumberViewColumn('auto_stepable_std_m2', 'auto_stepable_std_m2', 'Calpestabile Std (m2)', $this->dataset);
            $column->SetOrderable(true);
            $column->setNumberAfterDecimal(2);
            $column->setThousandsSeparator(',');
            $column->setDecimalSeparator('.');
            $grid->AddPrintColumn($column);
            
            //
            // View column for auto_volume_m3 field
            //
            $column = new NumberViewColumn('auto_volume_m3', 'auto_volume_m3', 'Volume (m3)', $this->dataset);
            $column->SetOrderable(true);
            $column->setNumberAfterDecimal(2);
            $column->setThousandsSeparator(',');
            $column->setDecimalSeparator('.');
            $grid->AddPrintColumn($column);
            
            //
            // View column for remarks field
            //
            $column = new TextViewColumn('remarks', 'remarks', 'Note', $this->dataset);
            $column->SetOrderable(true);
            $column->SetMaxLength(75);
            $grid->AddPrintColumn($column);
        }
    
        protected function AddExportColumns(Grid $grid)
        {
            //
            // View column for column_no field
            //
            $column = new NumberViewColumn('column_no', 'column_no', 'No° Col', $this->dataset);
            $column->SetOrderable(true);
            $column->setNumberAfterDecimal(0);
            $column->setThousandsSeparator(',');
            $column->setDecimalSeparator('');
            $grid->AddExportColumn($column);
            
            //
            // View column for row_no field
            //
            $column = new NumberViewColumn('row_no', 'row_no', 'No° Riga', $this->dataset);
            $column->SetOrderable(true);
            $column->setNumberAfterDecimal(0);
            $column->setThousandsSeparator(',');
            $column->setDecimalSeparator('');
            $grid->AddExportColumn($column);
            
            //
            // View column for hid field
            //
            $column = new TextViewColumn('hid', 'hid', 'Ind. Colonna', $this->dataset);
            $column->SetOrderable(true);
            $grid->AddExportColumn($column);
            
            //
            // View column for cells field
            //
            $column = new NumberViewColumn('cells', 'cells', 'No° Celle', $this->dataset);
            $column->SetOrderable(true);
            $column->setNumberAfterDecimal(0);
            $column->setThousandsSeparator(',');
            $column->setDecimalSeparator('');
            $grid->AddExportColumn($column);
            
            //
            // View column for cell_heights field
            //
            $column = new TextViewColumn('cell_heights', 'cell_heights', 'Altezze celle (mm)', $this->dataset);
            $column->SetOrderable(true);
            $grid->AddExportColumn($column);
            
            //
            // View column for width_mm field
            //
            $column = new NumberViewColumn('width_mm', 'width_mm', 'Larghezza (mm)', $this->dataset);
            $column->SetOrderable(true);
            $column->setNumberAfterDecimal(0);
            $column->setThousandsSeparator('');
            $column->setDecimalSeparator('');
            $grid->AddExportColumn($column);
            
            //
            // View column for depth_mm field
            //
            $column = new NumberViewColumn('depth_mm', 'depth_mm', 'Profondità (mm)', $this->dataset);
            $column->SetOrderable(true);
            $column->setNumberAfterDecimal(0);
            $column->setThousandsSeparator('');
            $column->setDecimalSeparator('');
            $grid->AddExportColumn($column);
            
            //
            // View column for starting_height field
            //
            $column = new NumberViewColumn('starting_height', 'starting_height', 'Altezza iniziale (mm)', $this->dataset);
            $column->SetOrderable(true);
            $column->setNumberAfterDecimal(0);
            $column->setThousandsSeparator(',');
            $column->setDecimalSeparator('');
            $grid->AddExportColumn($column);
            
            //
            // View column for auto_total_height field
            //
            $column = new NumberViewColumn('auto_total_height', 'auto_total_height', 'Altezza tot. (mm)', $this->dataset);
            $column->SetOrderable(true);
            $column->setNumberAfterDecimal(0);
            $column->setThousandsSeparator('');
            $column->setDecimalSeparator('.');
            $grid->AddExportColumn($column);
            
            //
            // View column for auto_stepable_std_m2 field
            //
            $column = new NumberViewColumn('auto_stepable_std_m2', 'auto_stepable_std_m2', 'Calpestabile Std (m2)', $this->dataset);
            $column->SetOrderable(true);
            $column->setNumberAfterDecimal(2);
            $column->setThousandsSeparator(',');
            $column->setDecimalSeparator('.');
            $grid->AddExportColumn($column);
            
            //
            // View column for auto_volume_m3 field
            //
            $column = new NumberViewColumn('auto_volume_m3', 'auto_volume_m3', 'Volume (m3)', $this->dataset);
            $column->SetOrderable(true);
            $column->setNumberAfterDecimal(2);
            $column->setThousandsSeparator(',');
            $column->setDecimalSeparator('.');
            $grid->AddExportColumn($column);
            
            //
            // View column for remarks field
            //
            $column = new TextViewColumn('remarks', 'remarks', 'Note', $this->dataset);
            $column->SetOrderable(true);
            $column->SetMaxLength(75);
            $grid->AddExportColumn($column);
        }
    
        private function AddCompareColumns(Grid $grid)
        {
            //
            // View column for column_no field
            //
            $column = new NumberViewColumn('column_no', 'column_no', 'No° Col', $this->dataset);
            $column->SetOrderable(true);
            $column->setNumberAfterDecimal(0);
            $column->setThousandsSeparator(',');
            $column->setDecimalSeparator('');
            $grid->AddCompareColumn($column);
            
            //
            // View column for row_no field
            //
            $column = new NumberViewColumn('row_no', 'row_no', 'No° Riga', $this->dataset);
            $column->SetOrderable(true);
            $column->setNumberAfterDecimal(0);
            $column->setThousandsSeparator(',');
            $column->setDecimalSeparator('');
            $grid->AddCompareColumn($column);
            
            //
            // View column for hid field
            //
            $column = new TextViewColumn('hid', 'hid', 'Ind. Colonna', $this->dataset);
            $column->SetOrderable(true);
            $grid->AddCompareColumn($column);
            
            //
            // View column for cells field
            //
            $column = new NumberViewColumn('cells', 'cells', 'No° Celle', $this->dataset);
            $column->SetOrderable(true);
            $column->setNumberAfterDecimal(0);
            $column->setThousandsSeparator(',');
            $column->setDecimalSeparator('');
            $grid->AddCompareColumn($column);
            
            //
            // View column for cell_heights field
            //
            $column = new TextViewColumn('cell_heights', 'cell_heights', 'Altezze celle (mm)', $this->dataset);
            $column->SetOrderable(true);
            $grid->AddCompareColumn($column);
            
            //
            // View column for width_mm field
            //
            $column = new NumberViewColumn('width_mm', 'width_mm', 'Larghezza (mm)', $this->dataset);
            $column->SetOrderable(true);
            $column->setNumberAfterDecimal(0);
            $column->setThousandsSeparator('');
            $column->setDecimalSeparator('');
            $grid->AddCompareColumn($column);
            
            //
            // View column for depth_mm field
            //
            $column = new NumberViewColumn('depth_mm', 'depth_mm', 'Profondità (mm)', $this->dataset);
            $column->SetOrderable(true);
            $column->setNumberAfterDecimal(0);
            $column->setThousandsSeparator('');
            $column->setDecimalSeparator('');
            $grid->AddCompareColumn($column);
            
            //
            // View column for starting_height field
            //
            $column = new NumberViewColumn('starting_height', 'starting_height', 'Altezza iniziale (mm)', $this->dataset);
            $column->SetOrderable(true);
            $column->setNumberAfterDecimal(0);
            $column->setThousandsSeparator(',');
            $column->setDecimalSeparator('');
            $grid->AddCompareColumn($column);
            
            //
            // View column for auto_total_height field
            //
            $column = new NumberViewColumn('auto_total_height', 'auto_total_height', 'Altezza tot. (mm)', $this->dataset);
            $column->SetOrderable(true);
            $column->setNumberAfterDecimal(0);
            $column->setThousandsSeparator('');
            $column->setDecimalSeparator('.');
            $grid->AddCompareColumn($column);
            
            //
            // View column for auto_stepable_std_m2 field
            //
            $column = new NumberViewColumn('auto_stepable_std_m2', 'auto_stepable_std_m2', 'Calpestabile Std (m2)', $this->dataset);
            $column->SetOrderable(true);
            $column->setNumberAfterDecimal(2);
            $column->setThousandsSeparator(',');
            $column->setDecimalSeparator('.');
            $grid->AddCompareColumn($column);
            
            //
            // View column for auto_volume_m3 field
            //
            $column = new NumberViewColumn('auto_volume_m3', 'auto_volume_m3', 'Volume (m3)', $this->dataset);
            $column->SetOrderable(true);
            $column->setNumberAfterDecimal(2);
            $column->setThousandsSeparator(',');
            $column->setDecimalSeparator('.');
            $grid->AddCompareColumn($column);
            
            //
            // View column for remarks field
            //
            $column = new TextViewColumn('remarks', 'remarks', 'Note', $this->dataset);
            $column->SetOrderable(true);
            $column->SetMaxLength(75);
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
            $grid->SetInsertClientValidationScript('// Ottieni il form context dalla validation
              var $form = getFormContextFromValidation();
              
              if (!$form || $form.length === 0) {
                console.error("Impossibile trovare il form context in validation");
                // Fallback: raccogli tutti i cell-height-input nella pagina (non ideale ma sicuro)
                var cellHeights = [];
                $(\'.cell-height-input\').each(function() {
                  var val = $(this).val();
                  if (val && /^[0-9]+$/.test(val)) {
                    cellHeights.push(val);
                  }
                });
                
                if (cellHeights.length > 0) {
                  fieldValues[\'cell_heights_edit\'] = cellHeights.join(\',\');
                }
                
                return true; // Permetti il submit
              }
              
              console.log("Form context found for validation, ID:", $form.attr(\'id\') || \'no-id\');
              
              var cellHeights = [];
              $(\'.cell-height-input\', $form).each(function() {
                var val = $(this).val();
                if (val && /^[0-9]+$/.test(val)) {
                  cellHeights.push(val);
                }
              });
              var cellHeightsString = cellHeights.join(\',\');
              fieldValues[\'cell_heights_edit\'] = cellHeightsString;
              
              var cellCount = parseInt(fieldValues[\'cells\']) || 0;
              
              if (cellCount > 0) {
                var cellValues = cellHeightsString.split(\',\').filter(function(val) {
                  return val.trim() !== \'\';
                });
                
                for (var i = 0; i < cellValues.length; i++) {
                  if (!(/^[0-9]+$/.test(cellValues[i]))) {
                    errorInfo.SetMessage(\'Tutte le altezze celle devono essere numeri interi (senza decimali).\');
                    return false;
                  }
                  
                  var numValue = parseInt(cellValues[i]);
                  if (isNaN(numValue) || numValue < 0) {
                    errorInfo.SetMessage(\'Tutte le altezze celle devono essere numeri interi positivi.\');
                    return false;
                  }
                }
                
                if (cellValues.length !== cellCount) {
                  errorInfo.SetMessage(\'Tutte le altezze celle devono essere numeri interi (senza decimali).\');
                  return false;
                }
              }
              
              return true;');
            
            $grid->SetEditClientValidationScript('// Ottieni il form context dalla validation
              var $form = getFormContextFromValidation();
              
              if (!$form || $form.length === 0) {
                console.error("Impossibile trovare il form context in validation");
                // Fallback: raccogli tutti i cell-height-input nella pagina (non ideale ma sicuro)
                var cellHeights = [];
                $(\'.cell-height-input\').each(function() {
                  var val = $(this).val();
                  if (val && /^[0-9]+$/.test(val)) {
                    cellHeights.push(val);
                  }
                });
                
                if (cellHeights.length > 0) {
                  fieldValues[\'cell_heights_edit\'] = cellHeights.join(\',\');
                }
                
                return true; // Permetti il submit
              }
              
              console.log("Form context found for validation, ID:", $form.attr(\'id\') || \'no-id\');
              
              var cellHeights = [];
              $(\'.cell-height-input\', $form).each(function() {
                var val = $(this).val();
                if (val && /^[0-9]+$/.test(val)) {
                  cellHeights.push(val);
                }
              });
              var cellHeightsString = cellHeights.join(\',\');
              fieldValues[\'cell_heights_edit\'] = cellHeightsString;
              
              var cellCount = parseInt(fieldValues[\'cells\']) || 0;
              
              if (cellCount > 0) {
                var cellValues = cellHeightsString.split(\',\').filter(function(val) {
                  return val.trim() !== \'\';
                });
                
                for (var i = 0; i < cellValues.length; i++) {
                  if (!(/^[0-9]+$/.test(cellValues[i]))) {
                    errorInfo.SetMessage(\'Tutte le altezze celle devono essere numeri interi (senza decimali).\');
                    return false;
                  }
                  
                  var numValue = parseInt(cellValues[i]);
                  if (isNaN(numValue) || numValue < 0) {
                    errorInfo.SetMessage(\'Tutte le altezze celle devono essere numeri interi positivi.\');
                    return false;
                  }
                }
                
                if (cellValues.length !== cellCount) {
                  errorInfo.SetMessage(\'Tutte le altezze celle devono essere numeri interi (senza decimali).\');
                  return false;
                }
              }
              
              return true;');
            
            $grid->SetInsertClientEditorValueChangedScript('// MARCA L\'INPUT CHE STA CAMBIANDO
            $(document).on(\'change input\', \'input[data-field-name="cells"]\', function() {
              // Rimuovi tutti i marker precedenti
              $(\'input[data-field-name="cells"]\').removeAttr(\'data-just-changed\');
              // Marca questo input come appena modificato
              $(this).attr(\'data-just-changed\', \'true\');
            });
            
            // MARCA L\'INPUT CHE STA CAMBIANDO - ANCHE PER CHECK_SPECIAL_INSERT
            $(document).on(\'change input\', \'input[data-field-name="check_special_insert"]\', function() {
              // Rimuovi tutti i marker precedenti
              $(\'input[data-field-name="check_special_insert"]\').removeAttr(\'data-just-changed\');
              // Marca questo input come appena modificato
              $(this).attr(\'data-just-changed\', \'true\');
            });
            
            if (sender.getFieldName() == \'cells\') {
                var value = sender.getValue();
                var cellCount = parseInt(value);
                
                console.log("Value:", value);
                console.log("Parsed cell count:", cellCount);
                
                // USA DIRETTAMENTE IL FORM DEL SENDER
                var $form = getFormContextFromSender(sender);
                
                if (!$form || $form.length === 0) {
                  console.error("Impossibile trovare il form context");
                  return;
                }
                
                console.log("Form context found, ID:", $form.attr(\'id\') || \'no-id\');
                
                // Aggiungi gli stili (se non già presenti)
                addCustomStyles();
                
                // Prova a preservare i valori esistenti se presenti
                var existingCellHeights = null;
                var hiddenField = $(\'input[name="cell_heights_edit"]\', $form);
                if (hiddenField.length > 0 && hiddenField.val()) {
                  existingCellHeights = hiddenField.val();
                }
                
                generateDynamicCellRows(cellCount, existingCellHeights, $form);
              }







              
            
            
            
             function updateCustomSpecialInsertFieldsWithEditors(sender) {
                // Questa funzione viene chiamata da OnInsertFormEditorValueChanged
                // dove \'editors\' è disponibile
                var isEnabled = editors[\'check_special_insert\'].getValue() == true;
                
                // USA LO STESSO APPROCCIO DI getFormContextFromSender
                var $form = getFormContextFromSender(sender);
                
                if (!$form || $form.length === 0) {
                    console.error("⚠️ Form non trovato per check_special_insert");
                    return;
                }
                
                console.log("������ Checkbox changed:", isEnabled, "per form:", $form.attr(\'id\'));
                toggleSpecialInsertCustomFields(isEnabled, $form);
                
                if (!isEnabled) {
                    // Se disabilitato, resetta tutto SOLO IN QUESTO FORM usando DOM diretto
                    var $specialInsertInput = $form.find(\'input[name*="special_insert_data"]\');
                    $specialInsertInput.val(\'\');
                    
                    // Riabilita campi principali SOLO IN QUESTO FORM
                    var $columnInput = $form.find(\'input[data-field-name="column_no"]\');
                    var $rowInput = $form.find(\'input[data-field-name="row_no"]\');
                    
                    $columnInput.prop(\'disabled\', false);
                    $columnInput.val(\'\'); // Reset valore
                    $rowInput.prop(\'disabled\', false);
                    $rowInput.val(\'\'); // Reset valore
                    
                    $columnInput.closest(\'.col-input\').next(\'.error-message, .text-danger\').hide();
                    $rowInput.closest(\'.col-input\').next(\'.error-message, .text-danger\').hide();
                    
                    // NON USARE editors per il reset - causa modifiche globali!
                    // editors[\'column_no\'].setValue(null);  // ❌ RIMUOVI QUESTA RIGA
                    // editors[\'row_no\'].setValue(null);     // ❌ RIMUOVI QUESTA RIGA
                    // editors[\'special_insert_data\'].setValue(null); // ❌ RIMUOVI QUESTA RIGA
                    
                    console.log("✅ Campi resettati SOLO per form:", $form.attr(\'id\'));
                } else {
                    // Se abilitato, resetta i valori SOLO IN QUESTO FORM
                    var $specialInsertInput = $form.find(\'input[name*="special_insert_data"]\');
                    var $columnInput = $form.find(\'input[data-field-name="column_no"]\');
                    var $rowInput = $form.find(\'input[data-field-name="row_no"]\');
                    
                    $specialInsertInput.val(\'\');
                    $columnInput.val(\'\');
                    $rowInput.val(\'\');
                    
                    // Verifica lo stato corrente dei select IN QUESTO FORM
                    var posCol = $form.find(\'.spec-posizione-col\').val();
                    var posRow = $form.find(\'.spec-posizione-row\').val();
                    
                    if (posCol) {
                        handlePosizioneChange(\'colonna\', posCol, $form);
                    } else {
                        // Default: disabilita SOLO IN QUESTO FORM
                        $columnInput.prop(\'disabled\', true);
                    }
                    
                    if (posRow) {
                        handlePosizioneChange(\'riga\', posRow, $form);
                    } else {
                        // Default: disabilita SOLO IN QUESTO FORM
                        $rowInput.prop(\'disabled\', true);
                    }
                    
                    console.log("✅ Campi abilitati SOLO per form:", $form.attr(\'id\'));
                }
            }
            
            // Chiamata nell\'event handler
            if (sender.getFieldName() == \'check_special_insert\') {
                updateCustomSpecialInsertFieldsWithEditors(sender);
            }');
            
            $grid->SetEditClientEditorValueChangedScript('// MARCA L\'INPUT CHE STA CAMBIANDO
            $(document).on(\'change input\', \'input[data-field-name="cells"]\', function() {
              // Rimuovi tutti i marker precedenti
              $(\'input[data-field-name="cells"]\').removeAttr(\'data-just-changed\');
              // Marca questo input come appena modificato
              $(this).attr(\'data-just-changed\', \'true\');
            });
            
            // MARCA L\'INPUT CHE STA CAMBIANDO - PER CHECK_SPECIAL_INSERT
            $(document).on(\'change input\', \'input[data-field-name="check_special_insert"]\', function() {
              // Rimuovi tutti i marker precedenti
              $(\'input[data-field-name="check_special_insert"]\').removeAttr(\'data-just-changed\');
              // Marca questo input come appena modificato
              $(this).attr(\'data-just-changed\', \'true\');
            });
            
            if (sender.getFieldName() == \'cells\') {
                var value = sender.getValue();
                var cellCount = parseInt(value);
                
                console.log("Value:", value);
                console.log("Parsed cell count:", cellCount);
                
                // USA DIRETTAMENTE IL FORM DEL SENDER
                var $form = getFormContextFromSender(sender);
                
                if (!$form || $form.length === 0) {
                  console.error("Impossibile trovare il form context");
                  return;
                }
                
                console.log("Form context found, ID:", $form.attr(\'id\') || \'no-id\');
                
                // Aggiungi gli stili (se non già presenti)
                addCustomStyles();
                
                // Prova a preservare i valori esistenti se presenti
                var existingCellHeights = null;
                var hiddenField = $(\'input[name="cell_heights_edit"]\', $form);
                if (hiddenField.length > 0 && hiddenField.val()) {
                  existingCellHeights = hiddenField.val();
                }
                
                generateDynamicCellRows(cellCount, existingCellHeights, $form);
              }
            
            
            
            
            
            
            
            function updateCustomSpecialInsertFieldsEdit(sender) {
                // Trova il form corretto usando il sender
                var $form = getFormContextFromSender(sender);
                
                if (!$form || $form.length === 0) {
                    console.error("⚠️ Form non trovato per check_special_insert");
                    return;
                }
                
                var isEnabled = editors[\'check_special_insert\'].getValue() == true;
                console.log("������ Checkbox changed:", isEnabled, "per form:", $form.attr(\'id\'));
                
                toggleSpecialInsertCustomFields(isEnabled, $form);
                
                if (!isEnabled) {
                    // Reset solo nel form specifico usando DOM
                    var $specialInsertInput = $form.find(\'input[name*="special_insert_data"]\');
                    $specialInsertInput.val(\'\');
                    
                    // Reset anche i campi custom usando le classi
                    var posColField = $form.find(\'.spec-posizione-col\');
                    var numColField = $form.find(\'.spec-numero-col\');
                    var posRowField = $form.find(\'.spec-posizione-row\');
                    var numRowField = $form.find(\'.spec-numero-row\');
                    
                    if (posColField.length > 0) posColField.val(\'\');
                    if (numColField.length > 0) numColField.val(\'\');
                    if (posRowField.length > 0) posRowField.val(\'\');
                    if (numRowField.length > 0) numRowField.val(\'\');
                    
                    // Riabilita campi principali SOLO IN QUESTO FORM
                    var $columnInput = $form.find(\'input[data-field-name="column_no"]\');
                    var $rowInput = $form.find(\'input[data-field-name="row_no"]\');
                    
                    $columnInput.prop(\'disabled\', false);
                    $columnInput.val(\'\');
                    $rowInput.prop(\'disabled\', false);
                    $rowInput.val(\'\');
                    
                    $columnInput.closest(\'.col-input\').next(\'.error-message, .text-danger\').hide();
                    $rowInput.closest(\'.col-input\').next(\'.error-message, .text-danger\').hide();
                    
                    console.log("✅ Campi resettati SOLO per form:", $form.attr(\'id\'));
                } else {
                    // Se abilitato, resetta i valori SOLO IN QUESTO FORM
                    var $specialInsertInput = $form.find(\'input[name*="special_insert_data"]\');
                    var $columnInput = $form.find(\'input[data-field-name="column_no"]\');
                    var $rowInput = $form.find(\'input[data-field-name="row_no"]\');
                    
                    $specialInsertInput.val(\'\');
                    $columnInput.val(\'\');
                    $rowInput.val(\'\');
                    
                    // Verifica lo stato corrente dei select IN QUESTO FORM
                    var posCol = $form.find(\'.spec-posizione-col\').val();
                    var posRow = $form.find(\'.spec-posizione-row\').val();
                    
                    if (posCol) {
                        handlePosizioneChange(\'colonna\', posCol, $form);
                    } else {
                        // Default: disabilita SOLO IN QUESTO FORM
                        $columnInput.prop(\'disabled\', true);
                    }
                    
                    if (posRow) {
                        handlePosizioneChange(\'riga\', posRow, $form);
                    } else {
                        // Default: disabilita SOLO IN QUESTO FORM
                        $rowInput.prop(\'disabled\', true);
                    }
                    
                    console.log("✅ Campi abilitati SOLO per form:", $form.attr(\'id\'));
                }
            }
            
            if (sender.getFieldName() == \'check_special_insert\') {
                updateCustomSpecialInsertFieldsEdit(sender);
            }');
            
            $grid->SetInsertClientFormLoadedScript('// Aggiungi gli stili personalizzati
              addCustomStyles();
              
              // Funzione per inizializzare con retry
              function initializeWithRetry(retryCount) {
                retryCount = retryCount || 0;
                
                var $form = getFormContextFromEditors(editors, retryCount);
                
                if ($form === \'RETRY\' && retryCount < 3) {
                  // Riprova dopo un breve delay
                  setTimeout(function() {
                    initializeWithRetry(retryCount + 1);
                  }, 100);
                  return;
                }
                
                if (!$form || $form.length === 0) {
                  console.error("Impossibile trovare il form context dopo tutti i tentativi");
                  return;
                }
                
                console.log("Form context found, ID:", $form.attr(\'id\') || \'no-id\');
                
                // Genera i campi dinamici se cells > 0 al caricamento
                var initialCellCount = parseInt(editors[\'cells\'].getValue()) || 0;
                if (initialCellCount > 0) {
                  var existingCellHeights = editors[\'cell_heights\'] ? editors[\'cell_heights\'].getValue() : \'\';
                  generateDynamicCellRows(initialCellCount, existingCellHeights, $form);
                }
              }
              
              // Avvia l\'inizializzazione con retry
              initializeWithRetry(0);
              
            
            
            
            
            
            
            
            // === INIETTA I CAMPI CUSTOM ===
            console.log("������ OnInsertFormLoaded inizia, tento iniezione...");
            
            // Trova il form context corrente
            var $currentForm = $(\'form:visible\').has(\'input[data-field-name="check_special_insert"]\').last();
            
            // Tentativi multipli con retry
            var retryCount = 0;
            var maxRetries = 5;
            var retryInterval = setInterval(function() {
                retryCount++;
                console.log("Tentativo #" + retryCount + " per form:", $currentForm.attr(\'id\'));
                
                var injected = injectSpecialInsertCustomFields($currentForm[0]);
                
                if (injected || retryCount >= maxRetries) {
                    clearInterval(retryInterval);
                    
                    if (injected) {
                // Sincronizza stato checkbox dopo iniezione
                setTimeout(function() {
                    // Usa direttamente l\'input checkbox del form
                    var $checkbox = $currentForm.find(\'input[data-field-name="check_special_insert"]\');
                    var isChecked = $checkbox.prop(\'checked\') || (editors[\'check_special_insert\'] && editors[\'check_special_insert\'].getValue() == true);
                    
                    if (typeof toggleSpecialInsertCustomFields === \'function\') {
                        toggleSpecialInsertCustomFields(isChecked, $currentForm);
                    }
                    
                    // Se checkbox attiva, verifica stato iniziale dei select
                    if (isChecked) {
                        var posCol = $currentForm.find(\'.spec-posizione-col\').val();
                        var posRow = $currentForm.find(\'.spec-posizione-row\').val();
                        
                        if (posCol) {
                            handlePosizioneChange(\'colonna\', posCol, $currentForm);
                        }
                        if (posRow) {
                            handlePosizioneChange(\'riga\', posRow, $currentForm);
                        }
                    }
                    
                    console.log("������ OnInsertFormLoaded - Checkbox:", isChecked, "per form:", $currentForm.attr(\'id\'));
                }, 200);
            }
                }
            }, 300);');
            
            $grid->SetEditClientFormLoadedScript('// Aggiungi gli stili personalizzati
              addCustomStyles();
              
              // Funzione per inizializzare con retry
              function initializeWithRetry(retryCount) {
                retryCount = retryCount || 0;
                
                var $form = getFormContextFromEditors(editors, retryCount);
                
                if ($form === \'RETRY\' && retryCount < 3) {
                  // Riprova dopo un breve delay
                  setTimeout(function() {
                    initializeWithRetry(retryCount + 1);
                  }, 100);
                  return;
                }
                
                if (!$form || $form.length === 0) {
                  console.error("Impossibile trovare il form context dopo tutti i tentativi");
                  return;
                }
                
                console.log("Form context found, ID:", $form.attr(\'id\') || \'no-id\');
                
                // Genera i campi dinamici se cells > 0 al caricamento
                var initialCellCount = parseInt(editors[\'cells\'].getValue()) || 0;
                if (initialCellCount > 0) {
                  var existingCellHeights = editors[\'cell_heights\'] ? editors[\'cell_heights\'].getValue() : \'\';
                  generateDynamicCellRows(initialCellCount, existingCellHeights, $form);
                }
              }
              
              // Avvia l\'inizializzazione con retry
               initializeWithRetry(0);
              
            
            
            
            
            
            
            
            
            
            
            
            
            // === INIETTA I CAMPI CUSTOM E POPOLA DAI DATI ESISTENTI ===
            console.log("������ OnEditFormLoaded inizia, tento iniezione...");
            
            // Trova il form context corrente
            var $currentForm = $(\'form:visible\').has(\'input[data-field-name="check_special_insert"]\').last();
            
            var retryCount = 0;
            var maxRetries = 5;
            var retryInterval = setInterval(function() {
                retryCount++;
                console.log("Tentativo #" + retryCount + " per form:", $currentForm.attr(\'id\'));
                
                var injected = injectSpecialInsertCustomFields($currentForm[0]);
                
                if (injected || retryCount >= maxRetries) {
                    clearInterval(retryInterval);
                    
                    if (injected) {
                        // Dopo l\'iniezione, popola i campi dal JSON esistente
                        setTimeout(function() {
                            var isChecked = editors[\'check_special_insert\'].getValue() == true;
                            var jsonValue = editors[\'special_insert_data\'].getValue();
                            
                            console.log("������ OnEditFormLoaded - Checkbox:", isChecked, "JSON:", jsonValue);
                            
                            if (jsonValue && jsonValue.trim() !== \'\') {
                                try {
                                    var data = JSON.parse(jsonValue);
                                    
                                    // Il JSON è un array: [colData, rowData]
                                    // colData = { posizione: "prima"/"dopo"/"manuale", tipo: "colonna", numero?: 123 }
                                    // rowData = { posizione: "prima"/"dopo"/"manuale", tipo: "riga", numero?: 456 }
                                    
                                    if (Array.isArray(data) && data.length === 2) {
                                        var colData = data.find(function(d) { return d.tipo === \'colonna\'; });
                                        var rowData = data.find(function(d) { return d.tipo === \'riga\'; });
                                        
                                        // Popola campi COLONNA
                                        if (colData) {
                                            var posColField = $currentForm.find(\'.spec-posizione-col\');
                                            var numColField = $currentForm.find(\'.spec-numero-col\');
                                            
                                            if (posColField.length > 0) {
                                                posColField.val(colData.posizione || \'\');
                                            }
                                            
                                            if (numColField.length > 0 && colData.numero !== undefined) {
                                                numColField.val(colData.numero);
                                            }
                                            
                                            // Applica la logica di enable/disable
                                            if (colData.posizione) {
                                                handlePosizioneChange(\'colonna\', colData.posizione, $currentForm);
                                            }
                                            
                                            console.log("✅ Campi COLONNA popolati:", colData);
                                        }
                                        
                                        // Popola campi RIGA
                                        if (rowData) {
                                            var posRowField = $currentForm.find(\'.spec-posizione-row\');
                                            var numRowField = $currentForm.find(\'.spec-numero-row\');
                                            
                                            if (posRowField.length > 0) {
                                                posRowField.val(rowData.posizione || \'\');
                                            }
                                            
                                            if (numRowField.length > 0 && rowData.numero !== undefined) {
                                                numRowField.val(rowData.numero);
                                            }
                                            
                                            // Applica la logica di enable/disable
                                            if (rowData.posizione) {
                                                handlePosizioneChange(\'riga\', rowData.posizione, $currentForm);
                                            }
                                            
                                            console.log("✅ Campi RIGA popolati:", rowData);
                                        }
                                    }
                                } catch (e) {
                                    console.error("❌ Errore parsing JSON:", e);
                                }
                            }
                            
                            // Mostra/nascondi in base al checkbox
                            if (typeof toggleSpecialInsertCustomFields === \'function\') {
                                toggleSpecialInsertCustomFields(isChecked, $currentForm);
                            }
                            
                        }, 300);
                    }
                }
            }, 300);');
        }

        protected function doRegisterHandlers() {
            
            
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
		$customHtmlHeaderText = '<script>
			// ============================================
// FUNZIONI COMUNI PER GESTIONE CAMPI DINAMICI
// ============================================

function addCustomStyles() {
  if (!$(\'#customPlaceholderStyle\').length) {
    $(\'head\').append(`
      <style id="customPlaceholderStyle">
        ::placeholder {
          color: #aaa;
          opacity: 0.5;
          font-size: 11px;
          font-style: italic;
        }
        :-ms-input-placeholder {
          color: #aaa;
          opacity: 0.5;
          font-size: 11px;
          font-style: italic;
        }
        ::-ms-input-placeholder {
          color: #aaa;
          opacity: 0.5;
          font-size: 11px;
          font-style: italic;
        }
        .input-stepper-container {
          position: relative;
          display: flex;
          width: 100%;
        }
        .input-stepper-container input {
          flex-grow: 1;
          padding-right: 60px;
        }
        .stepper-buttons {
          position: absolute;
          right: 0;
          top: 0;
          height: 100%;
          display: flex;
          flex-direction: column;
          border-left: 1px solid #ccc;
        }
        .stepper-button {
          flex: 1;
          width: 30px;
          border: none;
          background: #f8f8f8;
          cursor: pointer;
          font-weight: bold;
          padding: 0;
          margin: 0;
          display: flex;
          align-items: center;
          justify-content: center;
        }
        .stepper-button:first-child {
          border-bottom: 1px solid #ccc;
        }
        .stepper-button:hover {
          background: #e9e9e9;
        }
      </style>
    `);
  }
}

// Helper function per ottenere il form context dinamicamente CON RETRY
function getFormContextFromEditors(editors, retryCount) {
  retryCount = retryCount || 0;
  
  // Prova diversi approcci per trovare il form
  
  // Approccio 1: Cerca tramite l\'elemento DOM dell\'editor
  for (var key in editors) {
    if (editors.hasOwnProperty(key) && editors[key]) {
      var editor = editors[key];
      
      // Prova diverse proprietà dove potrebbe essere l\'elemento DOM
      var element = editor.element || editor.$element || editor.input || editor.container;
      
      if (element) {
        var $element = $(element);
        if ($element.length > 0) {
          var $form = $element.closest(\'form\');
          if ($form.length > 0) {
            console.log("Found form via editor element");
            return $form;
          }
        }
      }
    }
  }
  
  // Approccio 2: Cerca il form tramite il campo cells appena modificato
  var $recentCellsInput = $(\'input[data-field-name="cells"]\').filter(function() {
    return $(this).is(\':focus\') || $(this).closest(\'form\').is(\':visible\');
  }).first();
  
  if ($recentCellsInput.length > 0) {
    console.log("Found form via recent cells input");
    return $recentCellsInput.closest(\'form\');
  }
  
  // Approccio 3: Usa l\'ultimo form visibile con il campo cells
  var $forms = $(\'form:visible\').has(\'input[data-field-name="cells"]\');
  if ($forms.length > 0) {
    console.log("Found form via visible forms");
    return $forms.last(); // Prendi l\'ultimo (probabilmente quello appena aggiunto/modificato)
  }
  
  // Se non trova e non ha ancora fatto retry, aspetta e riprova
  if (retryCount < 3) {
    console.log("Form not found, retrying in 100ms... (attempt " + (retryCount + 1) + ")");
    return \'RETRY\'; // Segnale speciale per indicare che serve un retry
  }
  
  console.error("Unable to find form context after " + retryCount + " retries");
  return undefined;
}

function getFormContextFromSender(sender) {
    var fieldName = sender.getFieldName();
    console.log("Looking for form with field:", fieldName);
    
    // APPROCCIO 1: Cerca l\'input con focus
    var $focusedInput = $(\'input[data-field-name="\' + fieldName + \'"]:focus\');
    if ($focusedInput.length > 0) {
        console.log("Found form via focused input");
        return $focusedInput.closest(\'form\');
    }
    
    // APPROCCIO 2: Cerca l\'input che è stato modificato più recentemente
    var $markedInput = $(\'input[data-field-name="\' + fieldName + \'"][data-just-changed="true"]\');
    if ($markedInput.length > 0) {
        console.log("Found form via marked input");
        $markedInput.removeAttr(\'data-just-changed\');
        return $markedInput.closest(\'form\');
    }
    
    // APPROCCIO 3: Cerca input visibili (NUOVO - come in getFormContextFromEditors)
    var $recentInput = $(\'input[data-field-name="\' + fieldName + \'"]\').filter(function() {
        return $(this).closest(\'form\').is(\':visible\');
    }).first();
    if ($recentInput.length > 0) {
        console.log("Found form via visible input");
        return $recentInput.closest(\'form\');
    }
    
    // APPROCCIO 4: Usa l\'ultimo form visibile con questo campo (NUOVO)
    var $forms = $(\'form:visible\').has(\'input[data-field-name="\' + fieldName + \'"]\');
    if ($forms.length > 0) {
        console.log("Found form via visible forms");
        return $forms.last();
    }
    
    console.error("Unable to find form context from sender");
    return undefined;
}

function getFormContextFromValidation() {
  try {
    var functionName;
    
    try {
      functionName = arguments.callee.caller.name;
    } catch(e) {
      var stack = new Error().stack;
      var stackLines = stack.split(\'\\n\');
      
      for (var i = 0; i < stackLines.length; i++) {
        var match = stackLines[i].match(/(Form[a-zA-Z0-9]+)Validation/);
        if (match) {
          functionName = match[1];
          break;
        }
      }
    }
    
    if (functionName) {
      console.log("Found function name for validation:", functionName);
      
      // RIMUOVI "Validation" se presente
      var formId = functionName.replace(/Validation$/, \'\');
      console.log("Looking for form ID:", formId);
      
      // Cerca il form per ID
      var $form = $(\'#\' + formId);
      if ($form.length > 0 && $form.is(\'form\')) {
        console.log("Found form by ID:", formId);
        return $form;
      }
      
      // Cerca un form che contiene input con quell\'ID come prefisso
      $form = $(\'form\').filter(function() {
        return $(this).find(\'input[id^="\' + formId + \'"]\').length > 0;
      }).first();
      
      if ($form.length > 0) {
        console.log("Found form by input prefix");
        return $form;
      }
    }
  } catch(e) {
    console.error("Error in getFormContextFromValidation:", e);
  }
  
  // FALLBACK MIGLIORATO: NON usare .first() ma cerca il form attualmente in submit
  console.warn("Using fallback - trying to find form in submit state");
  
  // Cerca un form con pulsante submit disabilitato (segno che è in submit)
  var $form = $(\'form:visible\').has(\'input[name="cell_heights_edit"]\').filter(function() {
    return $(this).find(\'button[type="submit"]:disabled, input[type="submit"]:disabled\').length > 0;
  }).first();
  
  if ($form.length > 0) {
    console.log("Found form via submit button state");
    return $form;
  }
  
  // Ultimo fallback: prendi il form visibile più recente (ultimo nel DOM)
  $form = $(\'form:visible\').has(\'input[name="cell_heights_edit"]\').last();
  if ($form.length > 0) {
    console.log("Found form via last visible form");
    return $form;
  }
  
  return undefined;
}

function updateCellHeightsField(formContext) {
  var cellHeights = [];
  $(\'.cell-height-input\', formContext).each(function() {
    var val = $(this).val();
    if (val && /^[0-9]+$/.test(val)) {
      cellHeights.push(val);
    }
  });
  
  var cellHeightsString = cellHeights.join(\',\');
  $(\'input[name="cell_heights_edit"]\', formContext).val(cellHeightsString);
  console.log("Updated cell_heights field with:", cellHeightsString);
}

function generateDynamicCellRows(cellCount, existingValues, formContext) {
  $(\'.dynamic-cell-row\', formContext).remove();
  
  var cellsRow = $(\'input[data-field-name="cells"]\', formContext).closest(\'.row\');
  
  if (cellCount > 0 && cellsRow.length > 0) {
    var values = [];
    if (existingValues && typeof existingValues === \'string\' && existingValues.trim() !== \'\') {
      values = existingValues.split(\',\').map(function(v) { return v.trim(); });
    }
    
    for (var i = 0; i < cellCount; i++) {
      var newRow = $(\'<div class="row dynamic-cell-row"></div>\');
      
      var labelCol = $(\'<div class="form-group form-group-label col-sm-3"></div>\');
      var label = $(\'<label class="control-label">Altezza Cella \' + (i+1) + \'</label>\');
      labelCol.append(label);
      
      var inputCol = $(\'<div class="form-group col-sm-9"></div>\');
      var inputWrapper = $(\'<div class="col-input" style="width:100%;max-width:100%"></div>\');
      
      var stepperContainer = $(\'<div class="input-stepper-container"></div>\');
      
      var initialValue = values[i] || \'0\';
      
      var input = $(\'<input type="text" class="form-control cell-height-input" data-field-name="cell_value_\' + (i+1) + 
                   \'" name="cell_value_\' + (i+1) + \'" placeholder="Solo valori numerici multipli di 1" value="\' + initialValue + \'">\');
      
      var stepperButtons = $(\'<div class="stepper-buttons"></div>\');
      var increaseButton = $(\'<button type="button" class="stepper-button increase-btn">+</button>\');
      var decreaseButton = $(\'<button type="button" class="stepper-button decrease-btn">−</button>\');
      
      (function(currentFormContext) {
        increaseButton.on(\'click\', function() {
          var input = $(this).closest(\'.input-stepper-container\').find(\'input\');
          var currentValue = parseInt(input.val()) || 0;
          input.val(currentValue + 1);
          input.trigger(\'input\');
        });
        
        decreaseButton.on(\'click\', function() {
          var input = $(this).closest(\'.input-stepper-container\').find(\'input\');
          var currentValue = parseInt(input.val()) || 0;
          var newValue = Math.max(0, currentValue - 1);
          input.val(newValue);
          input.trigger(\'input\');
        });
        
        input.on(\'input\', function() {
          var inputValue = $(this).val().trim();
          
          // Gestisci il caso vuoto separatamente
          if (inputValue === \'\') {
            $(this).css(\'border-color\', \'\');
            $(this).closest(\'.input-stepper-container\').next(\'.numeric-error-msg\').hide();
            // Imposta 0 come default per campo vuoto
            updateCellHeightsField(currentFormContext);
            return;
          }
          
          // Valida: solo numeri interi positivi (1 o più cifre)
          var isValidNumber = /^[0-9]+$/.test(inputValue);
          
          if (!isValidNumber) {
            $(this).css(\'border-color\', \'red\');
            $(this).closest(\'.input-stepper-container\').next(\'.numeric-error-msg\').show();
          } else {
            $(this).css(\'border-color\', \'\');
            $(this).closest(\'.input-stepper-container\').next(\'.numeric-error-msg\').hide();
          }
          
          updateCellHeightsField(currentFormContext);
        });
      })(formContext);
      
      stepperButtons.append(increaseButton);
      stepperButtons.append(decreaseButton);
      
      var errorMsg = $(\'<div class="numeric-error-msg" style="color: red; display: none; font-size: 11px;">Per favore inserisci solo numeri interi positivi</div>\');
      
      stepperContainer.append(input);
      stepperContainer.append(stepperButtons);
      
      inputWrapper.append(stepperContainer);
      inputWrapper.append(errorMsg);
      inputCol.append(inputWrapper);
      
      newRow.append(labelCol);
      newRow.append(inputCol);
      
      cellsRow.after(newRow);
      cellsRow = newRow;
    }
    
    updateCellHeightsField(formContext);
  }
}

// Gestione evento copia form - MIGLIORATA per copiare i valori
document.addEventListener(\'click\', function (event) {
  // Controlla se è stato cliccato un pulsante con classe .js-form-copy
  if (!event.target.closest(\'.js-form-copy\')) return;

  const clickedButton = event.target.closest(\'.js-form-copy\');
  const sourceForm = clickedButton.closest(\'form\');

  let sourceCellCount = 0;
  let sourceCellHeights = \'\';

  if (sourceForm) {
    const sourceCellsInput = sourceForm.querySelector(\'input[data-field-name="cells"]\');
    const sourceCellHeightsInput = sourceForm.querySelector(\'input[name="cell_heights_edit"]\');

    if (sourceCellsInput) {
      sourceCellCount = parseInt(sourceCellsInput.value) || 0;
    }

    if (sourceCellHeightsInput) {
      sourceCellHeights = sourceCellHeightsInput.value || \'\';
    }

    // Se cell_heights è vuoto, raccogli dai campi dinamici
    if (!sourceCellHeights && sourceCellCount > 0) {
      const heights = [];
      sourceForm.querySelectorAll(\'.cell-height-input\').forEach(input => {
        heights.push(input.value || \'0\');
      });
      sourceCellHeights = heights.join(\',\');
    }

    console.log("Copying form with cells:", sourceCellCount, "heights:", sourceCellHeights);
  }

  // Attendi un po\' prima di reinizializzare i form duplicati
  setTimeout(() => {
    const allForms = document.querySelectorAll(\'.form-horizontal\');

    allForms.forEach(form => {
      const cellsInput = form.querySelector(\'input[data-field-name="cells"]\');
      if (cellsInput) {
        const cellCount = parseInt(cellsInput.value) || 0;
        const dynamicRows = form.querySelectorAll(\'.dynamic-cell-row\');

        if (cellCount > 0 && dynamicRows.length === 0) {
          console.log("Reinitializing copied form with values:", sourceCellHeights);
          // Usa i valori del form sorgente
          generateDynamicCellRows(cellCount, sourceCellHeights, form);
        }
      }
    });
  }, 500);
});
</script>';


















$customHtmlHeaderText .= <<<'EOD'
 <style>
                    .special-insert-section-wrapper h6 {
                        text-align: left;
                        color: black;
                    }
                    
                    .special-insert-inline-row {
                        display: flex;
                        justify-content: flex-end;
                        gap: 13px;
                        margin-left: 150px;
                        align-items: baseline;
                        margin-bottom: 5px;
                    }
                    
                    .special-insert-inline-row label {
                        min-width: 60px;
                    }
                    
                    .hidden {
                display: none !important;
            }
            
            #spec_numero_col_custom.hidden,
            #spec_numero_row_custom.hidden {
                visibility: hidden;
                width: 0;
                padding: 0;
                margin: 0;
            }
                </style>
                
                
                <script>
                function injectSpecialInsertCustomFields(formContext) {
                console.log("=== INJECT SPECIAL INSERT FIELDS ===");
                
                var $form = formContext ? $(formContext) : $(document);
                
                // Genera un ID univoco per questo form
                var formId = $form.attr('id') || 'form_' + Date.now() + '_' + Math.random().toString(36).substr(2, 9);
                
                // Controlla se già iniettato IN QUESTO FORM
                if ($form.find('.special-insert-section-wrapper').length > 0) {
                    console.log("⚠️ Già iniettato in questo form");
                    return true;
                }
                
                var checkboxInput = $form.find('input[name*="check_special_insert_edit"], input[id*="check_special_insert_edit"]')[0];
                
                console.log("������ Checkbox trovato:", checkboxInput ? "SI" : "NO");
                
                if (checkboxInput) {
                    console.log("  - Name:", checkboxInput.name);
                    console.log("  - ID:", checkboxInput.id);
                    console.log("  - Form ID:", formId);
                    
                    var checkboxRow = checkboxInput.closest(".row");
                    console.log("������ Riga checkbox trovata:", checkboxRow ? "SI" : "NO");
                    
                    if (checkboxRow) {
                        var wrapper = document.createElement("div");
                        wrapper.className = "special-insert-section-wrapper";
                        wrapper.setAttribute('data-form-id', formId);
                        wrapper.innerHTML = `
                            <h6><i class="fa fa-cog"></i> Inserimento Speciale 3D</h6>
                            <div class="special-insert-checkbox-container"></div>
                            <div class="special-insert-custom-fields hidden">
                                <!-- COLONNA -->
                                <div class="special-insert-inline-row">
                                    <label>Inserisci</label>
                                    <select class="form-control spec-posizione-col" data-form-id="${formId}">
                                        <option value="">--</option>
                                        <option value="prima">prima</option>
                                        <option value="dopo">dopo</option>
                                        <option value="manuale">manuale</option>
                                    </select>
                                    <label>di colonna</label>
                                    <input type="number" class="form-control spec-numero-col" data-form-id="${formId}" min="1" placeholder="N°">
                                </div>
                                
                                <!-- RIGA -->
                                <div class="special-insert-inline-row" style="margin-bottom: 10px;">
                                    <label>Inserisci</label>
                                    <select class="form-control spec-posizione-row" data-form-id="${formId}">
                                        <option value="">--</option>
                                        <option value="prima">prima</option>
                                        <option value="dopo">dopo</option>
                                        <option value="manuale">manuale</option>
                                    </select>
                                    <label>di riga</label>
                                    <input type="number" class="form-control spec-numero-row" data-form-id="${formId}" min="1" placeholder="N°">
                                </div>
                            </div>
                        `;
                        
                        checkboxRow.parentNode.insertBefore(wrapper, checkboxRow);
                        wrapper.querySelector('.special-insert-checkbox-container').appendChild(checkboxRow);
                        
                        setupCustomFieldsListeners($form);
                        
                        console.log("✅ Campi custom iniettati per form:", formId);
                        return true;
                    }
                }
                
                console.log("⏳ Checkbox non trovato, riprovo...");
                return false;
            }
                
            function setupCustomFieldsListeners($form) {
                var posColField = $form.find('.spec-posizione-col')[0];
                var numColField = $form.find('.spec-numero-col')[0];
                var posRowField = $form.find('.spec-posizione-row')[0];
                var numRowField = $form.find('.spec-numero-row')[0];
                
                if (posColField && numColField && posRowField && numRowField) {
                    // Quando cambia la posizione colonna
                    $(posColField).on("change", function() {
                        handlePosizioneChange('colonna', posColField.value, $form);
                        composeSpecialInsertJSON($form);
                    });
                    
                    $(numColField).on("input", function() {
                        composeSpecialInsertJSON($form);
                    });
                    
                    // Quando cambia la posizione riga
                    $(posRowField).on("change", function() {
                        handlePosizioneChange('riga', posRowField.value, $form);
                        composeSpecialInsertJSON($form);
                    });
                    
                    $(numRowField).on("input", function() {
                        composeSpecialInsertJSON($form);
                    });
                    
                    console.log("✅ Event listeners aggiunti per form:", $form.attr('id'));
                }
            }
                
            function handlePosizioneChange(tipo, posizione, $form) {
                if (tipo === 'colonna') {
                    var numColField = $form.find('.spec-numero-col')[0];
                    var $columnInput = $form.find('input[data-field-name="column_no"]');
                    var $columnError = $columnInput.closest('.col-input').next('.error-message, .text-danger');
                    
                    if (posizione === 'manuale') {
                        // Disabilita campo numero custom, riabilita column_no principale
                        numColField.disabled = true;
                        numColField.value = '';
                        $(numColField).hide();
                        
                        // Riabilita campo principale
                        $columnInput.prop('disabled', false);
                        if ($columnError.length > 0) {
                            $columnError.hide();
                        }
                        
                        console.log("������ Modalità MANUALE colonna per form:", $form.attr('id'));
                    } else if (posizione === 'prima' || posizione === 'dopo') {
                        // Abilita campo numero custom, disabilita column_no principale
                        numColField.disabled = false;
                        $(numColField).show();
                        
                        // Disabilita campo principale
                        $columnInput.prop('disabled', true);
                        $columnInput.val('');
                        if ($columnError.length > 0) {
                            $columnError.show();
                        }
                    } else {
                        // Vuoto: riabilita column_no, disabilita custom
                        numColField.disabled = true;
                        numColField.value = '';
                        $(numColField).show();
                        
                        $columnInput.prop('disabled', false);
                        if ($columnError.length > 0) {
                            $columnError.hide();
                        }
                    }
                } else if (tipo === 'riga') {
                    var numRowField = $form.find('.spec-numero-row')[0];
                    var $rowInput = $form.find('input[data-field-name="row_no"]');
                    var $rowError = $rowInput.closest('.col-input').next('.error-message, .text-danger');
                    
                    if (posizione === 'manuale') {
                        // Disabilita campo numero custom, riabilita row_no principale
                        numRowField.disabled = true;
                        numRowField.value = '';
                        $(numRowField).hide();
                        
                        // Riabilita campo principale
                        $rowInput.prop('disabled', false);
                        if ($rowError.length > 0) {
                            $rowError.hide();
                        }
                        
                        console.log("������ Modalità MANUALE riga per form:", $form.attr('id'));
                    } else if (posizione === 'prima' || posizione === 'dopo') {
                        // Abilita campo numero custom, disabilita row_no principale
                        numRowField.disabled = false;
                        $(numRowField).show();
                        
                        // Disabilita campo principale
                        $rowInput.prop('disabled', true);
                        $rowInput.val('');
                        if ($rowError.length > 0) {
                            $rowError.show();
                        }
                    } else {
                        // Vuoto: riabilita row_no, disabilita custom
                        numRowField.disabled = true;
                        numRowField.value = '';
                        $(numRowField).show();
                        
                        $rowInput.prop('disabled', false);
                        if ($rowError.length > 0) {
                            $rowError.hide();
                        }
                    }
                }
            }
            
            function composeSpecialInsertJSON($form) {
                var posCol = $form.find('.spec-posizione-col').val();
                var numCol = $form.find('.spec-numero-col').val();
                var posRow = $form.find('.spec-posizione-row').val();
                var numRow = $form.find('.spec-numero-row').val();
                
                var hiddenField = $form.find('input[name*="special_insert_data_edit"]')[0];

                // Se tutti vuoti, reset
                if (!posCol && !numCol && !posRow && !numRow) {
                    if (hiddenField) hiddenField.value = '';
                    return;
                }

                // Validazione: tutti devono essere compilati (tranne numero se è manuale)
                var colValid = posCol && (posCol === 'manuale' || numCol);
                var rowValid = posRow && (posRow === 'manuale' || numRow);

                if (!colValid || !rowValid) {
                    console.warn("⚠️ Campi incompleti");
                    if (hiddenField) hiddenField.value = '';
                    return;
                }

                // Componi JSON
                var colData = {
                    posizione: posCol,
                    tipo: "colonna"
                };

                var rowData = {
                    posizione: posRow,
                    tipo: "riga"
                };

                // Aggiungi numero solo se NON è manuale
                if (posCol !== 'manuale') {
                    colData.numero = parseInt(numCol);
                }

                if (posRow !== 'manuale') {
                    rowData.numero = parseInt(numRow);
                }

                var jsonArray = [colData, rowData];

                if (hiddenField) {
                    hiddenField.value = JSON.stringify(jsonArray);
                    console.log("✅ JSON array salvato per form:", $form.attr('id'), JSON.stringify(jsonArray));
                }
            }
                
            function toggleSpecialInsertCustomFields(show, $form) {
                var container = $form.find('.special-insert-custom-fields')[0];
                
                if (container) {
                    if (show) {
                        $(container).removeClass("hidden");
                        console.log("������️ Campi custom MOSTRATI per form:", $form.attr('id'));
                    } else {
                        $(container).addClass("hidden");
                        console.log("������️ Campi custom NASCOSTI per form:", $form.attr('id'));
                        
                        // Reset valori
                        $form.find('.spec-posizione-col').val("");
                        $form.find('.spec-numero-col').val("");
                        $form.find('.spec-posizione-row').val("");
                        $form.find('.spec-numero-row').val("");
                    }
                } else {
                    console.log("⚠️ Container non trovato per toggle");
                    }
                }
                </script>
EOD;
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
            if ($mode == 'insert' || $mode == 'edit') {
                    // Nascondi SOLO il campo special_insert_data
                    $columns['special_insert_data']->setVisible(false);
                }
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
    
    
    
    class scf_scaffolding_scf_scaffolding_statePage extends DetailPage
    {
        protected function DoBeforeCreate()
        {
            $this->SetTitle('Stati ponteggio');
            $this->SetMenuLabel('Stato');
    
            $this->dataset = new TableDataset(
                PgConnectionFactory::getInstance(),
                GetConnectionOptions(),
                '"scf"."scaffolding_state"');
            $this->dataset->addFields(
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
                    new BooleanField('note_required'),
                    new StringField('hid')
                )
            );
            $this->dataset->AddLookupField('scaffolding_id', 'scf.scaffolding', new IntegerField('id'), new IntegerField('id', false, false, false, false, 'LA1', 'LT1'), 'LT1');
            $this->dataset->AddLookupField('montsmont', 'x.montsmont', new StringField('code'), new StringField('description', false, false, false, false, 'LA2', 'LT2'), 'LT2');
            $this->dataset->AddLookupField('safework_pdl_id', 'ext.work_permit', new IntegerField('id'), new StringField('code', false, false, false, false, 'LA3', 'LT3'), 'LT3');
            $this->dataset->AddLookupField('scf_request_id', 'tr.scf_request', new IntegerField('id'), new StringField('request_desc', false, false, false, false, 'LA4', 'LT4'), 'LT4');
        }
    
        protected function DoPrepare() {
            $user_role = end(explode('_', $_SESSION["role_to_set"]));
            
            /*===================================================
            COLUMN HIDING LOGIC BASED ON ROLE
            ===================================================*/
            $sql = "SELECT get_hidden_cols('".$user_role."', 'scaffolding_state');"; 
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
            $sql = "SELECT get_readonly_cols('".$user_role."', 'scaffolding_state');"; 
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
                       //error_log(print_r($column, true));
                        $column->SetReadOnly(true);
                    }
                }
            }
            
            /*===================================================
            COLUMN NO INSERT LOGIC BASED ON ROLE 
            ===================================================*/
            $sql = "SELECT get_noinsert_cols('".$user_role."', 'scaffolding_state');"; 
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
                new FilterColumn($this->dataset, 'draw', 'draw', 'Disegno'),
                new FilterColumn($this->dataset, 'id', 'id', 'Id'),
                new FilterColumn($this->dataset, 'scaffolding_id', 'LA1', 'Scaffolding Id'),
                new FilterColumn($this->dataset, 'montsmont', 'LA2', 'Fase'),
                new FilterColumn($this->dataset, 'responsible', 'responsible', 'Preposto'),
                new FilterColumn($this->dataset, 'capannina', 'capannina', 'Capannina'),
                new FilterColumn($this->dataset, 'telo_antivento', 'telo_antivento', 'Telo Antivento'),
                new FilterColumn($this->dataset, 'dte_status', 'dte_status', 'Data stato'),
                new FilterColumn($this->dataset, 'is_usable', 'is_usable', 'Agibile'),
                new FilterColumn($this->dataset, 'dte_usable', 'dte_usable', 'In data'),
                new FilterColumn($this->dataset, 'uid_usable', 'uid_usable', 'Uid Usable'),
                new FilterColumn($this->dataset, 'trace_ts_usable', 'trace_ts_usable', 'Trace Ts Usable'),
                new FilterColumn($this->dataset, 'is_safe', 'is_safe', 'Ctrl. SGS'),
                new FilterColumn($this->dataset, 'dte_safe', 'dte_safe', 'In data'),
                new FilterColumn($this->dataset, 'uid_safe', 'uid_safe', 'Uid Safe'),
                new FilterColumn($this->dataset, 'trace_ts_safe', 'trace_ts_safe', 'Trace Ts Safe'),
                new FilterColumn($this->dataset, 'is_audited', 'is_audited', 'Audit superato'),
                new FilterColumn($this->dataset, 'dte_audit', 'dte_audit', 'In data'),
                new FilterColumn($this->dataset, 'uid_audited', 'uid_audited', 'Uid Audited'),
                new FilterColumn($this->dataset, 'trace_ts_audited', 'trace_ts_audited', 'Trace Ts Audited'),
                new FilterColumn($this->dataset, 'audit_notes', 'audit_notes', 'Note Audit'),
                new FilterColumn($this->dataset, 'volume_installed', 'volume_installed', 'Volume installato'),
                new FilterColumn($this->dataset, 'stepable_installed', 'stepable_installed', 'Calpestabile (m2)'),
                new FilterColumn($this->dataset, 'stepable_standard', 'stepable_standard', 'Calpestabile std (m2)'),
                new FilterColumn($this->dataset, 'work_mont', 'work_mont', 'Vol. Montato'),
                new FilterColumn($this->dataset, 'work_smont', 'work_smont', 'Vol. Smontato'),
                new FilterColumn($this->dataset, 'anchorings', 'anchorings', 'N° giunti per ancoraggi'),
                new FilterColumn($this->dataset, 'safework_pdl_id', 'LA3', 'Permesso di lavoro'),
                new FilterColumn($this->dataset, 'draw_json', 'draw_json', 'Draw Json'),
                new FilterColumn($this->dataset, 'scf_request_id', 'LA4', 'Richiesta associata'),
                new FilterColumn($this->dataset, 'contr_note', 'contr_note', 'Note'),
                new FilterColumn($this->dataset, 'note_required', 'note_required', 'Note Required'),
                new FilterColumn($this->dataset, 'hid', 'hid', 'Hid')
            );
        }
    
        protected function setupQuickFilter(QuickFilter $quickFilter, FixedKeysArray $columns)
        {
            $quickFilter
                ->addColumn($columns['montsmont'])
                ->addColumn($columns['capannina'])
                ->addColumn($columns['telo_antivento'])
                ->addColumn($columns['dte_status'])
                ->addColumn($columns['is_usable'])
                ->addColumn($columns['is_safe'])
                ->addColumn($columns['is_audited'])
                ->addColumn($columns['audit_notes'])
                ->addColumn($columns['volume_installed'])
                ->addColumn($columns['stepable_installed'])
                ->addColumn($columns['stepable_standard'])
                ->addColumn($columns['work_mont'])
                ->addColumn($columns['work_smont'])
                ->addColumn($columns['anchorings'])
                ->addColumn($columns['scf_request_id'])
                ->addColumn($columns['contr_note'])
                ->addColumn($columns['note_required']);
        }
    
        protected function setupColumnFilter(ColumnFilter $columnFilter)
        {
            $columnFilter
                ->setOptionsFor('draw')
                ->setOptionsFor('montsmont')
                ->setOptionsFor('capannina')
                ->setOptionsFor('telo_antivento')
                ->setOptionsFor('dte_status')
                ->setOptionsFor('is_usable')
                ->setOptionsFor('dte_usable')
                ->setOptionsFor('is_safe')
                ->setOptionsFor('dte_safe')
                ->setOptionsFor('is_audited')
                ->setOptionsFor('dte_audit')
                ->setOptionsFor('scf_request_id')
                ->setOptionsFor('note_required');
        }
    
        protected function setupFilterBuilder(FilterBuilder $filterBuilder, FixedKeysArray $columns)
        {
            $main_editor = new DynamicCombobox('montsmont_edit', $this->CreateLinkBuilder());
            $main_editor->setAllowClear(true);
            $main_editor->setMinimumInputLength(0);
            $main_editor->SetAllowNullValue(false);
            $main_editor->SetHandlerName('filter_builder_scf_scaffolding_scf_scaffolding_state_montsmont_search');
            
            $multi_value_select_editor = new RemoteMultiValueSelect('montsmont', $this->CreateLinkBuilder());
            $multi_value_select_editor->SetHandlerName('filter_builder_scf_scaffolding_scf_scaffolding_state_montsmont_search');
            
            $text_editor = new TextEdit('montsmont');
            
            $filterBuilder->addColumn(
                $columns['montsmont'],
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
            
            $main_editor = new ComboBox('capannina');
            $main_editor->SetAllowNullValue(false);
            $main_editor->addChoice(true, $this->GetLocalizerCaptions()->GetMessageString('True'));
            $main_editor->addChoice(false, $this->GetLocalizerCaptions()->GetMessageString('False'));
            
            $filterBuilder->addColumn(
                $columns['capannina'],
                array(
                    FilterConditionOperator::EQUALS => $main_editor,
                    FilterConditionOperator::DOES_NOT_EQUAL => $main_editor,
                    FilterConditionOperator::IS_BLANK => null,
                    FilterConditionOperator::IS_NOT_BLANK => null
                )
            );
            
            $main_editor = new ComboBox('telo_antivento');
            $main_editor->SetAllowNullValue(false);
            $main_editor->addChoice(true, $this->GetLocalizerCaptions()->GetMessageString('True'));
            $main_editor->addChoice(false, $this->GetLocalizerCaptions()->GetMessageString('False'));
            
            $filterBuilder->addColumn(
                $columns['telo_antivento'],
                array(
                    FilterConditionOperator::EQUALS => $main_editor,
                    FilterConditionOperator::DOES_NOT_EQUAL => $main_editor,
                    FilterConditionOperator::IS_BLANK => null,
                    FilterConditionOperator::IS_NOT_BLANK => null
                )
            );
            
            $main_editor = new DateTimeEdit('dte_status_edit', false, 'Y-m-d');
            
            $filterBuilder->addColumn(
                $columns['dte_status'],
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
            
            $main_editor = new ComboBox('is_usable');
            $main_editor->SetAllowNullValue(false);
            $main_editor->addChoice(true, $this->GetLocalizerCaptions()->GetMessageString('True'));
            $main_editor->addChoice(false, $this->GetLocalizerCaptions()->GetMessageString('False'));
            
            $filterBuilder->addColumn(
                $columns['is_usable'],
                array(
                    FilterConditionOperator::EQUALS => $main_editor,
                    FilterConditionOperator::DOES_NOT_EQUAL => $main_editor,
                    FilterConditionOperator::IS_BLANK => null,
                    FilterConditionOperator::IS_NOT_BLANK => null
                )
            );
            
            $main_editor = new ComboBox('is_safe');
            $main_editor->SetAllowNullValue(false);
            $main_editor->addChoice('--', 'Controllo non eseguito');
            $main_editor->addChoice('NON SICURO', 'Non sicuro');
            $main_editor->addChoice('SICURO', 'Sicuro');
            
            $multi_value_select_editor = new MultiValueSelect('is_safe');
            $multi_value_select_editor->setChoices($main_editor->getChoices());
            
            $filterBuilder->addColumn(
                $columns['is_safe'],
                array(
                    FilterConditionOperator::EQUALS => $main_editor,
                    FilterConditionOperator::DOES_NOT_EQUAL => $main_editor,
                    FilterConditionOperator::IN => $multi_value_select_editor,
                    FilterConditionOperator::NOT_IN => $multi_value_select_editor,
                    FilterConditionOperator::IS_BLANK => null,
                    FilterConditionOperator::IS_NOT_BLANK => null
                )
            );
            
            $main_editor = new ComboBox('is_audited');
            $main_editor->SetAllowNullValue(false);
            $main_editor->addChoice(true, $this->GetLocalizerCaptions()->GetMessageString('True'));
            $main_editor->addChoice(false, $this->GetLocalizerCaptions()->GetMessageString('False'));
            
            $filterBuilder->addColumn(
                $columns['is_audited'],
                array(
                    FilterConditionOperator::EQUALS => $main_editor,
                    FilterConditionOperator::DOES_NOT_EQUAL => $main_editor,
                    FilterConditionOperator::IS_BLANK => null,
                    FilterConditionOperator::IS_NOT_BLANK => null
                )
            );
            
            $main_editor = new TextEdit('audit_notes');
            
            $filterBuilder->addColumn(
                $columns['audit_notes'],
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
            
            $main_editor = new TextEdit('volume_installed_edit');
            
            $filterBuilder->addColumn(
                $columns['volume_installed'],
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
            
            $main_editor = new TextEdit('stepable_installed_edit');
            
            $filterBuilder->addColumn(
                $columns['stepable_installed'],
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
            
            $main_editor = new TextEdit('stepable_standard_edit');
            
            $filterBuilder->addColumn(
                $columns['stepable_standard'],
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
            
            $main_editor = new TextEdit('work_mont_edit');
            
            $filterBuilder->addColumn(
                $columns['work_mont'],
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
            
            $main_editor = new TextEdit('work_smont_edit');
            
            $filterBuilder->addColumn(
                $columns['work_smont'],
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
            
            $main_editor = new TextEdit('anchorings_edit');
            
            $filterBuilder->addColumn(
                $columns['anchorings'],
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
            
            $main_editor = new DynamicCombobox('scf_request_id_edit', $this->CreateLinkBuilder());
            $main_editor->setAllowClear(true);
            $main_editor->setMinimumInputLength(0);
            $main_editor->setFormatSelection('return item.formatted_value;');
            $main_editor->setFormatResult('return item.formatted_value;');
            $main_editor->SetAllowNullValue(false);
            $main_editor->SetHandlerName('filter_builder_scf_scaffolding_scf_scaffolding_state_scf_request_id_search');
            
            $multi_value_select_editor = new RemoteMultiValueSelect('scf_request_id', $this->CreateLinkBuilder());
            $multi_value_select_editor->SetHandlerName('filter_builder_scf_scaffolding_scf_scaffolding_state_scf_request_id_search');
            
            $filterBuilder->addColumn(
                $columns['scf_request_id'],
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
            
            $main_editor = new TextEdit('contr_note');
            
            $filterBuilder->addColumn(
                $columns['contr_note'],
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
            
            $main_editor = new ComboBox('note_required');
            $main_editor->SetAllowNullValue(false);
            $main_editor->addChoice(true, $this->GetLocalizerCaptions()->GetMessageString('True'));
            $main_editor->addChoice(false, $this->GetLocalizerCaptions()->GetMessageString('False'));
            
            $filterBuilder->addColumn(
                $columns['note_required'],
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
            
            if ($this->GetSecurityInfo()->HasViewGrant())
            {
                $operation = new LinkOperation($this->GetLocalizerCaptions()->GetMessageString('View'), OPERATION_VIEW, $this->dataset, $grid);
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
            if (GetCurrentUserPermissionsForPage('scf.scaffolding.scf.scaffolding_state.scf.scaffolding_column')->HasViewGrant() && $withDetails)
            {
            //
            // View column for scf_scaffolding_scf_scaffolding_state_scf_scaffolding_column detail
            //
            $column = new DetailColumn(array('id'), 'scf.scaffolding.scf.scaffolding_state.scf.scaffolding_column', 'scf_scaffolding_scf_scaffolding_state_scf_scaffolding_column_handler', $this->dataset, 'Colonne');
            $column->setMinimalVisibility(ColumnVisibility::PHONE);
            $grid->AddViewColumn($column);
            }
            
            //
            // View column for draw field
            //
            $column = new CheckboxViewColumn('draw', 'draw', 'Disegno', $this->dataset);
            $column->SetOrderable(true);
            $column->setDisplayValues('<span class="pg-row-checkbox checked"></span>', '<span class="pg-row-checkbox"></span>');
            $column->setMinimalVisibility(ColumnVisibility::PHONE);
            $grid->AddViewColumn($column);
            //
            // View column for description field
            //
            $column = new TextViewColumn('montsmont', 'LA2', 'Fase', $this->dataset);
            $column->SetOrderable(true);
            $column->setMinimalVisibility(ColumnVisibility::PHONE);
            $grid->AddViewColumn($column);
            //
            // View column for capannina field
            //
            $column = new CheckboxViewColumn('capannina', 'capannina', 'Capannina', $this->dataset);
            $column->SetOrderable(true);
            $column->setDisplayValues('<span class="pg-row-checkbox checked"></span>', '<span class="pg-row-checkbox"></span>');
            $column->setMinimalVisibility(ColumnVisibility::PHONE);
            $grid->AddViewColumn($column);
            //
            // View column for telo_antivento field
            //
            $column = new CheckboxViewColumn('telo_antivento', 'telo_antivento', 'Telo Antivento', $this->dataset);
            $column->SetOrderable(true);
            $column->setDisplayValues('<span class="pg-row-checkbox checked"></span>', '<span class="pg-row-checkbox"></span>');
            $column->setMinimalVisibility(ColumnVisibility::PHONE);
            $grid->AddViewColumn($column);
            //
            // View column for dte_status field
            //
            $column = new DateTimeViewColumn('dte_status', 'dte_status', 'Data stato', $this->dataset);
            $column->SetOrderable(true);
            $column->SetDateTimeFormat('Y-m-d');
            $column->setMinimalVisibility(ColumnVisibility::PHONE);
            $grid->AddViewColumn($column);
            //
            // View column for is_usable field
            //
            $column = new CheckboxViewColumn('is_usable', 'is_usable', 'Agibile', $this->dataset);
            $column->SetOrderable(true);
            $column->setDisplayValues('<span class="pg-row-checkbox checked"></span>', '<span class="pg-row-checkbox"></span>');
            $column->setMinimalVisibility(ColumnVisibility::PHONE);
            $grid->AddViewColumn($column);
            //
            // View column for dte_usable field
            //
            $column = new DateTimeViewColumn('dte_usable', 'dte_usable', 'In data', $this->dataset);
            $column->SetOrderable(true);
            $column->SetDateTimeFormat('Y-m-d');
            $column->setMinimalVisibility(ColumnVisibility::PHONE);
            $grid->AddViewColumn($column);
            //
            // View column for is_safe field
            //
            $column = new TextViewColumn('is_safe', 'is_safe', 'Ctrl. SGS', $this->dataset);
            $column->SetOrderable(true);
            $column->setMinimalVisibility(ColumnVisibility::PHONE);
            $grid->AddViewColumn($column);
            //
            // View column for dte_safe field
            //
            $column = new DateTimeViewColumn('dte_safe', 'dte_safe', 'In data', $this->dataset);
            $column->SetOrderable(true);
            $column->SetDateTimeFormat('Y-m-d');
            $column->setMinimalVisibility(ColumnVisibility::PHONE);
            $grid->AddViewColumn($column);
            //
            // View column for is_audited field
            //
            $column = new CheckboxViewColumn('is_audited', 'is_audited', 'Audit superato', $this->dataset);
            $column->SetOrderable(true);
            $column->setDisplayValues('<span class="pg-row-checkbox checked"></span>', '<span class="pg-row-checkbox"></span>');
            $column->setMinimalVisibility(ColumnVisibility::PHONE);
            $grid->AddViewColumn($column);
            //
            // View column for dte_audit field
            //
            $column = new DateTimeViewColumn('dte_audit', 'dte_audit', 'In data', $this->dataset);
            $column->SetOrderable(true);
            $column->SetDateTimeFormat('Y-m-d');
            $column->setMinimalVisibility(ColumnVisibility::PHONE);
            $grid->AddViewColumn($column);
            //
            // View column for audit_notes field
            //
            $column = new TextViewColumn('audit_notes', 'audit_notes', 'Note Audit', $this->dataset);
            $column->SetOrderable(true);
            $column->setMinimalVisibility(ColumnVisibility::PHONE);
            $grid->AddViewColumn($column);
            //
            // View column for volume_installed field
            //
            $column = new NumberViewColumn('volume_installed', 'volume_installed', 'Volume installato', $this->dataset);
            $column->SetOrderable(true);
            $column->setNumberAfterDecimal(2);
            $column->setThousandsSeparator(',');
            $column->setDecimalSeparator('.');
            $column->setMinimalVisibility(ColumnVisibility::PHONE);
            $grid->AddViewColumn($column);
            //
            // View column for stepable_standard field
            //
            $column = new NumberViewColumn('stepable_standard', 'stepable_standard', 'Calpestabile std (m2)', $this->dataset);
            $column->SetOrderable(true);
            $column->setNumberAfterDecimal(2);
            $column->setThousandsSeparator(',');
            $column->setDecimalSeparator('.');
            $column->setMinimalVisibility(ColumnVisibility::PHONE);
            $grid->AddViewColumn($column);
            //
            // View column for work_mont field
            //
            $column = new NumberViewColumn('work_mont', 'work_mont', 'Vol. Montato', $this->dataset);
            $column->SetOrderable(true);
            $column->setNumberAfterDecimal(2);
            $column->setThousandsSeparator(',');
            $column->setDecimalSeparator('.');
            $column->setMinimalVisibility(ColumnVisibility::PHONE);
            $grid->AddViewColumn($column);
            //
            // View column for work_smont field
            //
            $column = new NumberViewColumn('work_smont', 'work_smont', 'Vol. Smontato', $this->dataset);
            $column->SetOrderable(true);
            $column->setNumberAfterDecimal(2);
            $column->setThousandsSeparator(',');
            $column->setDecimalSeparator('.');
            $column->setMinimalVisibility(ColumnVisibility::PHONE);
            $grid->AddViewColumn($column);
            //
            // View column for anchorings field
            //
            $column = new NumberViewColumn('anchorings', 'anchorings', 'N° giunti per ancoraggi', $this->dataset);
            $column->SetOrderable(true);
            $column->setNumberAfterDecimal(0);
            $column->setThousandsSeparator(',');
            $column->setDecimalSeparator('');
            $column->setMinimalVisibility(ColumnVisibility::PHONE);
            $grid->AddViewColumn($column);
            //
            // View column for request_desc field
            //
            $column = new TextViewColumn('scf_request_id', 'LA4', 'Richiesta associata', $this->dataset);
            $column->SetOrderable(true);
            $column->setMinimalVisibility(ColumnVisibility::PHONE);
            $grid->AddViewColumn($column);
            //
            // View column for contr_note field
            //
            $column = new TextViewColumn('contr_note', 'contr_note', 'Note', $this->dataset);
            $column->SetOrderable(true);
            $column->setMinimalVisibility(ColumnVisibility::PHONE);
            $column->setDescription('Reason to justify the modification - Required for states that dont show any changes in fields values');
            $grid->AddViewColumn($column);
            //
            // View column for note_required field
            //
            $column = new CheckboxViewColumn('note_required', 'note_required', 'Note Required', $this->dataset);
            $column->SetOrderable(true);
            $column->setDisplayValues('<span class="pg-row-checkbox checked"></span>', '<span class="pg-row-checkbox"></span>');
            $column->setMinimalVisibility(ColumnVisibility::PHONE);
            $column->setDescription('This field just allows us to show the red "note" field (required) without doing crazy queries client side');
            $grid->AddViewColumn($column);
        }
    
        protected function AddSingleRecordViewColumns(Grid $grid)
        {
            //
            // View column for draw field
            //
            $column = new CheckboxViewColumn('draw', 'draw', 'Disegno', $this->dataset);
            $column->SetOrderable(true);
            $column->setDisplayValues('<span class="pg-row-checkbox checked"></span>', '<span class="pg-row-checkbox"></span>');
            $grid->AddSingleRecordViewColumn($column);
            
            //
            // View column for description field
            //
            $column = new TextViewColumn('montsmont', 'LA2', 'Fase', $this->dataset);
            $column->SetOrderable(true);
            $grid->AddSingleRecordViewColumn($column);
            
            //
            // View column for capannina field
            //
            $column = new CheckboxViewColumn('capannina', 'capannina', 'Capannina', $this->dataset);
            $column->SetOrderable(true);
            $column->setDisplayValues('<span class="pg-row-checkbox checked"></span>', '<span class="pg-row-checkbox"></span>');
            $grid->AddSingleRecordViewColumn($column);
            
            //
            // View column for telo_antivento field
            //
            $column = new CheckboxViewColumn('telo_antivento', 'telo_antivento', 'Telo Antivento', $this->dataset);
            $column->SetOrderable(true);
            $column->setDisplayValues('<span class="pg-row-checkbox checked"></span>', '<span class="pg-row-checkbox"></span>');
            $grid->AddSingleRecordViewColumn($column);
            
            //
            // View column for dte_status field
            //
            $column = new DateTimeViewColumn('dte_status', 'dte_status', 'Data stato', $this->dataset);
            $column->SetOrderable(true);
            $column->SetDateTimeFormat('Y-m-d');
            $grid->AddSingleRecordViewColumn($column);
            
            //
            // View column for is_usable field
            //
            $column = new CheckboxViewColumn('is_usable', 'is_usable', 'Agibile', $this->dataset);
            $column->SetOrderable(true);
            $column->setDisplayValues('<span class="pg-row-checkbox checked"></span>', '<span class="pg-row-checkbox"></span>');
            $grid->AddSingleRecordViewColumn($column);
            
            //
            // View column for dte_usable field
            //
            $column = new DateTimeViewColumn('dte_usable', 'dte_usable', 'In data', $this->dataset);
            $column->SetOrderable(true);
            $column->SetDateTimeFormat('Y-m-d');
            $grid->AddSingleRecordViewColumn($column);
            
            //
            // View column for is_safe field
            //
            $column = new TextViewColumn('is_safe', 'is_safe', 'Ctrl. SGS', $this->dataset);
            $column->SetOrderable(true);
            $grid->AddSingleRecordViewColumn($column);
            
            //
            // View column for dte_safe field
            //
            $column = new DateTimeViewColumn('dte_safe', 'dte_safe', 'In data', $this->dataset);
            $column->SetOrderable(true);
            $column->SetDateTimeFormat('Y-m-d');
            $grid->AddSingleRecordViewColumn($column);
            
            //
            // View column for is_audited field
            //
            $column = new CheckboxViewColumn('is_audited', 'is_audited', 'Audit superato', $this->dataset);
            $column->SetOrderable(true);
            $column->setDisplayValues('<span class="pg-row-checkbox checked"></span>', '<span class="pg-row-checkbox"></span>');
            $grid->AddSingleRecordViewColumn($column);
            
            //
            // View column for dte_audit field
            //
            $column = new DateTimeViewColumn('dte_audit', 'dte_audit', 'In data', $this->dataset);
            $column->SetOrderable(true);
            $column->SetDateTimeFormat('Y-m-d');
            $grid->AddSingleRecordViewColumn($column);
            
            //
            // View column for audit_notes field
            //
            $column = new TextViewColumn('audit_notes', 'audit_notes', 'Note Audit', $this->dataset);
            $column->SetOrderable(true);
            $grid->AddSingleRecordViewColumn($column);
            
            //
            // View column for volume_installed field
            //
            $column = new NumberViewColumn('volume_installed', 'volume_installed', 'Volume installato', $this->dataset);
            $column->SetOrderable(true);
            $column->setNumberAfterDecimal(2);
            $column->setThousandsSeparator(',');
            $column->setDecimalSeparator('.');
            $grid->AddSingleRecordViewColumn($column);
            
            //
            // View column for stepable_standard field
            //
            $column = new NumberViewColumn('stepable_standard', 'stepable_standard', 'Calpestabile std (m2)', $this->dataset);
            $column->SetOrderable(true);
            $column->setNumberAfterDecimal(2);
            $column->setThousandsSeparator(',');
            $column->setDecimalSeparator('.');
            $grid->AddSingleRecordViewColumn($column);
            
            //
            // View column for work_mont field
            //
            $column = new NumberViewColumn('work_mont', 'work_mont', 'Vol. Montato', $this->dataset);
            $column->SetOrderable(true);
            $column->setNumberAfterDecimal(2);
            $column->setThousandsSeparator(',');
            $column->setDecimalSeparator('.');
            $grid->AddSingleRecordViewColumn($column);
            
            //
            // View column for work_smont field
            //
            $column = new NumberViewColumn('work_smont', 'work_smont', 'Vol. Smontato', $this->dataset);
            $column->SetOrderable(true);
            $column->setNumberAfterDecimal(2);
            $column->setThousandsSeparator(',');
            $column->setDecimalSeparator('.');
            $grid->AddSingleRecordViewColumn($column);
            
            //
            // View column for anchorings field
            //
            $column = new NumberViewColumn('anchorings', 'anchorings', 'N° giunti per ancoraggi', $this->dataset);
            $column->SetOrderable(true);
            $column->setNumberAfterDecimal(0);
            $column->setThousandsSeparator(',');
            $column->setDecimalSeparator('');
            $grid->AddSingleRecordViewColumn($column);
            
            //
            // View column for request_desc field
            //
            $column = new TextViewColumn('scf_request_id', 'LA4', 'Richiesta associata', $this->dataset);
            $column->SetOrderable(true);
            $grid->AddSingleRecordViewColumn($column);
            
            //
            // View column for contr_note field
            //
            $column = new TextViewColumn('contr_note', 'contr_note', 'Note', $this->dataset);
            $column->SetOrderable(true);
            $grid->AddSingleRecordViewColumn($column);
            
            //
            // View column for note_required field
            //
            $column = new CheckboxViewColumn('note_required', 'note_required', 'Note Required', $this->dataset);
            $column->SetOrderable(true);
            $column->setDisplayValues('<span class="pg-row-checkbox checked"></span>', '<span class="pg-row-checkbox"></span>');
            $grid->AddSingleRecordViewColumn($column);
        }
    
        protected function AddEditColumns(Grid $grid)
        {
            //
            // Edit column for montsmont field
            //
            $editor = new DynamicCombobox('montsmont_edit', $this->CreateLinkBuilder());
            $editor->setAllowClear(true);
            $editor->setMinimumInputLength(0);
            $lookupDataset = new TableDataset(
                PgConnectionFactory::getInstance(),
                GetConnectionOptions(),
                '"x"."montsmont"');
            $lookupDataset->addFields(
                array(
                    new StringField('code', true, true),
                    new StringField('description', true)
                )
            );
            $lookupDataset->setOrderByField('description', 'ASC');
            $editColumn = new DynamicLookupEditColumn('Fase', 'montsmont', 'LA2', 'edit_scf_scaffolding_scf_scaffolding_state_montsmont_search', $editor, $this->dataset, $lookupDataset, 'code', 'description', '');
            $validator = new RequiredValidator(StringUtils::Format($this->GetLocalizerCaptions()->GetMessageString('RequiredValidationMessage'), $editColumn->GetCaption()));
            $editor->GetValidatorCollection()->AddValidator($validator);
            $editColumn->setAllowListCellEdit(false);
            $editColumn->setAllowSingleViewCellEdit(false);
            $this->ApplyCommonColumnEditProperties($editColumn);
            $grid->AddEditColumn($editColumn);
            
            //
            // Edit column for capannina field
            //
            $editor = new CheckBox('capannina_edit');
            $editColumn = new CustomEditColumn('Capannina', 'capannina', $editor, $this->dataset);
            $editColumn->SetAllowSetToNull(true);
            $editColumn->setAllowListCellEdit(false);
            $editColumn->setAllowSingleViewCellEdit(false);
            $this->ApplyCommonColumnEditProperties($editColumn);
            $grid->AddEditColumn($editColumn);
            
            //
            // Edit column for telo_antivento field
            //
            $editor = new CheckBox('telo_antivento_edit');
            $editColumn = new CustomEditColumn('Telo Antivento', 'telo_antivento', $editor, $this->dataset);
            $editColumn->SetAllowSetToNull(true);
            $editColumn->setAllowListCellEdit(false);
            $editColumn->setAllowSingleViewCellEdit(false);
            $this->ApplyCommonColumnEditProperties($editColumn);
            $grid->AddEditColumn($editColumn);
            
            //
            // Edit column for dte_status field
            //
            $editor = new DateTimeEdit('dte_status_edit', false, 'Y-m-d');
            $editColumn = new CustomEditColumn('Data stato', 'dte_status', $editor, $this->dataset);
            $editColumn->SetAllowSetToNull(true);
            $editColumn->setAllowListCellEdit(false);
            $editColumn->setAllowSingleViewCellEdit(false);
            $this->ApplyCommonColumnEditProperties($editColumn);
            $grid->AddEditColumn($editColumn);
            
            //
            // Edit column for is_usable field
            //
            $editor = new CheckBox('is_usable_edit');
            $editColumn = new CustomEditColumn('Agibile', 'is_usable', $editor, $this->dataset);
            $validator = new RequiredValidator(StringUtils::Format($this->GetLocalizerCaptions()->GetMessageString('RequiredValidationMessage'), $editColumn->GetCaption()));
            $editor->GetValidatorCollection()->AddValidator($validator);
            $editColumn->setAllowListCellEdit(false);
            $editColumn->setAllowSingleViewCellEdit(false);
            $this->ApplyCommonColumnEditProperties($editColumn);
            $grid->AddEditColumn($editColumn);
            
            //
            // Edit column for is_safe field
            //
            $editor = new RadioEdit('is_safe_edit');
            $editor->SetDisplayMode(RadioEdit::InlineMode);
            $editor->addChoice('--', 'Controllo non eseguito');
            $editor->addChoice('NON SICURO', 'Non sicuro');
            $editor->addChoice('SICURO', 'Sicuro');
            $editColumn = new CustomEditColumn('Ctrl. SGS', 'is_safe', $editor, $this->dataset);
            $validator = new RequiredValidator(StringUtils::Format($this->GetLocalizerCaptions()->GetMessageString('RequiredValidationMessage'), $editColumn->GetCaption()));
            $editor->GetValidatorCollection()->AddValidator($validator);
            $editColumn->setAllowListCellEdit(false);
            $editColumn->setAllowSingleViewCellEdit(false);
            $this->ApplyCommonColumnEditProperties($editColumn);
            $grid->AddEditColumn($editColumn);
            
            //
            // Edit column for is_audited field
            //
            $editor = new CheckBox('is_audited_edit');
            $editColumn = new CustomEditColumn('Audit superato', 'is_audited', $editor, $this->dataset);
            $validator = new RequiredValidator(StringUtils::Format($this->GetLocalizerCaptions()->GetMessageString('RequiredValidationMessage'), $editColumn->GetCaption()));
            $editor->GetValidatorCollection()->AddValidator($validator);
            $editColumn->setAllowListCellEdit(false);
            $editColumn->setAllowSingleViewCellEdit(false);
            $this->ApplyCommonColumnEditProperties($editColumn);
            $grid->AddEditColumn($editColumn);
            
            //
            // Edit column for audit_notes field
            //
            $editor = new TextAreaEdit('audit_notes_edit', 50, 8);
            $editColumn = new CustomEditColumn('Note Audit', 'audit_notes', $editor, $this->dataset);
            $editColumn->SetAllowSetToNull(true);
            $editColumn->setAllowListCellEdit(false);
            $editColumn->setAllowSingleViewCellEdit(false);
            $this->ApplyCommonColumnEditProperties($editColumn);
            $grid->AddEditColumn($editColumn);
            
            //
            // Edit column for anchorings field
            //
            $editor = new TextEdit('anchorings_edit');
            $editColumn = new CustomEditColumn('N° giunti per ancoraggi', 'anchorings', $editor, $this->dataset);
            $editColumn->SetAllowSetToNull(true);
            $editColumn->setAllowListCellEdit(false);
            $editColumn->setAllowSingleViewCellEdit(false);
            $this->ApplyCommonColumnEditProperties($editColumn);
            $grid->AddEditColumn($editColumn);
            
            //
            // Edit column for scf_request_id field
            //
            $editor = new DynamicCombobox('scf_request_id_edit', $this->CreateLinkBuilder());
            $editor->setAllowClear(true);
            $editor->setMinimumInputLength(0);
            $editor->setFormatSelection('return item.formatted_value;');
            $editor->setFormatResult('return item.formatted_value;');
            $lookupDataset = new TableDataset(
                PgConnectionFactory::getInstance(),
                GetConnectionOptions(),
                '"tr"."scf_request"');
            $lookupDataset->addFields(
                array(
                    new IntegerField('id', true, true, true),
                    new IntegerField('scaffolding_id', true),
                    new StringField('response', true),
                    new DateTimeField('target_ts'),
                    new DateTimeField('request_ts'),
                    new StringField('request_desc'),
                    new BooleanField('deleted'),
                    new StringField('request_type', true),
                    new DateTimeField('response_ts'),
                    new IntegerField('contractor'),
                    new BooleanField('done'),
                    new IntegerField('new_state_id'),
                    new DateTimeField('realization_ts'),
                    new StringField('contractor_msg')
                )
            );
            $lookupDataset->setOrderByField('request_desc', 'ASC');
            $editColumn = new DynamicLookupEditColumn('Richiesta associata', 'scf_request_id', 'LA4', 'edit_scf_scaffolding_scf_scaffolding_state_scf_request_id_search', $editor, $this->dataset, $lookupDataset, 'id', 'request_desc', '%request_type% - %request_desc% [Entro: %target_ts%]');
            $editColumn->SetAllowSetToNull(true);
            $editColumn->setAllowListCellEdit(false);
            $editColumn->setAllowSingleViewCellEdit(false);
            $this->ApplyCommonColumnEditProperties($editColumn);
            $grid->AddEditColumn($editColumn);
            
            //
            // Edit column for contr_note field
            //
            $editor = new TextAreaEdit('contr_note_edit', 50, 3);
            $editColumn = new CustomEditColumn('Note', 'contr_note', $editor, $this->dataset);
            $editColumn->SetAllowSetToNull(true);
            $editColumn->setAllowListCellEdit(false);
            $editColumn->setAllowSingleViewCellEdit(false);
            $this->ApplyCommonColumnEditProperties($editColumn);
            $grid->AddEditColumn($editColumn);
            
            //
            // Edit column for note_required field
            //
            $editor = new CheckBox('note_required_edit');
            $editColumn = new CustomEditColumn('Note Required', 'note_required', $editor, $this->dataset);
            $editColumn->SetAllowSetToNull(true);
            $editColumn->setAllowListCellEdit(false);
            $editColumn->setAllowSingleViewCellEdit(false);
            $this->ApplyCommonColumnEditProperties($editColumn);
            $grid->AddEditColumn($editColumn);
        }
    
        protected function AddMultiEditColumns(Grid $grid)
        {
            //
            // Edit column for capannina field
            //
            $editor = new CheckBox('capannina_edit');
            $editColumn = new CustomEditColumn('Capannina', 'capannina', $editor, $this->dataset);
            $editColumn->SetAllowSetToNull(true);
            $this->ApplyCommonColumnEditProperties($editColumn);
            $grid->AddMultiEditColumn($editColumn);
            
            //
            // Edit column for telo_antivento field
            //
            $editor = new CheckBox('telo_antivento_edit');
            $editColumn = new CustomEditColumn('Telo Antivento', 'telo_antivento', $editor, $this->dataset);
            $editColumn->SetAllowSetToNull(true);
            $this->ApplyCommonColumnEditProperties($editColumn);
            $grid->AddMultiEditColumn($editColumn);
            
            //
            // Edit column for dte_status field
            //
            $editor = new DateTimeEdit('dte_status_edit', false, 'Y-m-d');
            $editColumn = new CustomEditColumn('Data stato', 'dte_status', $editor, $this->dataset);
            $editColumn->SetAllowSetToNull(true);
            $this->ApplyCommonColumnEditProperties($editColumn);
            $grid->AddMultiEditColumn($editColumn);
            
            //
            // Edit column for is_usable field
            //
            $editor = new CheckBox('is_usable_edit');
            $editColumn = new CustomEditColumn('Agibile', 'is_usable', $editor, $this->dataset);
            $validator = new RequiredValidator(StringUtils::Format($this->GetLocalizerCaptions()->GetMessageString('RequiredValidationMessage'), $editColumn->GetCaption()));
            $editor->GetValidatorCollection()->AddValidator($validator);
            $this->ApplyCommonColumnEditProperties($editColumn);
            $grid->AddMultiEditColumn($editColumn);
            
            //
            // Edit column for is_safe field
            //
            $editor = new RadioEdit('is_safe_edit');
            $editor->SetDisplayMode(RadioEdit::InlineMode);
            $editor->addChoice('--', 'Controllo non eseguito');
            $editor->addChoice('NON SICURO', 'Non sicuro');
            $editor->addChoice('SICURO', 'Sicuro');
            $editColumn = new CustomEditColumn('Ctrl. SGS', 'is_safe', $editor, $this->dataset);
            $validator = new RequiredValidator(StringUtils::Format($this->GetLocalizerCaptions()->GetMessageString('RequiredValidationMessage'), $editColumn->GetCaption()));
            $editor->GetValidatorCollection()->AddValidator($validator);
            $this->ApplyCommonColumnEditProperties($editColumn);
            $grid->AddMultiEditColumn($editColumn);
            
            //
            // Edit column for is_audited field
            //
            $editor = new CheckBox('is_audited_edit');
            $editColumn = new CustomEditColumn('Audit superato', 'is_audited', $editor, $this->dataset);
            $validator = new RequiredValidator(StringUtils::Format($this->GetLocalizerCaptions()->GetMessageString('RequiredValidationMessage'), $editColumn->GetCaption()));
            $editor->GetValidatorCollection()->AddValidator($validator);
            $this->ApplyCommonColumnEditProperties($editColumn);
            $grid->AddMultiEditColumn($editColumn);
            
            //
            // Edit column for anchorings field
            //
            $editor = new TextEdit('anchorings_edit');
            $editColumn = new CustomEditColumn('N° giunti per ancoraggi', 'anchorings', $editor, $this->dataset);
            $editColumn->SetAllowSetToNull(true);
            $this->ApplyCommonColumnEditProperties($editColumn);
            $grid->AddMultiEditColumn($editColumn);
            
            //
            // Edit column for scf_request_id field
            //
            $editor = new DynamicCombobox('scf_request_id_edit', $this->CreateLinkBuilder());
            $editor->setAllowClear(true);
            $editor->setMinimumInputLength(0);
            $editor->setFormatSelection('return item.formatted_value;');
            $editor->setFormatResult('return item.formatted_value;');
            $lookupDataset = new TableDataset(
                PgConnectionFactory::getInstance(),
                GetConnectionOptions(),
                '"tr"."scf_request"');
            $lookupDataset->addFields(
                array(
                    new IntegerField('id', true, true, true),
                    new IntegerField('scaffolding_id', true),
                    new StringField('response', true),
                    new DateTimeField('target_ts'),
                    new DateTimeField('request_ts'),
                    new StringField('request_desc'),
                    new BooleanField('deleted'),
                    new StringField('request_type', true),
                    new DateTimeField('response_ts'),
                    new IntegerField('contractor'),
                    new BooleanField('done'),
                    new IntegerField('new_state_id'),
                    new DateTimeField('realization_ts'),
                    new StringField('contractor_msg')
                )
            );
            $lookupDataset->setOrderByField('request_desc', 'ASC');
            $editColumn = new DynamicLookupEditColumn('Richiesta associata', 'scf_request_id', 'LA4', 'multi_edit_scf_scaffolding_scf_scaffolding_state_scf_request_id_search', $editor, $this->dataset, $lookupDataset, 'id', 'request_desc', '%request_type% - %request_desc% [Entro: %target_ts%]');
            $editColumn->SetAllowSetToNull(true);
            $this->ApplyCommonColumnEditProperties($editColumn);
            $grid->AddMultiEditColumn($editColumn);
            
            //
            // Edit column for contr_note field
            //
            $editor = new TextAreaEdit('contr_note_edit', 50, 3);
            $editColumn = new CustomEditColumn('Note', 'contr_note', $editor, $this->dataset);
            $editColumn->SetAllowSetToNull(true);
            $this->ApplyCommonColumnEditProperties($editColumn);
            $grid->AddMultiEditColumn($editColumn);
            
            //
            // Edit column for note_required field
            //
            $editor = new CheckBox('note_required_edit');
            $editColumn = new CustomEditColumn('Note Required', 'note_required', $editor, $this->dataset);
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
            // Edit column for scaffolding_id field
            //
            $editor = new DynamicCombobox('scaffolding_id_edit', $this->CreateLinkBuilder());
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
                    new StringField('temp_eq_section'),
                    new StringField('temp_eq_object_type'),
                    new StringField('temp_eq_fun_loc')
                )
            );
            $lookupDataset->setOrderByField('id', 'ASC');
            $editColumn = new DynamicLookupEditColumn('Scaffolding Id', 'scaffolding_id', 'LA1', 'insert_scf_scaffolding_scf_scaffolding_state_scaffolding_id_search', $editor, $this->dataset, $lookupDataset, 'id', 'id', '');
            $editColumn->SetReadOnly(true);
            $editColumn->setVisible(false);
            $editColumn->SetAllowSetToNull(true);
            $this->ApplyCommonColumnEditProperties($editColumn);
            $grid->AddInsertColumn($editColumn);
            
            //
            // Edit column for montsmont field
            //
            $editor = new DynamicCombobox('montsmont_edit', $this->CreateLinkBuilder());
            $editor->setAllowClear(true);
            $editor->setMinimumInputLength(0);
            $lookupDataset = new TableDataset(
                PgConnectionFactory::getInstance(),
                GetConnectionOptions(),
                '"x"."montsmont"');
            $lookupDataset->addFields(
                array(
                    new StringField('code', true, true),
                    new StringField('description', true)
                )
            );
            $lookupDataset->setOrderByField('description', 'ASC');
            $editColumn = new DynamicLookupEditColumn('Fase', 'montsmont', 'LA2', 'insert_scf_scaffolding_scf_scaffolding_state_montsmont_search', $editor, $this->dataset, $lookupDataset, 'code', 'description', '');
            $validator = new RequiredValidator(StringUtils::Format($this->GetLocalizerCaptions()->GetMessageString('RequiredValidationMessage'), $editColumn->GetCaption()));
            $editor->GetValidatorCollection()->AddValidator($validator);
            $this->ApplyCommonColumnEditProperties($editColumn);
            $grid->AddInsertColumn($editColumn);
            
            //
            // Edit column for capannina field
            //
            $editor = new CheckBox('capannina_edit');
            $editColumn = new CustomEditColumn('Capannina', 'capannina', $editor, $this->dataset);
            $editColumn->SetAllowSetToNull(true);
            $this->ApplyCommonColumnEditProperties($editColumn);
            $grid->AddInsertColumn($editColumn);
            
            //
            // Edit column for telo_antivento field
            //
            $editor = new CheckBox('telo_antivento_edit');
            $editColumn = new CustomEditColumn('Telo Antivento', 'telo_antivento', $editor, $this->dataset);
            $editColumn->SetAllowSetToNull(true);
            $this->ApplyCommonColumnEditProperties($editColumn);
            $grid->AddInsertColumn($editColumn);
            
            //
            // Edit column for dte_status field
            //
            $editor = new DateTimeEdit('dte_status_edit', false, 'Y-m-d');
            $editColumn = new CustomEditColumn('Data stato', 'dte_status', $editor, $this->dataset);
            $editColumn->SetAllowSetToNull(true);
            $editColumn->SetInsertDefaultValue('%CURRENT_DATE%');
            $this->ApplyCommonColumnEditProperties($editColumn);
            $grid->AddInsertColumn($editColumn);
            
            //
            // Edit column for is_audited field
            //
            $editor = new CheckBox('is_audited_edit');
            $editColumn = new CustomEditColumn('Audit superato', 'is_audited', $editor, $this->dataset);
            $validator = new RequiredValidator(StringUtils::Format($this->GetLocalizerCaptions()->GetMessageString('RequiredValidationMessage'), $editColumn->GetCaption()));
            $editor->GetValidatorCollection()->AddValidator($validator);
            $this->ApplyCommonColumnEditProperties($editColumn);
            $grid->AddInsertColumn($editColumn);
            
            //
            // Edit column for audit_notes field
            //
            $editor = new TextAreaEdit('audit_notes_edit', 50, 8);
            $editColumn = new CustomEditColumn('Note Audit', 'audit_notes', $editor, $this->dataset);
            $editColumn->SetAllowSetToNull(true);
            $this->ApplyCommonColumnEditProperties($editColumn);
            $grid->AddInsertColumn($editColumn);
            
            //
            // Edit column for anchorings field
            //
            $editor = new TextEdit('anchorings_edit');
            $editColumn = new CustomEditColumn('N° giunti per ancoraggi', 'anchorings', $editor, $this->dataset);
            $editColumn->SetAllowSetToNull(true);
            $this->ApplyCommonColumnEditProperties($editColumn);
            $grid->AddInsertColumn($editColumn);
            
            //
            // Edit column for scf_request_id field
            //
            $editor = new DynamicCombobox('scf_request_id_edit', $this->CreateLinkBuilder());
            $editor->setAllowClear(true);
            $editor->setMinimumInputLength(0);
            $editor->setFormatSelection('return item.formatted_value;');
            $editor->setFormatResult('return item.formatted_value;');
            $lookupDataset = new TableDataset(
                PgConnectionFactory::getInstance(),
                GetConnectionOptions(),
                '"tr"."scf_request"');
            $lookupDataset->addFields(
                array(
                    new IntegerField('id', true, true, true),
                    new IntegerField('scaffolding_id', true),
                    new StringField('response', true),
                    new DateTimeField('target_ts'),
                    new DateTimeField('request_ts'),
                    new StringField('request_desc'),
                    new BooleanField('deleted'),
                    new StringField('request_type', true),
                    new DateTimeField('response_ts'),
                    new IntegerField('contractor'),
                    new BooleanField('done'),
                    new IntegerField('new_state_id'),
                    new DateTimeField('realization_ts'),
                    new StringField('contractor_msg')
                )
            );
            $lookupDataset->setOrderByField('request_desc', 'ASC');
            $editColumn = new DynamicLookupEditColumn('Richiesta associata', 'scf_request_id', 'LA4', 'insert_scf_scaffolding_scf_scaffolding_state_scf_request_id_search', $editor, $this->dataset, $lookupDataset, 'id', 'request_desc', '%request_type% - %request_desc% [Entro: %target_ts%]');
            $editColumn->SetAllowSetToNull(true);
            $this->ApplyCommonColumnEditProperties($editColumn);
            $grid->AddInsertColumn($editColumn);
            
            //
            // Edit column for contr_note field
            //
            $editor = new TextAreaEdit('contr_note_edit', 50, 3);
            $editColumn = new CustomEditColumn('Note', 'contr_note', $editor, $this->dataset);
            $editColumn->SetAllowSetToNull(true);
            $this->ApplyCommonColumnEditProperties($editColumn);
            $grid->AddInsertColumn($editColumn);
            
            //
            // Edit column for note_required field
            //
            $editor = new CheckBox('note_required_edit');
            $editColumn = new CustomEditColumn('Note Required', 'note_required', $editor, $this->dataset);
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
            // View column for description field
            //
            $column = new TextViewColumn('montsmont', 'LA2', 'Fase', $this->dataset);
            $column->SetOrderable(true);
            $grid->AddPrintColumn($column);
            
            //
            // View column for capannina field
            //
            $column = new CheckboxViewColumn('capannina', 'capannina', 'Capannina', $this->dataset);
            $column->SetOrderable(true);
            $column->setDisplayValues('<span class="pg-row-checkbox checked"></span>', '<span class="pg-row-checkbox"></span>');
            $grid->AddPrintColumn($column);
            
            //
            // View column for telo_antivento field
            //
            $column = new CheckboxViewColumn('telo_antivento', 'telo_antivento', 'Telo Antivento', $this->dataset);
            $column->SetOrderable(true);
            $column->setDisplayValues('<span class="pg-row-checkbox checked"></span>', '<span class="pg-row-checkbox"></span>');
            $grid->AddPrintColumn($column);
            
            //
            // View column for dte_status field
            //
            $column = new DateTimeViewColumn('dte_status', 'dte_status', 'Data stato', $this->dataset);
            $column->SetOrderable(true);
            $column->SetDateTimeFormat('Y-m-d');
            $grid->AddPrintColumn($column);
            
            //
            // View column for is_usable field
            //
            $column = new CheckboxViewColumn('is_usable', 'is_usable', 'Agibile', $this->dataset);
            $column->SetOrderable(true);
            $column->setDisplayValues('<span class="pg-row-checkbox checked"></span>', '<span class="pg-row-checkbox"></span>');
            $grid->AddPrintColumn($column);
            
            //
            // View column for is_safe field
            //
            $column = new TextViewColumn('is_safe', 'is_safe', 'Ctrl. SGS', $this->dataset);
            $column->SetOrderable(true);
            $grid->AddPrintColumn($column);
            
            //
            // View column for is_audited field
            //
            $column = new CheckboxViewColumn('is_audited', 'is_audited', 'Audit superato', $this->dataset);
            $column->SetOrderable(true);
            $column->setDisplayValues('<span class="pg-row-checkbox checked"></span>', '<span class="pg-row-checkbox"></span>');
            $grid->AddPrintColumn($column);
            
            //
            // View column for audit_notes field
            //
            $column = new TextViewColumn('audit_notes', 'audit_notes', 'Note Audit', $this->dataset);
            $column->SetOrderable(true);
            $grid->AddPrintColumn($column);
            
            //
            // View column for volume_installed field
            //
            $column = new NumberViewColumn('volume_installed', 'volume_installed', 'Volume installato', $this->dataset);
            $column->SetOrderable(true);
            $column->setNumberAfterDecimal(2);
            $column->setThousandsSeparator(',');
            $column->setDecimalSeparator('.');
            $grid->AddPrintColumn($column);
            
            //
            // View column for stepable_installed field
            //
            $column = new NumberViewColumn('stepable_installed', 'stepable_installed', 'Calpestabile (m2)', $this->dataset);
            $column->SetOrderable(true);
            $column->setNumberAfterDecimal(2);
            $column->setThousandsSeparator(',');
            $column->setDecimalSeparator('.');
            $grid->AddPrintColumn($column);
            
            //
            // View column for stepable_standard field
            //
            $column = new NumberViewColumn('stepable_standard', 'stepable_standard', 'Calpestabile std (m2)', $this->dataset);
            $column->SetOrderable(true);
            $column->setNumberAfterDecimal(2);
            $column->setThousandsSeparator(',');
            $column->setDecimalSeparator('.');
            $grid->AddPrintColumn($column);
            
            //
            // View column for work_mont field
            //
            $column = new NumberViewColumn('work_mont', 'work_mont', 'Vol. Montato', $this->dataset);
            $column->SetOrderable(true);
            $column->setNumberAfterDecimal(2);
            $column->setThousandsSeparator(',');
            $column->setDecimalSeparator('.');
            $grid->AddPrintColumn($column);
            
            //
            // View column for work_smont field
            //
            $column = new NumberViewColumn('work_smont', 'work_smont', 'Vol. Smontato', $this->dataset);
            $column->SetOrderable(true);
            $column->setNumberAfterDecimal(2);
            $column->setThousandsSeparator(',');
            $column->setDecimalSeparator('.');
            $grid->AddPrintColumn($column);
            
            //
            // View column for anchorings field
            //
            $column = new NumberViewColumn('anchorings', 'anchorings', 'N° giunti per ancoraggi', $this->dataset);
            $column->SetOrderable(true);
            $column->setNumberAfterDecimal(0);
            $column->setThousandsSeparator(',');
            $column->setDecimalSeparator('');
            $grid->AddPrintColumn($column);
            
            //
            // View column for request_desc field
            //
            $column = new TextViewColumn('scf_request_id', 'LA4', 'Richiesta associata', $this->dataset);
            $column->SetOrderable(true);
            $grid->AddPrintColumn($column);
            
            //
            // View column for contr_note field
            //
            $column = new TextViewColumn('contr_note', 'contr_note', 'Note', $this->dataset);
            $column->SetOrderable(true);
            $grid->AddPrintColumn($column);
            
            //
            // View column for note_required field
            //
            $column = new CheckboxViewColumn('note_required', 'note_required', 'Note Required', $this->dataset);
            $column->SetOrderable(true);
            $column->setDisplayValues('<span class="pg-row-checkbox checked"></span>', '<span class="pg-row-checkbox"></span>');
            $grid->AddPrintColumn($column);
        }
    
        protected function AddExportColumns(Grid $grid)
        {
            //
            // View column for description field
            //
            $column = new TextViewColumn('montsmont', 'LA2', 'Fase', $this->dataset);
            $column->SetOrderable(true);
            $grid->AddExportColumn($column);
            
            //
            // View column for capannina field
            //
            $column = new CheckboxViewColumn('capannina', 'capannina', 'Capannina', $this->dataset);
            $column->SetOrderable(true);
            $column->setDisplayValues('<span class="pg-row-checkbox checked"></span>', '<span class="pg-row-checkbox"></span>');
            $grid->AddExportColumn($column);
            
            //
            // View column for telo_antivento field
            //
            $column = new CheckboxViewColumn('telo_antivento', 'telo_antivento', 'Telo Antivento', $this->dataset);
            $column->SetOrderable(true);
            $column->setDisplayValues('<span class="pg-row-checkbox checked"></span>', '<span class="pg-row-checkbox"></span>');
            $grid->AddExportColumn($column);
            
            //
            // View column for dte_status field
            //
            $column = new DateTimeViewColumn('dte_status', 'dte_status', 'Data stato', $this->dataset);
            $column->SetOrderable(true);
            $column->SetDateTimeFormat('Y-m-d');
            $grid->AddExportColumn($column);
            
            //
            // View column for is_usable field
            //
            $column = new CheckboxViewColumn('is_usable', 'is_usable', 'Agibile', $this->dataset);
            $column->SetOrderable(true);
            $column->setDisplayValues('<span class="pg-row-checkbox checked"></span>', '<span class="pg-row-checkbox"></span>');
            $grid->AddExportColumn($column);
            
            //
            // View column for is_safe field
            //
            $column = new TextViewColumn('is_safe', 'is_safe', 'Ctrl. SGS', $this->dataset);
            $column->SetOrderable(true);
            $grid->AddExportColumn($column);
            
            //
            // View column for is_audited field
            //
            $column = new CheckboxViewColumn('is_audited', 'is_audited', 'Audit superato', $this->dataset);
            $column->SetOrderable(true);
            $column->setDisplayValues('<span class="pg-row-checkbox checked"></span>', '<span class="pg-row-checkbox"></span>');
            $grid->AddExportColumn($column);
            
            //
            // View column for audit_notes field
            //
            $column = new TextViewColumn('audit_notes', 'audit_notes', 'Note Audit', $this->dataset);
            $column->SetOrderable(true);
            $grid->AddExportColumn($column);
            
            //
            // View column for volume_installed field
            //
            $column = new NumberViewColumn('volume_installed', 'volume_installed', 'Volume installato', $this->dataset);
            $column->SetOrderable(true);
            $column->setNumberAfterDecimal(2);
            $column->setThousandsSeparator(',');
            $column->setDecimalSeparator('.');
            $grid->AddExportColumn($column);
            
            //
            // View column for stepable_installed field
            //
            $column = new NumberViewColumn('stepable_installed', 'stepable_installed', 'Calpestabile (m2)', $this->dataset);
            $column->SetOrderable(true);
            $column->setNumberAfterDecimal(2);
            $column->setThousandsSeparator(',');
            $column->setDecimalSeparator('.');
            $grid->AddExportColumn($column);
            
            //
            // View column for stepable_standard field
            //
            $column = new NumberViewColumn('stepable_standard', 'stepable_standard', 'Calpestabile std (m2)', $this->dataset);
            $column->SetOrderable(true);
            $column->setNumberAfterDecimal(2);
            $column->setThousandsSeparator(',');
            $column->setDecimalSeparator('.');
            $grid->AddExportColumn($column);
            
            //
            // View column for work_mont field
            //
            $column = new NumberViewColumn('work_mont', 'work_mont', 'Vol. Montato', $this->dataset);
            $column->SetOrderable(true);
            $column->setNumberAfterDecimal(2);
            $column->setThousandsSeparator(',');
            $column->setDecimalSeparator('.');
            $grid->AddExportColumn($column);
            
            //
            // View column for work_smont field
            //
            $column = new NumberViewColumn('work_smont', 'work_smont', 'Vol. Smontato', $this->dataset);
            $column->SetOrderable(true);
            $column->setNumberAfterDecimal(2);
            $column->setThousandsSeparator(',');
            $column->setDecimalSeparator('.');
            $grid->AddExportColumn($column);
            
            //
            // View column for anchorings field
            //
            $column = new NumberViewColumn('anchorings', 'anchorings', 'N° giunti per ancoraggi', $this->dataset);
            $column->SetOrderable(true);
            $column->setNumberAfterDecimal(0);
            $column->setThousandsSeparator(',');
            $column->setDecimalSeparator('');
            $grid->AddExportColumn($column);
            
            //
            // View column for request_desc field
            //
            $column = new TextViewColumn('scf_request_id', 'LA4', 'Richiesta associata', $this->dataset);
            $column->SetOrderable(true);
            $grid->AddExportColumn($column);
            
            //
            // View column for contr_note field
            //
            $column = new TextViewColumn('contr_note', 'contr_note', 'Note', $this->dataset);
            $column->SetOrderable(true);
            $grid->AddExportColumn($column);
            
            //
            // View column for note_required field
            //
            $column = new CheckboxViewColumn('note_required', 'note_required', 'Note Required', $this->dataset);
            $column->SetOrderable(true);
            $column->setDisplayValues('<span class="pg-row-checkbox checked"></span>', '<span class="pg-row-checkbox"></span>');
            $grid->AddExportColumn($column);
        }
    
        private function AddCompareColumns(Grid $grid)
        {
            //
            // View column for description field
            //
            $column = new TextViewColumn('montsmont', 'LA2', 'Fase', $this->dataset);
            $column->SetOrderable(true);
            $grid->AddCompareColumn($column);
            
            //
            // View column for capannina field
            //
            $column = new CheckboxViewColumn('capannina', 'capannina', 'Capannina', $this->dataset);
            $column->SetOrderable(true);
            $column->setDisplayValues('<span class="pg-row-checkbox checked"></span>', '<span class="pg-row-checkbox"></span>');
            $grid->AddCompareColumn($column);
            
            //
            // View column for telo_antivento field
            //
            $column = new CheckboxViewColumn('telo_antivento', 'telo_antivento', 'Telo Antivento', $this->dataset);
            $column->SetOrderable(true);
            $column->setDisplayValues('<span class="pg-row-checkbox checked"></span>', '<span class="pg-row-checkbox"></span>');
            $grid->AddCompareColumn($column);
            
            //
            // View column for dte_status field
            //
            $column = new DateTimeViewColumn('dte_status', 'dte_status', 'Data stato', $this->dataset);
            $column->SetOrderable(true);
            $column->SetDateTimeFormat('Y-m-d');
            $grid->AddCompareColumn($column);
            
            //
            // View column for is_usable field
            //
            $column = new CheckboxViewColumn('is_usable', 'is_usable', 'Agibile', $this->dataset);
            $column->SetOrderable(true);
            $column->setDisplayValues('<span class="pg-row-checkbox checked"></span>', '<span class="pg-row-checkbox"></span>');
            $grid->AddCompareColumn($column);
            
            //
            // View column for is_safe field
            //
            $column = new TextViewColumn('is_safe', 'is_safe', 'Ctrl. SGS', $this->dataset);
            $column->SetOrderable(true);
            $grid->AddCompareColumn($column);
            
            //
            // View column for is_audited field
            //
            $column = new CheckboxViewColumn('is_audited', 'is_audited', 'Audit superato', $this->dataset);
            $column->SetOrderable(true);
            $column->setDisplayValues('<span class="pg-row-checkbox checked"></span>', '<span class="pg-row-checkbox"></span>');
            $grid->AddCompareColumn($column);
            
            //
            // View column for audit_notes field
            //
            $column = new TextViewColumn('audit_notes', 'audit_notes', 'Note Audit', $this->dataset);
            $column->SetOrderable(true);
            $grid->AddCompareColumn($column);
            
            //
            // View column for volume_installed field
            //
            $column = new NumberViewColumn('volume_installed', 'volume_installed', 'Volume installato', $this->dataset);
            $column->SetOrderable(true);
            $column->setNumberAfterDecimal(2);
            $column->setThousandsSeparator(',');
            $column->setDecimalSeparator('.');
            $grid->AddCompareColumn($column);
            
            //
            // View column for stepable_installed field
            //
            $column = new NumberViewColumn('stepable_installed', 'stepable_installed', 'Calpestabile (m2)', $this->dataset);
            $column->SetOrderable(true);
            $column->setNumberAfterDecimal(2);
            $column->setThousandsSeparator(',');
            $column->setDecimalSeparator('.');
            $grid->AddCompareColumn($column);
            
            //
            // View column for stepable_standard field
            //
            $column = new NumberViewColumn('stepable_standard', 'stepable_standard', 'Calpestabile std (m2)', $this->dataset);
            $column->SetOrderable(true);
            $column->setNumberAfterDecimal(2);
            $column->setThousandsSeparator(',');
            $column->setDecimalSeparator('.');
            $grid->AddCompareColumn($column);
            
            //
            // View column for work_mont field
            //
            $column = new NumberViewColumn('work_mont', 'work_mont', 'Vol. Montato', $this->dataset);
            $column->SetOrderable(true);
            $column->setNumberAfterDecimal(2);
            $column->setThousandsSeparator(',');
            $column->setDecimalSeparator('.');
            $grid->AddCompareColumn($column);
            
            //
            // View column for work_smont field
            //
            $column = new NumberViewColumn('work_smont', 'work_smont', 'Vol. Smontato', $this->dataset);
            $column->SetOrderable(true);
            $column->setNumberAfterDecimal(2);
            $column->setThousandsSeparator(',');
            $column->setDecimalSeparator('.');
            $grid->AddCompareColumn($column);
            
            //
            // View column for anchorings field
            //
            $column = new NumberViewColumn('anchorings', 'anchorings', 'N° giunti per ancoraggi', $this->dataset);
            $column->SetOrderable(true);
            $column->setNumberAfterDecimal(0);
            $column->setThousandsSeparator(',');
            $column->setDecimalSeparator('');
            $grid->AddCompareColumn($column);
            
            //
            // View column for request_desc field
            //
            $column = new TextViewColumn('scf_request_id', 'LA4', 'Richiesta associata', $this->dataset);
            $column->SetOrderable(true);
            $grid->AddCompareColumn($column);
            
            //
            // View column for contr_note field
            //
            $column = new TextViewColumn('contr_note', 'contr_note', 'Note', $this->dataset);
            $column->SetOrderable(true);
            $grid->AddCompareColumn($column);
            
            //
            // View column for note_required field
            //
            $column = new CheckboxViewColumn('note_required', 'note_required', 'Note Required', $this->dataset);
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
            $result->setTableCondensed(true);
            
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
            $defaultSortedColumns[] = new SortColumn('dte_status', 'ASC');
            $defaultSortedColumns[] = new SortColumn('id', 'ASC');
            $result->setDefaultOrdering($defaultSortedColumns);
            $result->SetUseFixedHeader(false);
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
            $result->setTableCondensed(true);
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
            $this->setAllowedActions(array('view', 'insert', 'copy', 'edit', 'multi-edit', 'delete', 'multi-delete'));
            $this->setPrintListAvailable(true);
            $this->setPrintListRecordAvailable(true);
            $this->setPrintOneRecordAvailable(true);
            $this->setAllowPrintSelectedRecords(true);
            $this->setExportListAvailable(array('pdf', 'excel', 'csv'));
            $this->setExportSelectedRecordsAvailable(array('pdf', 'excel', 'csv'));
            $this->setExportListRecordAvailable(array());
            $this->setExportOneRecordAvailable(array('pdf', 'excel', 'csv'));
    
            return $result;
        }
     
        protected function setClientSideEvents(Grid $grid) {
            $grid->SetInsertClientEditorValueChangedScript('const audit_checkbox = document.querySelector(\'input[name="is_audited_edit"]\');
            const responsible_in = document.querySelector(\'[data-column="responsible"]\');
            const anchorings_in = document.querySelector(\'[data-column="anchorings"]\');
            const audit_notes = document.querySelector(\'textarea[name="audit_notes_edit"]\');
            const capannina = document.querySelector(\'[data-column="capannina"]\');
            const telo_antivento = document.querySelector(\'[data-column="telo_antivento"]\');
            const contr_note = document.querySelector(\'textarea[name="contr_note_edit"]\');
            const request = document.querySelector(\'[data-column="scf_request_id"]\');
            
            
            
            
            function toggleRowVisibility(element, show) {
                if (element) {
                    const rowDiv = element.closest(\'.row\');
                    if (rowDiv) {
                        rowDiv.style.display = show ? \'block\' : \'none\';
                    }
                }
            }
            
            const isCTRL = editors[\'montsmont\'].getValue() === \'CTRL\';
            
            toggleRowVisibility(audit_checkbox, isCTRL);
            toggleRowVisibility(audit_notes, isCTRL);
            toggleRowVisibility(responsible_in, !isCTRL);
            toggleRowVisibility(anchorings_in, !isCTRL);
            toggleRowVisibility(contr_note, !isCTRL);
            toggleRowVisibility(request, !isCTRL);
            toggleRowVisibility(capannina, !isCTRL);
            toggleRowVisibility(telo_antivento, !isCTRL);');
            
            $grid->SetInsertClientFormLoadedScript('const audit_checkbox = document.querySelector(\'input[name="is_audited_edit"]\');
            const auditNotesField = document.querySelector(\'textarea[name="audit_notes_edit"]\');
            
            if (audit_checkbox) {
                const checkboxRow = audit_checkbox.closest(\'.row\');
                if (checkboxRow) {
                    checkboxRow.style.display = \'none\';
                }
            }
            
            if (auditNotesField) {
                    const rowDiv = auditNotesField.closest(\'.row\');
                    if (rowDiv) {
                        rowDiv.style.display = \'none\';
                    }
            }
            
            function initRequests() {
                            var scf = editors.scaffolding_id.getData();
                            if (scf) {
                                editors.scf_request_id.setQueryFunction(function (term) {
                                    return {
                                        term: term,
                                        fields: {
                                            scaffolding_id: scf.fields.id
                                        }
                                    };
                                });
                            }
                        }
                        
                if (editors.scaffolding_id.getValue()) {
                    initRequests();
                    editors.scaffolding_id.getRootElement().on(\'select2-init\', initRequests);
                }
                
                editors.scf_request_id.setEnabled(editors.scf_request_id.getValue());');
            
            $grid->SetEditClientFormLoadedScript('const isCTRL = editors[\'montsmont\'].getValue() === \'CTRL\';
            const in_montsmont = document.querySelector(\'[data-column="montsmont"]\');
            toggleRowVisibility(in_montsmont, false);
            
            const audit_checkbox = document.querySelector(\'input[name="is_audited_edit"]\');
            
            const capannina = document.querySelector(\'[data-column="capannina"]\');
            const telo_antivento = document.querySelector(\'[data-column="telo_antivento"]\');
            
            const responsible_in = document.querySelector(\'[data-column="responsible"]\');
            const anchorings_in = document.querySelector(\'[data-column="anchorings"]\');
            const audit_notes = document.querySelector(\'textarea[name="audit_notes_edit"]\');
            const is_safe = document.querySelector(\'[data-column="is_safe"]\');
            const is_usable = document.querySelector(\'[data-column="is_usable"]\');
            const contr_note = document.querySelector(\'textarea[name="contr_note_edit"]\');
            const request = document.querySelector(\'[data-column="scf_request_id"]\');
            
            function toggleRowVisibility(element, show) {
                if (element) {
                    const rowDiv = element.closest(\'.row\');
                    if (rowDiv) {
                        rowDiv.style.display = show ? \'block\' : \'none\';
                    }
                }
            }
            
            toggleRowVisibility(audit_checkbox, isCTRL);
            toggleRowVisibility(audit_notes, isCTRL);
            toggleRowVisibility(responsible_in, !isCTRL);
            toggleRowVisibility(anchorings_in, !isCTRL);
            toggleRowVisibility(is_safe, !isCTRL);
            toggleRowVisibility(is_usable, !isCTRL);
            toggleRowVisibility(capannina, !isCTRL);
            toggleRowVisibility(telo_antivento, !isCTRL);
            toggleRowVisibility(contr_note, !isCTRL);
            toggleRowVisibility(request, !isCTRL);
            
            function initRequests() {
                            var scf = editors.scaffolding_id.getData();
                            if (scf) {
                                editors.scf_request_id.setQueryFunction(function (term) {
                                    return {
                                        term: term,
                                        fields: {
                                            scaffolding_id: scf.fields.id
                                        }
                                    };
                                });
                            }
                        }
                        
                if (editors.scaffolding_id.getValue()) {
                    initRequests();
                    editors.scaffolding_id.getRootElement().on(\'select2-init\', initRequests);
                }
                
                editors.scf_request_id.setEnabled(editors.scf_request_id.getValue());');
        }
    
        protected function doRegisterHandlers() {
            $detailPage = new scf_scaffolding_scf_scaffolding_state_scf_scaffolding_columnPage('scf_scaffolding_scf_scaffolding_state_scf_scaffolding_column', $this, array('scaffolding_state_id'), array('id'), $this->GetForeignKeyFields(), $this->CreateMasterDetailRecordGrid(), $this->dataset, GetCurrentUserPermissionsForPage('scf.scaffolding.scf.scaffolding_state.scf.scaffolding_column'), 'UTF-8');
            $detailPage->SetRecordPermission(GetCurrentUserRecordPermissionsForDataSource('scf.scaffolding.scf.scaffolding_state.scf.scaffolding_column'));
            $detailPage->SetHttpHandlerName('scf_scaffolding_scf_scaffolding_state_scf_scaffolding_column_handler');
            $handler = new PageHTTPHandler('scf_scaffolding_scf_scaffolding_state_scf_scaffolding_column_handler', $detailPage);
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
                    new StringField('temp_eq_section'),
                    new StringField('temp_eq_object_type'),
                    new StringField('temp_eq_fun_loc')
                )
            );
            $lookupDataset->setOrderByField('id', 'ASC');
            $handler = new DynamicSearchHandler($lookupDataset, 'insert_scf_scaffolding_scf_scaffolding_state_scaffolding_id_search', 'id', 'id', null, 20);
            GetApplication()->RegisterHTTPHandler($handler);
            
            $lookupDataset = new TableDataset(
                PgConnectionFactory::getInstance(),
                GetConnectionOptions(),
                '"x"."montsmont"');
            $lookupDataset->addFields(
                array(
                    new StringField('code', true, true),
                    new StringField('description', true)
                )
            );
            $lookupDataset->setOrderByField('description', 'ASC');
            $handler = new DynamicSearchHandler($lookupDataset, 'insert_scf_scaffolding_scf_scaffolding_state_montsmont_search', 'code', 'description', null, 20);
            GetApplication()->RegisterHTTPHandler($handler);
            
            $lookupDataset = new TableDataset(
                PgConnectionFactory::getInstance(),
                GetConnectionOptions(),
                '"tr"."scf_request"');
            $lookupDataset->addFields(
                array(
                    new IntegerField('id', true, true, true),
                    new IntegerField('scaffolding_id', true),
                    new StringField('response', true),
                    new DateTimeField('target_ts'),
                    new DateTimeField('request_ts'),
                    new StringField('request_desc'),
                    new BooleanField('deleted'),
                    new StringField('request_type', true),
                    new DateTimeField('response_ts'),
                    new IntegerField('contractor'),
                    new BooleanField('done'),
                    new IntegerField('new_state_id'),
                    new DateTimeField('realization_ts'),
                    new StringField('contractor_msg')
                )
            );
            $lookupDataset->setOrderByField('request_desc', 'ASC');
            $handler = new DynamicSearchHandler($lookupDataset, 'insert_scf_scaffolding_scf_scaffolding_state_scf_request_id_search', 'id', 'request_desc', '%request_type% - %request_desc% [Entro: %target_ts%]', 20);
            GetApplication()->RegisterHTTPHandler($handler);
            
            $lookupDataset = new TableDataset(
                PgConnectionFactory::getInstance(),
                GetConnectionOptions(),
                '"x"."montsmont"');
            $lookupDataset->addFields(
                array(
                    new StringField('code', true, true),
                    new StringField('description', true)
                )
            );
            $lookupDataset->setOrderByField('description', 'ASC');
            $handler = new DynamicSearchHandler($lookupDataset, 'filter_builder_scf_scaffolding_scf_scaffolding_state_montsmont_search', 'code', 'description', null, 20);
            GetApplication()->RegisterHTTPHandler($handler);
            
            $lookupDataset = new TableDataset(
                PgConnectionFactory::getInstance(),
                GetConnectionOptions(),
                '"x"."montsmont"');
            $lookupDataset->addFields(
                array(
                    new StringField('code', true, true),
                    new StringField('description', true)
                )
            );
            $lookupDataset->setOrderByField('description', 'ASC');
            $handler = new DynamicSearchHandler($lookupDataset, 'filter_builder_scf_scaffolding_scf_scaffolding_state_montsmont_search', 'code', 'description', null, 20);
            GetApplication()->RegisterHTTPHandler($handler);
            
            $lookupDataset = new TableDataset(
                PgConnectionFactory::getInstance(),
                GetConnectionOptions(),
                '"x"."montsmont"');
            $lookupDataset->addFields(
                array(
                    new StringField('code', true, true),
                    new StringField('description', true)
                )
            );
            $lookupDataset->setOrderByField('description', 'ASC');
            $handler = new DynamicSearchHandler($lookupDataset, 'filter_builder_scf_scaffolding_scf_scaffolding_state_montsmont_search', 'code', 'description', null, 20);
            GetApplication()->RegisterHTTPHandler($handler);
            
            $lookupDataset = new TableDataset(
                PgConnectionFactory::getInstance(),
                GetConnectionOptions(),
                '"tr"."scf_request"');
            $lookupDataset->addFields(
                array(
                    new IntegerField('id', true, true, true),
                    new IntegerField('scaffolding_id', true),
                    new StringField('response', true),
                    new DateTimeField('target_ts'),
                    new DateTimeField('request_ts'),
                    new StringField('request_desc'),
                    new BooleanField('deleted'),
                    new StringField('request_type', true),
                    new DateTimeField('response_ts'),
                    new IntegerField('contractor'),
                    new BooleanField('done'),
                    new IntegerField('new_state_id'),
                    new DateTimeField('realization_ts'),
                    new StringField('contractor_msg')
                )
            );
            $lookupDataset->setOrderByField('request_desc', 'ASC');
            $handler = new DynamicSearchHandler($lookupDataset, 'filter_builder_scf_scaffolding_scf_scaffolding_state_scf_request_id_search', 'id', 'request_desc', '%request_type% - %request_desc% [Entro: %target_ts%]', 20);
            GetApplication()->RegisterHTTPHandler($handler);
            
            $lookupDataset = new TableDataset(
                PgConnectionFactory::getInstance(),
                GetConnectionOptions(),
                '"tr"."scf_request"');
            $lookupDataset->addFields(
                array(
                    new IntegerField('id', true, true, true),
                    new IntegerField('scaffolding_id', true),
                    new StringField('response', true),
                    new DateTimeField('target_ts'),
                    new DateTimeField('request_ts'),
                    new StringField('request_desc'),
                    new BooleanField('deleted'),
                    new StringField('request_type', true),
                    new DateTimeField('response_ts'),
                    new IntegerField('contractor'),
                    new BooleanField('done'),
                    new IntegerField('new_state_id'),
                    new DateTimeField('realization_ts'),
                    new StringField('contractor_msg')
                )
            );
            $lookupDataset->setOrderByField('request_desc', 'ASC');
            $handler = new DynamicSearchHandler($lookupDataset, 'filter_builder_scf_scaffolding_scf_scaffolding_state_scf_request_id_search', 'id', 'request_desc', '%request_type% - %request_desc% [Entro: %target_ts%]', 20);
            GetApplication()->RegisterHTTPHandler($handler);
            
            $lookupDataset = new TableDataset(
                PgConnectionFactory::getInstance(),
                GetConnectionOptions(),
                '"tr"."scf_request"');
            $lookupDataset->addFields(
                array(
                    new IntegerField('id', true, true, true),
                    new IntegerField('scaffolding_id', true),
                    new StringField('response', true),
                    new DateTimeField('target_ts'),
                    new DateTimeField('request_ts'),
                    new StringField('request_desc'),
                    new BooleanField('deleted'),
                    new StringField('request_type', true),
                    new DateTimeField('response_ts'),
                    new IntegerField('contractor'),
                    new BooleanField('done'),
                    new IntegerField('new_state_id'),
                    new DateTimeField('realization_ts'),
                    new StringField('contractor_msg')
                )
            );
            $lookupDataset->setOrderByField('request_desc', 'ASC');
            $handler = new DynamicSearchHandler($lookupDataset, 'filter_builder_scf_scaffolding_scf_scaffolding_state_scf_request_id_search', 'id', 'request_desc', '%request_type% - %request_desc% [Entro: %target_ts%]', 20);
            GetApplication()->RegisterHTTPHandler($handler);
            
            $lookupDataset = new TableDataset(
                PgConnectionFactory::getInstance(),
                GetConnectionOptions(),
                '"x"."montsmont"');
            $lookupDataset->addFields(
                array(
                    new StringField('code', true, true),
                    new StringField('description', true)
                )
            );
            $lookupDataset->setOrderByField('description', 'ASC');
            $handler = new DynamicSearchHandler($lookupDataset, 'edit_scf_scaffolding_scf_scaffolding_state_montsmont_search', 'code', 'description', null, 20);
            GetApplication()->RegisterHTTPHandler($handler);
            
            $lookupDataset = new TableDataset(
                PgConnectionFactory::getInstance(),
                GetConnectionOptions(),
                '"tr"."scf_request"');
            $lookupDataset->addFields(
                array(
                    new IntegerField('id', true, true, true),
                    new IntegerField('scaffolding_id', true),
                    new StringField('response', true),
                    new DateTimeField('target_ts'),
                    new DateTimeField('request_ts'),
                    new StringField('request_desc'),
                    new BooleanField('deleted'),
                    new StringField('request_type', true),
                    new DateTimeField('response_ts'),
                    new IntegerField('contractor'),
                    new BooleanField('done'),
                    new IntegerField('new_state_id'),
                    new DateTimeField('realization_ts'),
                    new StringField('contractor_msg')
                )
            );
            $lookupDataset->setOrderByField('request_desc', 'ASC');
            $handler = new DynamicSearchHandler($lookupDataset, 'edit_scf_scaffolding_scf_scaffolding_state_scf_request_id_search', 'id', 'request_desc', '%request_type% - %request_desc% [Entro: %target_ts%]', 20);
            GetApplication()->RegisterHTTPHandler($handler);
            
            $lookupDataset = new TableDataset(
                PgConnectionFactory::getInstance(),
                GetConnectionOptions(),
                '"tr"."scf_request"');
            $lookupDataset->addFields(
                array(
                    new IntegerField('id', true, true, true),
                    new IntegerField('scaffolding_id', true),
                    new StringField('response', true),
                    new DateTimeField('target_ts'),
                    new DateTimeField('request_ts'),
                    new StringField('request_desc'),
                    new BooleanField('deleted'),
                    new StringField('request_type', true),
                    new DateTimeField('response_ts'),
                    new IntegerField('contractor'),
                    new BooleanField('done'),
                    new IntegerField('new_state_id'),
                    new DateTimeField('realization_ts'),
                    new StringField('contractor_msg')
                )
            );
            $lookupDataset->setOrderByField('request_desc', 'ASC');
            $handler = new DynamicSearchHandler($lookupDataset, 'multi_edit_scf_scaffolding_scf_scaffolding_state_scf_request_id_search', 'id', 'request_desc', '%request_type% - %request_desc% [Entro: %target_ts%]', 20);
            GetApplication()->RegisterHTTPHandler($handler);
        }
       
        protected function doCustomRenderColumn($fieldName, $fieldData, $rowData, &$customText, &$handled)
        { 
            // Check if this is a boolean 'draw' column you want to replace with a custom link/icon
            if ($fieldName == 'draw') {
                   $actionId = $rowData['id'];
                    // check full view of scaffolding
                    if (
                        $_GET['hname'] === "scf_scaffolding_scf_scaffolding_state_scf_scaffolding_column_handler"
                    ) {
                        $customText = '---';
                    }else{
                          $customText = '<a href="#" onclick="runDrawAction(' . $actionId . ')" 
                                    title="Open Drawing Page" 
                                    class="custom-action-link">✎</a>';
                          
                    }
                             
                    $handled = true;
            }
            
            
                
                
            if (($fieldName == 'is_audited') || ($fieldName == 'dte_audit') || ($fieldName == 'audit_notes')) {
                if ($rowData['montsmont'] != 'CTRL') {
                    $customText = '--';
                }
                $handled = true;
            }
            if (($fieldName == 'is_usable') || ($fieldName == 'dte_usable') || ($fieldName == 'is_safe') || ($fieldName == 'dte_safe') ) {
                if ($rowData['montsmont'] == 'CTRL') {
                    $customText = '--';
                }
                $handled = true;
            }
            
            if ($fieldName == 'is_safe') {
                if ($fieldData == 'NON SICURO') {
                    $customText = '<div style="color:black; background-color: red">Non sicuro</div>';
                    
                } elseif ($fieldData == '--') {
                    $customText = '--';
                } elseif ($fieldData == 'SICURO') {
                    $customText = '<div style="color:black; background-color: green">Sicuro</di>';
                }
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
	   $customHtmlHeaderText = <<<'EOD'
            <script src="https://cdnjs.cloudflare.com/ajax/libs/three.js/r128/three.min.js"></script>
            <script src="https://cdn.jsdelivr.net/npm/three@0.128.0/examples/js/controls/OrbitControls.js"></script>
            <script src="https://cdnjs.cloudflare.com/ajax/libs/pako/2.1.0/pako.min.js"></script>
            
            <script>
            function runDrawAction(id) {
                const existingMessage = document.getElementById("loading-message");
                if (existingMessage) {
                    existingMessage.remove();
                }
                
                const loadingDiv = document.createElement("div");
                loadingDiv.id = "loading-message";
                loadingDiv.style.cssText = `
                    position: fixed;
                    top: 50%;
                    left: 50%;
                    transform: translate(-50%, -50%);
                    background: rgba(0, 0, 0, 0.9);
                    color: white;
                    padding: 30px 40px;
                    border-radius: 10px;
                    z-index: 9999;
                    text-align: center;
                    font-size: 18px;
                    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.3);
                `;
                loadingDiv.innerHTML = `
                    <div style="margin-bottom: 15px;">
                        <div style="border: 4px solid #f3f3f3; border-top: 4px solid #3498db; 
                                    border-radius: 50%; width: 40px; height: 40px; 
                                    animation: spin 1s linear infinite; margin: 0 auto;">
                        </div>
                    </div>
                    <div>Generazione del disegno in corso...</div>
                    <div style="font-size: 14px; margin-top: 10px; color: #ccc;">
                        Tra poco verrai reindirizzato alla pagina del disegno
                    </div>
                `;
                
                if (!document.getElementById("spinner-style")) {
                    const style = document.createElement("style");
                    style.id = "spinner-style";
                    style.textContent = `
                        @keyframes spin {
                            0% { transform: rotate(0deg); }
                            100% { transform: rotate(360deg); }
                        }
                    `;
                    document.head.appendChild(style);
                }
                
                document.body.appendChild(loadingDiv);
                
                fetch("run_draw_json.php?id=" + id)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        loadingDiv.innerHTML = `
                            <div style="font-size: 24px; margin-bottom: 10px;">✓</div>
                            <div>Disegno generato con successo!</div>
                            <div style="font-size: 14px; margin-top: 10px; color: #4CAF50;">
                                Reindirizzamento in corso...
                            </div>
                        `;
            
                        setTimeout(() => {
                            loadingDiv.remove();
            
                            const form = document.createElement('form');
                            form.method = 'POST';
                            form.action = `draw/?id=${encodeURIComponent(id)}&draw_json=${encodeURIComponent(data.encodedJson)}`;
            
                            const inputAutotag = document.createElement('input');
                            inputAutotag.type = 'hidden';
                            inputAutotag.name = 'autotag';
                            inputAutotag.value = data.autotag;
                            form.appendChild(inputAutotag);
            
                            document.body.appendChild(form);
                            form.submit();
                        }, 1000);
                    } else {
                        loadingDiv.style.background = "rgba(211, 47, 47, 0.9)";
                        loadingDiv.innerHTML = `
                            <div style="font-size: 24px; margin-bottom: 10px;">✗</div>
                            <div>Errore: ${data.message}</div>
                        `;
                        setTimeout(() => loadingDiv.remove(), 3000);
                    }
                })
                .catch(err => {
                    loadingDiv.style.background = "rgba(211, 47, 47, 0.9)";
                    loadingDiv.innerHTML = `
                        <div style="font-size: 24px; margin-bottom: 10px;">✗</div>
                        <div>Richiesta fallita: ${err}</div>
                    `;
                    setTimeout(() => loadingDiv.remove(), 3000);
                });
            }
            
            window.addEventListener("pageshow", function(event) {
                const loadingMessage = document.getElementById("loading-message");
                if (loadingMessage) {
                    loadingMessage.remove();
                }
            });
            
            // ============================================
            // FUNZIONI COMUNI PER GESTIONE CAMPI DINAMICI
            // ============================================
            
            function addCustomStyles() {
              if (!$('#customPlaceholderStyle').length) {
                $('head').append(`
                  <style id="customPlaceholderStyle">
                    ::placeholder {
                      color: #aaa;
                      opacity: 0.5;
                      font-size: 11px;
                      font-style: italic;
                    }
                    :-ms-input-placeholder {
                      color: #aaa;
                      opacity: 0.5;
                      font-size: 11px;
                      font-style: italic;
                    }
                    ::-ms-input-placeholder {
                      color: #aaa;
                      opacity: 0.5;
                      font-size: 11px;
                      font-style: italic;
                    }
                    .input-stepper-container {
                      position: relative;
                      display: flex;
                      width: 100%;
                    }
                    .input-stepper-container input {
                      flex-grow: 1;
                      padding-right: 60px;
                    }
                    .stepper-buttons {
                      position: absolute;
                      right: 0;
                      top: 0;
                      height: 100%;
                      display: flex;
                      flex-direction: column;
                      border-left: 1px solid #ccc;
                    }
                    .stepper-button {
                      flex: 1;
                      width: 30px;
                      border: none;
                      background: #f8f8f8;
                      cursor: pointer;
                      font-weight: bold;
                      padding: 0;
                      margin: 0;
                      display: flex;
                      align-items: center;
                      justify-content: center;
                    }
                    .stepper-button:first-child {
                      border-bottom: 1px solid #ccc;
                    }
                    .stepper-button:hover {
                      background: #e9e9e9;
                    }
                  </style>
                `);
              }
            }
            
            // Helper function per ottenere il form context dinamicamente CON RETRY
            function getFormContextFromEditors(editors, retryCount) {
              retryCount = retryCount || 0;
              
              // Prova diversi approcci per trovare il form
              
              // Approccio 1: Cerca tramite l'elemento DOM dell'editor
              for (var key in editors) {
                if (editors.hasOwnProperty(key) && editors[key]) {
                  var editor = editors[key];
                  
                  // Prova diverse proprietà dove potrebbe essere l'elemento DOM
                  var element = editor.element || editor.$element || editor.input || editor.container;
                  
                  if (element) {
                    var $element = $(element);
                    if ($element.length > 0) {
                      var $form = $element.closest('form');
                      if ($form.length > 0) {
                        console.log("Found form via editor element");
                        return $form;
                      }
                    }
                  }
                }
              }
              
              // Approccio 2: Cerca il form tramite il campo cells appena modificato
              var $recentCellsInput = $('input[data-field-name="cells"]').filter(function() {
                return $(this).is(':focus') || $(this).closest('form').is(':visible');
              }).first();
              
              if ($recentCellsInput.length > 0) {
                console.log("Found form via recent cells input");
                return $recentCellsInput.closest('form');
              }
              
              // Approccio 3: Usa l'ultimo form visibile con il campo cells
              var $forms = $('form:visible').has('input[data-field-name="cells"]');
              if ($forms.length > 0) {
                console.log("Found form via visible forms");
                return $forms.last(); // Prendi l'ultimo (probabilmente quello appena aggiunto/modificato)
              }
              
              // Se non trova e non ha ancora fatto retry, aspetta e riprova
              if (retryCount < 3) {
                console.log("Form not found, retrying in 100ms... (attempt " + (retryCount + 1) + ")");
                return 'RETRY'; // Segnale speciale per indicare che serve un retry
              }
              
              console.error("Unable to find form context after " + retryCount + " retries");
              return undefined;
            }
            
            function getFormContextFromSender(sender) {
              var fieldName = sender.getFieldName();
              
              console.log("Looking for form with field:", fieldName);
              
              // APPROCCIO 1: Cerca l'input con focus
              var $focusedInput = $('input[data-field-name="' + fieldName + '"]:focus');
              
              if ($focusedInput.length > 0) {
                console.log("Found form via focused input");
                return $focusedInput.closest('form');
              }
              
              // APPROCCIO 2: Cerca l'input che è stato modificato più recentemente
              // (verrà marcato dall'event handler che aggiungeremo)
              var $markedInput = $('input[data-field-name="' + fieldName + '"][data-just-changed="true"]');
              
              if ($markedInput.length > 0) {
                console.log("Found form via marked input");
                $markedInput.removeAttr('data-just-changed'); // Pulisci il marker
                return $markedInput.closest('form');
              }
              
              console.error("Unable to find form context from sender");
              return undefined;
            }
            
            function getFormContextFromValidation() {
              try {
                var functionName;
                
                try {
                  functionName = arguments.callee.caller.name;
                } catch(e) {
                  var stack = new Error().stack;
                  var stackLines = stack.split('\n');
                  
                  for (var i = 0; i < stackLines.length; i++) {
                    var match = stackLines[i].match(/(Form[a-zA-Z0-9]+)Validation/);
                    if (match) {
                      functionName = match[1];
                      break;
                    }
                  }
                }
                
                if (functionName) {
                  console.log("Found function name for validation:", functionName);
                  
                  // RIMUOVI "Validation" se presente
                  var formId = functionName.replace(/Validation$/, '');
                  console.log("Looking for form ID:", formId);
                  
                  // Cerca il form per ID
                  var $form = $('#' + formId);
                  if ($form.length > 0 && $form.is('form')) {
                    console.log("Found form by ID:", formId);
                    return $form;
                  }
                  
                  // Cerca un form che contiene input con quell'ID come prefisso
                  $form = $('form').filter(function() {
                    return $(this).find('input[id^="' + formId + '"]').length > 0;
                  }).first();
                  
                  if ($form.length > 0) {
                    console.log("Found form by input prefix");
                    return $form;
                  }
                }
              } catch(e) {
                console.error("Error in getFormContextFromValidation:", e);
              }
              
              // FALLBACK MIGLIORATO: NON usare .first() ma cerca il form attualmente in submit
              console.warn("Using fallback - trying to find form in submit state");
              
              // Cerca un form con pulsante submit disabilitato (segno che è in submit)
              var $form = $('form:visible').has('input[name="cell_heights_edit"]').filter(function() {
                return $(this).find('button[type="submit"]:disabled, input[type="submit"]:disabled').length > 0;
              }).first();
              
              if ($form.length > 0) {
                console.log("Found form via submit button state");
                return $form;
              }
              
              // Ultimo fallback: prendi il form visibile più recente (ultimo nel DOM)
              $form = $('form:visible').has('input[name="cell_heights_edit"]').last();
              if ($form.length > 0) {
                console.log("Found form via last visible form");
                return $form;
              }
              
              return undefined;
            }
            
            function updateCellHeightsField(formContext) {
              var cellHeights = [];
              $('.cell-height-input', formContext).each(function() {
                var val = $(this).val();
                if (val && /^[0-9]+$/.test(val)) {
                  cellHeights.push(val);
                }
              });
              
              var cellHeightsString = cellHeights.join(',');
              $('input[name="cell_heights_edit"]', formContext).val(cellHeightsString);
              console.log("Updated cell_heights field with:", cellHeightsString);
            }
            
            function generateDynamicCellRows(cellCount, existingValues, formContext) {
              $('.dynamic-cell-row', formContext).remove();
              
              var cellsRow = $('input[data-field-name="cells"]', formContext).closest('.row');
              
              if (cellCount > 0 && cellsRow.length > 0) {
                var values = [];
                if (existingValues && typeof existingValues === 'string' && existingValues.trim() !== '') {
                  values = existingValues.split(',').map(function(v) { return v.trim(); });
                }
                
                for (var i = 0; i < cellCount; i++) {
                  var newRow = $('<div class="row dynamic-cell-row"></div>');
                  
                  var labelCol = $('<div class="form-group form-group-label col-sm-3"></div>');
                  var label = $('<label class="control-label">Altezza Cella ' + (i+1) + '</label>');
                  labelCol.append(label);
                  
                  var inputCol = $('<div class="form-group col-sm-9"></div>');
                  var inputWrapper = $('<div class="col-input" style="width:100%;max-width:100%"></div>');
                  
                  var stepperContainer = $('<div class="input-stepper-container"></div>');
                  
                  var initialValue = values[i] || '0';
                  
                  var input = $('<input type="text" class="form-control cell-height-input" data-field-name="cell_value_' + (i+1) + 
                               '" name="cell_value_' + (i+1) + '" placeholder="Solo valori numerici multipli di 1" value="' + initialValue + '">');
                  
                  var stepperButtons = $('<div class="stepper-buttons"></div>');
                  var increaseButton = $('<button type="button" class="stepper-button increase-btn">+</button>');
                  var decreaseButton = $('<button type="button" class="stepper-button decrease-btn">−</button>');
                  
                  (function(currentFormContext) {
                    increaseButton.on('click', function() {
                      var input = $(this).closest('.input-stepper-container').find('input');
                      var currentValue = parseInt(input.val()) || 0;
                      input.val(currentValue + 1);
                      input.trigger('input');
                    });
                    
                    decreaseButton.on('click', function() {
                      var input = $(this).closest('.input-stepper-container').find('input');
                      var currentValue = parseInt(input.val()) || 0;
                      var newValue = Math.max(0, currentValue - 1);
                      input.val(newValue);
                      input.trigger('input');
                    });
                    
                    input.on('input', function() {
                      var inputValue = $(this).val().trim();
                      
                      // Gestisci il caso vuoto separatamente
                      if (inputValue === '') {
                        $(this).css('border-color', '');
                        $(this).closest('.input-stepper-container').next('.numeric-error-msg').hide();
                        // Imposta 0 come default per campo vuoto
                        updateCellHeightsField(currentFormContext);
                        return;
                      }
                      
                      // Valida: solo numeri interi positivi (1 o più cifre)
                      var isValidNumber = /^[0-9]+$/.test(inputValue);
                      
                      if (!isValidNumber) {
                        $(this).css('border-color', 'red');
                        $(this).closest('.input-stepper-container').next('.numeric-error-msg').show();
                      } else {
                        $(this).css('border-color', '');
                        $(this).closest('.input-stepper-container').next('.numeric-error-msg').hide();
                      }
                      
                      updateCellHeightsField(currentFormContext);
                    });
                  })(formContext);
                  
                  stepperButtons.append(increaseButton);
                  stepperButtons.append(decreaseButton);
                  
                  var errorMsg = $('<div class="numeric-error-msg" style="color: red; display: none; font-size: 11px;">Per favore inserisci solo numeri interi positivi</div>');
                  
                  stepperContainer.append(input);
                  stepperContainer.append(stepperButtons);
                  
                  inputWrapper.append(stepperContainer);
                  inputWrapper.append(errorMsg);
                  inputCol.append(inputWrapper);
                  
                  newRow.append(labelCol);
                  newRow.append(inputCol);
                  
                  cellsRow.after(newRow);
                  cellsRow = newRow;
                }
                
                updateCellHeightsField(formContext);
              }
            }
            
            // Gestione evento copia form - MIGLIORATA per copiare i valori
            document.addEventListener('click', function (event) {
              // Controlla se è stato cliccato un pulsante con classe .js-form-copy
              if (!event.target.closest('.js-form-copy')) return;
            
              const clickedButton = event.target.closest('.js-form-copy');
              const sourceForm = clickedButton.closest('form');
            
              let sourceCellCount = 0;
              let sourceCellHeights = '';
            
              if (sourceForm) {
                const sourceCellsInput = sourceForm.querySelector('input[data-field-name="cells"]');
                const sourceCellHeightsInput = sourceForm.querySelector('input[name="cell_heights_edit"]');
            
                if (sourceCellsInput) {
                  sourceCellCount = parseInt(sourceCellsInput.value) || 0;
                }
            
                if (sourceCellHeightsInput) {
                  sourceCellHeights = sourceCellHeightsInput.value || '';
                }
            
                // Se cell_heights è vuoto, raccogli dai campi dinamici
                if (!sourceCellHeights && sourceCellCount > 0) {
                  const heights = [];
                  sourceForm.querySelectorAll('.cell-height-input').forEach(input => {
                    heights.push(input.value || '0');
                  });
                  sourceCellHeights = heights.join(',');
                }
            
                console.log("Copying form with cells:", sourceCellCount, "heights:", sourceCellHeights);
              }
            
              // Attendi un po' prima di reinizializzare i form duplicati
              setTimeout(() => {
                const allForms = document.querySelectorAll('.form-horizontal');
            
                allForms.forEach(form => {
                  const cellsInput = form.querySelector('input[data-field-name="cells"]');
                  if (cellsInput) {
                    const cellCount = parseInt(cellsInput.value) || 0;
                    const dynamicRows = form.querySelectorAll('.dynamic-cell-row');
            
                    if (cellCount > 0 && dynamicRows.length === 0) {
                      console.log("Reinitializing copied form with values:", sourceCellHeights);
                      // Usa i valori del form sorgente
                      generateDynamicCellRows(cellCount, sourceCellHeights, form);
                    }
                  }
                });
              }, 500);
            });
            </script>
            
            
             <style>
                    .special-insert-section-wrapper h6 {
                        text-align: left;
                        color: black;
                   }
                    
                    .special-insert-inline-row {
                        display: flex;
                        justify-content: flex-end;
                        gap: 13px;
                        margin-left: 150px;
                        align-items: baseline;
                        margin-bottom: 5px;
                    }
                    
                    .special-insert-inline-row label {
                        min-width: 60px;
                    }
                    
                    .hidden {
                display: none !important;
            }
            
            #spec_numero_col_custom.hidden,
            #spec_numero_row_custom.hidden {
                visibility: hidden;
                width: 0;
                padding: 0;
                margin: 0;
            }
                </style>
                
                
                <script>
                function injectSpecialInsertCustomFields(formContext) {
                console.log("=== INJECT SPECIAL INSERT FIELDS ===");
                
                var $form = formContext ? $(formContext) : $(document);
                
                // Genera un ID univoco per questo form
                var formId = $form.attr('id') || 'form_' + Date.now() + '_' + Math.random().toString(36).substr(2, 9);
                
                // Controlla se già iniettato IN QUESTO FORM
                if ($form.find('.special-insert-section-wrapper').length > 0) {
                    console.log("⚠️ Già iniettato in questo form");
                    return true;
                }
                
                var checkboxInput = $form.find('input[name*="check_special_insert_edit"], input[id*="check_special_insert_edit"]')[0];
                
                console.log("������ Checkbox trovato:", checkboxInput ? "SI" : "NO");
                
                if (checkboxInput) {
                    console.log("  - Name:", checkboxInput.name);
                    console.log("  - ID:", checkboxInput.id);
                    console.log("  - Form ID:", formId);
                    
                    var checkboxRow = checkboxInput.closest(".row");
                    console.log("������ Riga checkbox trovata:", checkboxRow ? "SI" : "NO");
                    
                    if (checkboxRow) {
                        var wrapper = document.createElement("div");
                        wrapper.className = "special-insert-section-wrapper";
                        wrapper.setAttribute('data-form-id', formId);
                        wrapper.innerHTML = `
                            <h6><i class="fa fa-cog"></i> Inserimento Speciale 3D</h6>
                            <div class="special-insert-checkbox-container"></div>
                            <div class="special-insert-custom-fields hidden">
                                <!-- COLONNA -->
                                <div class="special-insert-inline-row">
                                    <label>Inserisci</label>
                                    <select class="form-control spec-posizione-col" data-form-id="${formId}">
                                        <option value="">--</option>
                                        <option value="prima">prima</option>
                                        <option value="dopo">dopo</option>
                                        <option value="manuale">manuale</option>
                                    </select>
                                    <label>di colonna</label>
                                    <input type="number" class="form-control spec-numero-col" data-form-id="${formId}" min="1" placeholder="N°">
                                </div>
                                
                                <!-- RIGA -->
                                <div class="special-insert-inline-row" style="margin-bottom: 10px;">
                                    <label>Inserisci</label>
                                    <select class="form-control spec-posizione-row" data-form-id="${formId}">
                                        <option value="">--</option>
                                        <option value="prima">prima</option>
                                        <option value="dopo">dopo</option>
                                        <option value="manuale">manuale</option>
                                    </select>
                                    <label>di riga</label>
                                    <input type="number" class="form-control spec-numero-row" data-form-id="${formId}" min="1" placeholder="N°">
                                </div>
                            </div>
                        `;
                        
                        checkboxRow.parentNode.insertBefore(wrapper, checkboxRow);
                        wrapper.querySelector('.special-insert-checkbox-container').appendChild(checkboxRow);
                        
                        setupCustomFieldsListeners($form);
                        
                        console.log("✅ Campi custom iniettati per form:", formId);
                        return true;
                    }
                }
                
                console.log("⏳ Checkbox non trovato, riprovo...");
                return false;
            }
                
            function setupCustomFieldsListeners($form) {
                var posColField = $form.find('.spec-posizione-col')[0];
                var numColField = $form.find('.spec-numero-col')[0];
                var posRowField = $form.find('.spec-posizione-row')[0];
                var numRowField = $form.find('.spec-numero-row')[0];
                
                if (posColField && numColField && posRowField && numRowField) {
                    // Quando cambia la posizione colonna
                    $(posColField).on("change", function() {
                        handlePosizioneChange('colonna', posColField.value, $form);
                        composeSpecialInsertJSON($form);
                    });
                    
                    $(numColField).on("input", function() {
                        composeSpecialInsertJSON($form);
                    });
                    
                    // Quando cambia la posizione riga
                    $(posRowField).on("change", function() {
                        handlePosizioneChange('riga', posRowField.value, $form);
                        composeSpecialInsertJSON($form);
                    });
                    
                    $(numRowField).on("input", function() {
                        composeSpecialInsertJSON($form);
                    });
                    
                    console.log("✅ Event listeners aggiunti per form:", $form.attr('id'));
                }
            }
                
            function handlePosizioneChange(tipo, posizione, $form) {
                if (tipo === 'colonna') {
                    var numColField = $form.find('.spec-numero-col')[0];
                    var $columnInput = $form.find('input[data-field-name="column_no"]');
                    var $columnError = $columnInput.closest('.col-input').next('.error-message, .text-danger');
                    
                    if (posizione === 'manuale') {
                        // Disabilita campo numero custom, riabilita column_no principale
                        numColField.disabled = true;
                        numColField.value = '';
                        $(numColField).hide();
                        
                        // Riabilita campo principale
                        $columnInput.prop('disabled', false);
                        if ($columnError.length > 0) {
                            $columnError.hide();
                        }
                        
                        console.log("������ Modalità MANUALE colonna per form:", $form.attr('id'));
                    } else if (posizione === 'prima' || posizione === 'dopo') {
                        // Abilita campo numero custom, disabilita column_no principale
                        numColField.disabled = false;
                        $(numColField).show();
                        
                        // Disabilita campo principale
                        $columnInput.prop('disabled', true);
                        $columnInput.val('');
                        if ($columnError.length > 0) {
                            $columnError.show();
                        }
                    } else {
                        // Vuoto: riabilita column_no, disabilita custom
                        numColField.disabled = true;
                        numColField.value = '';
                        $(numColField).show();
                        
                        $columnInput.prop('disabled', false);
                        if ($columnError.length > 0) {
                            $columnError.hide();
                        }
                    }
                } else if (tipo === 'riga') {
                    var numRowField = $form.find('.spec-numero-row')[0];
                    var $rowInput = $form.find('input[data-field-name="row_no"]');
                    var $rowError = $rowInput.closest('.col-input').next('.error-message, .text-danger');
                    
                    if (posizione === 'manuale') {
                        // Disabilita campo numero custom, riabilita row_no principale
                        numRowField.disabled = true;
                        numRowField.value = '';
                        $(numRowField).hide();
                        
                        // Riabilita campo principale
                        $rowInput.prop('disabled', false);
                        if ($rowError.length > 0) {
                            $rowError.hide();
                        }
                        
                        console.log("������ Modalità MANUALE riga per form:", $form.attr('id'));
                    } else if (posizione === 'prima' || posizione === 'dopo') {
                        // Abilita campo numero custom, disabilita row_no principale
                        numRowField.disabled = false;
                        $(numRowField).show();
                        
                        // Disabilita campo principale
                        $rowInput.prop('disabled', true);
                        $rowInput.val('');
                        if ($rowError.length > 0) {
                            $rowError.show();
                        }
                    } else {
                        // Vuoto: riabilita row_no, disabilita custom
                        numRowField.disabled = true;
                        numRowField.value = '';
                        $(numRowField).show();
                        
                        $rowInput.prop('disabled', false);
                        if ($rowError.length > 0) {
                            $rowError.hide();
                        }
                    }
                }
            }
            
            function composeSpecialInsertJSON($form) {
                var posCol = $form.find('.spec-posizione-col').val();
                var numCol = $form.find('.spec-numero-col').val();
                var posRow = $form.find('.spec-posizione-row').val();
                var numRow = $form.find('.spec-numero-row').val();
                
                var hiddenField = $form.find('input[name*="special_insert_data_edit"]')[0];
                
                // Se tutti vuoti, reset
                if (!posCol && !numCol && !posRow && !numRow) {
                    if (hiddenField) hiddenField.value = '';
                    return;
                }
                
                // Validazione: tutti devono essere compilati (tranne numero se è manuale)
                var colValid = posCol && (posCol === 'manuale' || numCol);
                var rowValid = posRow && (posRow === 'manuale' || numRow);
                
                if (!colValid || !rowValid) {
                    console.warn("⚠️ Campi incompleti");
                    if (hiddenField) hiddenField.value = '';
                    return;
                }
                
                // Componi JSON
                var colData = {
                    posizione: posCol,
                    tipo: "colonna"
                };
                
                var rowData = {
                    posizione: posRow,
                    tipo: "riga"
                };
                
                // Aggiungi numero solo se NON è manuale
                if (posCol !== 'manuale') {
                    colData.numero = parseInt(numCol);
                }
                
                if (posRow !== 'manuale') {
                    rowData.numero = parseInt(numRow);
                }
                
                var jsonArray = [colData, rowData];
                
                if (hiddenField) {
                    hiddenField.value = JSON.stringify(jsonArray);
                    console.log("✅ JSON array salvato per form:", $form.attr('id'), JSON.stringify(jsonArray));
                }
            }
                
            function toggleSpecialInsertCustomFields(show, $form) {
                var container = $form.find('.special-insert-custom-fields')[0];
                
                if (container) {
                    if (show) {
                        $(container).removeClass("hidden");
                        console.log("������️ Campi custom MOSTRATI per form:", $form.attr('id'));
                    } else {
                        $(container).addClass("hidden");
                        console.log("������️ Campi custom NASCOSTI per form:", $form.attr('id'));
                        
                        // Reset valori
                        $form.find('.spec-posizione-col').val("");
                        $form.find('.spec-numero-col').val("");
                        $form.find('.spec-posizione-row').val("");
                        $form.find('.spec-numero-row').val("");
                    }
                } else {
                    console.log("⚠️ Container non trovato per toggle");
                    }
                }
                </script>
            EOD;
	}
    
        protected function doGetCustomTemplate($type, $part, $mode, &$result, &$params)
        {
            if ($part == PagePart::RecordCard && $mode == PageMode::View) {
                $st_pk = GetApplication()->GetGETValue('pk0');
                
                // NON eseguire più la query qui - passa solo l'ID
                $params['st_pk'] = $st_pk;
                
                $result = '3dscaffolding.tpl';
            }
            
            if ($part == PagePart::GridRow && $mode == PageMode::ViewAll) {
               $result = 'single_row_state.tpl';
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
            if ($mode=='edit') {                     
              $layout->setMode(FormLayoutMode::VERTICAL);          
              $layout->enableTabs(FormTabsStyle::TABS);       
              $generalInfoTab = $layout->addTab('Informazioni generali');
            
                  $commonInfoGroup = $generalInfoTab->addGroup('Caratteristiche generali');
                  $commonInfoGroup->addRow()->addCol($columns['montsmont']);
                  $commonInfoGroup->addRow()->addCol($columns['dte_status']);
                  $commonInfoGroup->addRow()->addCol($columns['anchorings']);
                  $commonInfoGroup->addRow()->addCol($columns['capannina']);
                  $commonInfoGroup->addRow()->addCol($columns['telo_antivento']); 
                  $commonInfoGroup->addRow()->addCol($columns['scf_request_id']);
                   
            
            $safetyTab = $layout->addTab('Sicurezza');
                    
                    $safetyGrp = $safetyTab->addGroup('Agibilità - Sicurezza - Audit');
            //      $safetyGrp->addRow()->addCol($columns['responsible']);
                    $safetyGrp->addRow()->addCol($columns['is_usable']);
                    $safetyGrp->addRow()->addCol($columns['is_safe']);
                    $safetyGrp->addRow()->addCol($columns['is_audited']);
                    $safetyGrp->addRow()->addCol($columns['audit_notes']);
            }
        }
    
        protected function doGetCustomColumnGroup(FixedKeysArray $columns, ViewColumnGroup $columnGroup)
        {
            $columnGroup->add(new ViewColumnGroup('',
            
                array(
                    $columns['is_usable'],
                    $columns['dte_usable']
                )
            
            ));
            
            $columnGroup->add(new ViewColumnGroup('',
            
                array(
            
                    $columns['is_safe'],
            
                    $columns['dte_safe']
            
                )
            
            ));
            $columnGroup->add(new ViewColumnGroup('',
            
                array(
            
                    $columns['is_audited'],
            
                    $columns['dte_audit'],
                    $columns['audit_notes']
            
                )
            
            ));
        }
    
        protected function doPageLoaded()
        {
            echo '   <script language="javascript" src="libs/jscad/dist/jscad-modeling.min.js" id="MODELING"></script>
              <script language="javascript" src="libs/jscad/dist/jscad-regl-renderer.min.js" id="RENDERING"></script>
            ';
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
    
    
    
    class scf_scaffolding_scf_scf_documentsPage extends DetailPage
    {
        protected function DoBeforeCreate()
        {
            $this->SetTitle('Allegati');
            $this->SetMenuLabel('Allegati');
    
            $this->dataset = new TableDataset(
                PgConnectionFactory::getInstance(),
                GetConnectionOptions(),
                '"scf"."scf_documents"');
            $this->dataset->addFields(
                array(
                    new IntegerField('id', true, true, true),
                    new StringField('filename'),
                    new IntegerField('s_id'),
                    new StringField('description'),
                    new BooleanField('project')
                )
            );
            $this->dataset->AddLookupField('s_id', 'scf.scaffolding', new IntegerField('id'), new StringField('suffix', false, false, false, false, 'LA1', 'LT1'), 'LT1');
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
                new FilterColumn($this->dataset, 'id', 'id', 'Id'),
                new FilterColumn($this->dataset, 's_id', 'LA1', 'S Id'),
                new FilterColumn($this->dataset, 'description', 'description', 'Descrizione Doc.'),
                new FilterColumn($this->dataset, 'project', 'project', 'Progetto'),
                new FilterColumn($this->dataset, 'filename', 'filename', 'File')
            );
        }
    
        protected function setupQuickFilter(QuickFilter $quickFilter, FixedKeysArray $columns)
        {
            $quickFilter
                ->addColumn($columns['description'])
                ->addColumn($columns['project'])
                ->addColumn($columns['filename']);
        }
    
        protected function setupColumnFilter(ColumnFilter $columnFilter)
        {
            $columnFilter
                ->setOptionsFor('project');
        }
    
        protected function setupFilterBuilder(FilterBuilder $filterBuilder, FixedKeysArray $columns)
        {
            $main_editor = new TextEdit('description_edit');
            
            $filterBuilder->addColumn(
                $columns['description'],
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
            
            $main_editor = new ComboBox('project');
            $main_editor->SetAllowNullValue(false);
            $main_editor->addChoice(true, $this->GetLocalizerCaptions()->GetMessageString('True'));
            $main_editor->addChoice(false, $this->GetLocalizerCaptions()->GetMessageString('False'));
            
            $filterBuilder->addColumn(
                $columns['project'],
                array(
                    FilterConditionOperator::EQUALS => $main_editor,
                    FilterConditionOperator::DOES_NOT_EQUAL => $main_editor,
                    FilterConditionOperator::IS_BLANK => null,
                    FilterConditionOperator::IS_NOT_BLANK => null
                )
            );
            
            $main_editor = new TextEdit('filename');
            
            $filterBuilder->addColumn(
                $columns['filename'],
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
            // View column for description field
            //
            $column = new TextViewColumn('description', 'description', 'Descrizione Doc.', $this->dataset);
            $column->SetOrderable(true);
            $column->setMinimalVisibility(ColumnVisibility::PHONE);
            $grid->AddViewColumn($column);
            //
            // View column for project field
            //
            $column = new CheckboxViewColumn('project', 'project', 'Progetto', $this->dataset);
            $column->SetOrderable(true);
            $column->setDisplayValues('<span class="pg-row-checkbox checked"></span>', '<span class="pg-row-checkbox"></span>');
            $column->setMinimalVisibility(ColumnVisibility::PHONE);
            $grid->AddViewColumn($column);
            //
            // View column for filename field
            //
            $column = new DownloadExternalDataColumn('filename', 'filename', 'File', $this->dataset, '');
            $column->SetOrderable(true);
            $column->setMinimalVisibility(ColumnVisibility::PHONE);
            $grid->AddViewColumn($column);
        }
    
        protected function AddSingleRecordViewColumns(Grid $grid)
        {
            //
            // View column for description field
            //
            $column = new TextViewColumn('description', 'description', 'Descrizione Doc.', $this->dataset);
            $column->SetOrderable(true);
            $grid->AddSingleRecordViewColumn($column);
            
            //
            // View column for project field
            //
            $column = new CheckboxViewColumn('project', 'project', 'Progetto', $this->dataset);
            $column->SetOrderable(true);
            $column->setDisplayValues('<span class="pg-row-checkbox checked"></span>', '<span class="pg-row-checkbox"></span>');
            $grid->AddSingleRecordViewColumn($column);
            
            //
            // View column for filename field
            //
            $column = new DownloadExternalDataColumn('filename', 'filename', 'File', $this->dataset, '');
            $column->SetOrderable(true);
            $grid->AddSingleRecordViewColumn($column);
        }
    
        protected function AddEditColumns(Grid $grid)
        {
            //
            // Edit column for description field
            //
            $editor = new TextEdit('description_edit');
            $editColumn = new CustomEditColumn('Descrizione Doc.', 'description', $editor, $this->dataset);
            $editColumn->SetAllowSetToNull(true);
            $this->ApplyCommonColumnEditProperties($editColumn);
            $grid->AddEditColumn($editColumn);
            
            //
            // Edit column for project field
            //
            $editor = new CheckBox('project_edit');
            $editColumn = new CustomEditColumn('Progetto', 'project', $editor, $this->dataset);
            $editColumn->SetAllowSetToNull(true);
            $this->ApplyCommonColumnEditProperties($editColumn);
            $grid->AddEditColumn($editColumn);
            
            //
            // Edit column for filename field
            //
            $editor = new ImageUploader('filename_edit');
            $editor->SetShowImage(false);
            $editColumn = new UploadFileToFolderColumn('File', 'filename', $editor, $this->dataset, false, false, 'docs/', '%original_file_name%', $this->OnFileUpload, false);
            $editColumn->SetReplaceUploadedFileIfExist(true);
            $editColumn->SetAllowSetToNull(true);
            $this->ApplyCommonColumnEditProperties($editColumn);
            $grid->AddEditColumn($editColumn);
        }
    
        protected function AddMultiEditColumns(Grid $grid)
        {
            //
            // Edit column for description field
            //
            $editor = new TextEdit('description_edit');
            $editColumn = new CustomEditColumn('Descrizione Doc.', 'description', $editor, $this->dataset);
            $editColumn->SetAllowSetToNull(true);
            $this->ApplyCommonColumnEditProperties($editColumn);
            $grid->AddMultiEditColumn($editColumn);
            
            //
            // Edit column for project field
            //
            $editor = new CheckBox('project_edit');
            $editColumn = new CustomEditColumn('Progetto', 'project', $editor, $this->dataset);
            $editColumn->SetAllowSetToNull(true);
            $this->ApplyCommonColumnEditProperties($editColumn);
            $grid->AddMultiEditColumn($editColumn);
            
            //
            // Edit column for filename field
            //
            $editor = new ImageUploader('filename_edit');
            $editor->SetShowImage(false);
            $editColumn = new UploadFileToFolderColumn('File', 'filename', $editor, $this->dataset, false, false, 'docs/', '%original_file_name%', $this->OnFileUpload, false);
            $editColumn->SetReplaceUploadedFileIfExist(true);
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
            // Edit column for s_id field
            //
            $editor = new DynamicCombobox('s_id_edit', $this->CreateLinkBuilder());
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
                    new StringField('temp_eq_section'),
                    new StringField('temp_eq_object_type'),
                    new StringField('temp_eq_fun_loc')
                )
            );
            $lookupDataset->setOrderByField('suffix', 'ASC');
            $editColumn = new DynamicLookupEditColumn('S Id', 's_id', 'LA1', 'insert_scf_scaffolding_scf_scf_documents_s_id_search', $editor, $this->dataset, $lookupDataset, 'id', 'suffix', '');
            $editColumn->setVisible(false);
            $editColumn->SetAllowSetToNull(true);
            $this->ApplyCommonColumnEditProperties($editColumn);
            $grid->AddInsertColumn($editColumn);
            
            //
            // Edit column for description field
            //
            $editor = new TextEdit('description_edit');
            $editColumn = new CustomEditColumn('Descrizione Doc.', 'description', $editor, $this->dataset);
            $editColumn->SetAllowSetToNull(true);
            $this->ApplyCommonColumnEditProperties($editColumn);
            $grid->AddInsertColumn($editColumn);
            
            //
            // Edit column for project field
            //
            $editor = new CheckBox('project_edit');
            $editColumn = new CustomEditColumn('Progetto', 'project', $editor, $this->dataset);
            $editColumn->SetAllowSetToNull(true);
            $this->ApplyCommonColumnEditProperties($editColumn);
            $grid->AddInsertColumn($editColumn);
            
            //
            // Edit column for filename field
            //
            $editor = new ImageUploader('filename_edit');
            $editor->SetShowImage(false);
            $editColumn = new UploadFileToFolderColumn('File', 'filename', $editor, $this->dataset, false, false, 'docs/', '%original_file_name%', $this->OnFileUpload, false);
            $editColumn->SetReplaceUploadedFileIfExist(true);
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
            // View column for description field
            //
            $column = new TextViewColumn('description', 'description', 'Descrizione Doc.', $this->dataset);
            $column->SetOrderable(true);
            $grid->AddPrintColumn($column);
            
            //
            // View column for project field
            //
            $column = new CheckboxViewColumn('project', 'project', 'Progetto', $this->dataset);
            $column->SetOrderable(true);
            $column->setDisplayValues('<span class="pg-row-checkbox checked"></span>', '<span class="pg-row-checkbox"></span>');
            $grid->AddPrintColumn($column);
            
            //
            // View column for filename field
            //
            $column = new DownloadExternalDataColumn('filename', 'filename', 'File', $this->dataset, '');
            $column->SetOrderable(true);
            $grid->AddPrintColumn($column);
        }
    
        protected function AddExportColumns(Grid $grid)
        {
            //
            // View column for description field
            //
            $column = new TextViewColumn('description', 'description', 'Descrizione Doc.', $this->dataset);
            $column->SetOrderable(true);
            $grid->AddExportColumn($column);
            
            //
            // View column for project field
            //
            $column = new CheckboxViewColumn('project', 'project', 'Progetto', $this->dataset);
            $column->SetOrderable(true);
            $column->setDisplayValues('<span class="pg-row-checkbox checked"></span>', '<span class="pg-row-checkbox"></span>');
            $grid->AddExportColumn($column);
            
            //
            // View column for filename field
            //
            $column = new DownloadExternalDataColumn('filename', 'filename', 'File', $this->dataset, '');
            $column->SetOrderable(true);
            $grid->AddExportColumn($column);
        }
    
        private function AddCompareColumns(Grid $grid)
        {
            //
            // View column for description field
            //
            $column = new TextViewColumn('description', 'description', 'Descrizione Doc.', $this->dataset);
            $column->SetOrderable(true);
            $grid->AddCompareColumn($column);
            
            //
            // View column for project field
            //
            $column = new CheckboxViewColumn('project', 'project', 'Progetto', $this->dataset);
            $column->SetOrderable(true);
            $column->setDisplayValues('<span class="pg-row-checkbox checked"></span>', '<span class="pg-row-checkbox"></span>');
            $grid->AddCompareColumn($column);
            
            //
            // View column for filename field
            //
            $column = new DownloadExternalDataColumn('filename', 'filename', 'File', $this->dataset, '');
            $column->SetOrderable(true);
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
                    new StringField('temp_eq_section'),
                    new StringField('temp_eq_object_type'),
                    new StringField('temp_eq_fun_loc')
                )
            );
            $lookupDataset->setOrderByField('suffix', 'ASC');
            $handler = new DynamicSearchHandler($lookupDataset, 'insert_scf_scaffolding_scf_scf_documents_s_id_search', 'id', 'suffix', null, 20);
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
    
    
    
    class scf_scaffolding_tr_scf_state_pricelistPage extends DetailPage
    {
        protected function DoBeforeCreate()
        {
            $this->SetTitle('Contabilità');
            $this->SetMenuLabel('Contabilità');
    
            $this->dataset = new TableDataset(
                PgConnectionFactory::getInstance(),
                GetConnectionOptions(),
                '"tr"."scf_state_pricelist"');
            $this->dataset->addFields(
                array(
                    new IntegerField('ss_id', true, true),
                    new IntegerField('s_id'),
                    new IntegerField('mont_vol'),
                    new IntegerField('steppable_mont'),
                    new IntegerField('tot_vol'),
                    new IntegerField('ancoraggi_mont'),
                    new IntegerField('PO2.UN.ML.01.01'),
                    new IntegerField('PO2.UN.ML.01.02'),
                    new IntegerField('PO2.UN.ML.01.03'),
                    new IntegerField('PO2.UN.ML.01.04'),
                    new IntegerField('PO2.UN.ML.01.05'),
                    new IntegerField('PO2.UN.ML.01.06'),
                    new IntegerField('PO2.UN.ML.01.07'),
                    new IntegerField('PO2.UN.ML.01.08'),
                    new IntegerField('support_vol'),
                    new IntegerField('PO.010102B'),
                    new IntegerField('PO.010102A'),
                    new IntegerField('PO2.UN.ML.02.01'),
                    new IntegerField('PO2.UN.ML.02.02'),
                    new IntegerField('PO2.UN.ML.02.03'),
                    new IntegerField('PO2.UN.ML.02.04'),
                    new IntegerField('max_h')
                )
             );
            $this->dataset->AddLookupField('ss_id', 'scf.scaffolding_state', new IntegerField('id'), new DateField('dte_status', false, false, false, false, 'LA1', 'LT1'), 'LT1');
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
                new FilterColumn($this->dataset, 'ss_id', 'LA1', 'Stato'),
                new FilterColumn($this->dataset, 's_id', 's_id', 'S Id'),
                new FilterColumn($this->dataset, 'mont_vol', 'mont_vol', 'Vol. Montato [m3]'),
                new FilterColumn($this->dataset, 'steppable_mont', 'steppable_mont', 'Calp. Montato'),
                new FilterColumn($this->dataset, 'tot_vol', 'tot_vol', 'Volume Tot. [m3]'),
                new FilterColumn($this->dataset, 'ancoraggi_mont', 'ancoraggi_mont', 'Ancoraggi montati'),
                new FilterColumn($this->dataset, 'support_vol', 'support_vol', 'Volume Sbalzi [m3]'),
                new FilterColumn($this->dataset, 'max_h', 'max_h', 'Altezza max [m]'),
                new FilterColumn($this->dataset, 'PO2.UN.ML.01.01', 'PO2.UN.ML.01.01', 'PO2.UN.ML.01.01 [m3]'),
                new FilterColumn($this->dataset, 'PO2.UN.ML.01.02', 'PO2.UN.ML.01.02', 'PO2.UN.ML.01.02 [m3]'),
                new FilterColumn($this->dataset, 'PO2.UN.ML.01.03', 'PO2.UN.ML.01.03', 'PO2.UN.ML.01.03 [m3]'),
                new FilterColumn($this->dataset, 'PO2.UN.ML.01.04', 'PO2.UN.ML.01.04', 'PO2.UN.ML.01.04 [m3]'),
                new FilterColumn($this->dataset, 'PO2.UN.ML.01.05', 'PO2.UN.ML.01.05', 'PO2.UN.ML.01.05 [m3]'),
                new FilterColumn($this->dataset, 'PO2.UN.ML.01.06', 'PO2.UN.ML.01.06', 'PO2.UN.ML.01.06 [m3]'),
                new FilterColumn($this->dataset, 'PO2.UN.ML.01.07', 'PO2.UN.ML.01.07', 'PO2.UN.ML.01.07 [m3]'),
                new FilterColumn($this->dataset, 'PO2.UN.ML.01.08', 'PO2.UN.ML.01.08', 'PO2.UN.ML.01.08 [m3]'),
                new FilterColumn($this->dataset, 'PO.010102B', 'PO.010102B', 'PO.010102 B'),
                new FilterColumn($this->dataset, 'PO.010102A', 'PO.010102A', 'PO.010102 A'),
                new FilterColumn($this->dataset, 'PO2.UN.ML.02.01', 'PO2.UN.ML.02.01', 'PO2.UN.ML.02.01 [m2]'),
                new FilterColumn($this->dataset, 'PO2.UN.ML.02.02', 'PO2.UN.ML.02.02', 'PO2.UN.ML.02.02 [m2]'),
                new FilterColumn($this->dataset, 'PO2.UN.ML.02.03', 'PO2.UN.ML.02.03', 'PO2.UN.ML.02.03 [m2]'),
                new FilterColumn($this->dataset, 'PO2.UN.ML.02.04', 'PO2.UN.ML.02.04', 'PO2.UN.ML.02.04 [m2]')
            );
        }
    
        protected function setupQuickFilter(QuickFilter $quickFilter, FixedKeysArray $columns)
        {
            $quickFilter
                ->addColumn($columns['mont_vol'])
                ->addColumn($columns['steppable_mont'])
                ->addColumn($columns['tot_vol'])
                ->addColumn($columns['support_vol'])
                ->addColumn($columns['max_h'])
                ->addColumn($columns['PO2.UN.ML.01.01'])
                ->addColumn($columns['PO2.UN.ML.01.02'])
                ->addColumn($columns['PO2.UN.ML.01.03'])
                ->addColumn($columns['PO2.UN.ML.01.04'])
                ->addColumn($columns['PO2.UN.ML.01.05'])
                ->addColumn($columns['PO2.UN.ML.01.06'])
                ->addColumn($columns['PO2.UN.ML.01.07'])
                ->addColumn($columns['PO2.UN.ML.01.08'])
                ->addColumn($columns['PO.010102B'])
                ->addColumn($columns['PO.010102A'])
                ->addColumn($columns['PO2.UN.ML.02.01'])
                ->addColumn($columns['PO2.UN.ML.02.02'])
                ->addColumn($columns['PO2.UN.ML.02.03'])
                ->addColumn($columns['PO2.UN.ML.02.04']);
        }
    
        protected function setupColumnFilter(ColumnFilter $columnFilter)
        {
            $columnFilter
                ->setOptionsFor('ss_id');
        }
    
        protected function setupFilterBuilder(FilterBuilder $filterBuilder, FixedKeysArray $columns)
        {
            $main_editor = new TextEdit('mont_vol_edit');
            
            $filterBuilder->addColumn(
                $columns['mont_vol'],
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
            
            $main_editor = new TextEdit('steppable_mont_edit');
            
            $filterBuilder->addColumn(
                $columns['steppable_mont'],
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
            
            $main_editor = new TextEdit('tot_vol_edit');
            
            $filterBuilder->addColumn(
                $columns['tot_vol'],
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
            
            $main_editor = new TextEdit('support_vol_edit');
            
            $filterBuilder->addColumn(
                $columns['support_vol'],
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
            
            $main_editor = new TextEdit('max_h_edit');
            
            $filterBuilder->addColumn(
                $columns['max_h'],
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
            
            $main_editor = new TextEdit('po2.un.ml.01.01_edit');
            
            $filterBuilder->addColumn(
                $columns['PO2.UN.ML.01.01'],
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
            
            $main_editor = new TextEdit('po2.un.ml.01.02_edit');
            
            $filterBuilder->addColumn(
                $columns['PO2.UN.ML.01.02'],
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
            
            $main_editor = new TextEdit('po2.un.ml.01.03_edit');
            
            $filterBuilder->addColumn(
                $columns['PO2.UN.ML.01.03'],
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
            
            $main_editor = new TextEdit('po2.un.ml.01.04_edit');
            
            $filterBuilder->addColumn(
                $columns['PO2.UN.ML.01.04'],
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
            
            $main_editor = new TextEdit('po2.un.ml.01.05_edit');
            
            $filterBuilder->addColumn(
                $columns['PO2.UN.ML.01.05'],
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
            
            $main_editor = new TextEdit('po2.un.ml.01.06_edit');
            
            $filterBuilder->addColumn(
                $columns['PO2.UN.ML.01.06'],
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
            
            $main_editor = new TextEdit('po2.un.ml.01.07_edit');
            
            $filterBuilder->addColumn(
                $columns['PO2.UN.ML.01.07'],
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
            
            $main_editor = new TextEdit('po2.un.ml.01.08_edit');
            
            $filterBuilder->addColumn(
                $columns['PO2.UN.ML.01.08'],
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
            
            $main_editor = new TextEdit('po.010102b_edit');
            
            $filterBuilder->addColumn(
                $columns['PO.010102B'],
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
            
            $main_editor = new TextEdit('po.010102a_edit');
            
            $filterBuilder->addColumn(
                $columns['PO.010102A'],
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
            
            $main_editor = new TextEdit('po2.un.ml.02.01_edit');
            
            $filterBuilder->addColumn(
                $columns['PO2.UN.ML.02.01'],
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
            
            $main_editor = new TextEdit('po2.un.ml.02.02_edit');
            
            $filterBuilder->addColumn(
                $columns['PO2.UN.ML.02.02'],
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
            
            $main_editor = new TextEdit('po2.un.ml.02.03_edit');
            
            $filterBuilder->addColumn(
                $columns['PO2.UN.ML.02.03'],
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
            
            $main_editor = new TextEdit('po2.un.ml.02.04_edit');
            
            $filterBuilder->addColumn(
                $columns['PO2.UN.ML.02.04'],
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
            // View column for dte_status field
            //
            $column = new DateTimeViewColumn('ss_id', 'LA1', 'Stato', $this->dataset);
            $column->SetOrderable(true);
            $column->SetDateTimeFormat('Y-m-d');
            $column->setMinimalVisibility(ColumnVisibility::PHONE);
            $grid->AddViewColumn($column);
            //
            // View column for mont_vol field
            //
            $column = new NumberViewColumn('mont_vol', 'mont_vol', 'Vol. Montato [m3]', $this->dataset);
            $column->SetOrderable(true);
            $column->setNumberAfterDecimal(2);
            $column->setThousandsSeparator(',');
            $column->setDecimalSeparator('.');
            $column->setMinimalVisibility(ColumnVisibility::PHONE);
            $grid->AddViewColumn($column);
            //
            // View column for steppable_mont field
            //
            $column = new NumberViewColumn('steppable_mont', 'steppable_mont', 'Calp. Montato', $this->dataset);
            $column->SetOrderable(true);
            $column->setNumberAfterDecimal(2);
            $column->setThousandsSeparator(',');
            $column->setDecimalSeparator('.');
            $column->setMinimalVisibility(ColumnVisibility::PHONE);
            $grid->AddViewColumn($column);
            //
            // View column for tot_vol field
            //
            $column = new NumberViewColumn('tot_vol', 'tot_vol', 'Volume Tot. [m3]', $this->dataset);
            $column->SetOrderable(true);
            $column->setNumberAfterDecimal(2);
            $column->setThousandsSeparator(',');
            $column->setDecimalSeparator('.');
            $column->setMinimalVisibility(ColumnVisibility::PHONE);
            $grid->AddViewColumn($column);
            //
            // View column for support_vol field
            //
            $column = new NumberViewColumn('support_vol', 'support_vol', 'Volume Sbalzi [m3]', $this->dataset);
            $column->SetOrderable(true);
            $column->setNumberAfterDecimal(2);
            $column->setThousandsSeparator(',');
            $column->setDecimalSeparator('.');
            $column->setMinimalVisibility(ColumnVisibility::PHONE);
            $grid->AddViewColumn($column);
            //
            // View column for max_h field
            //
            $column = new NumberViewColumn('max_h', 'max_h', 'Altezza max [m]', $this->dataset);
            $column->SetOrderable(true);
            $column->setNumberAfterDecimal(2);
            $column->setThousandsSeparator(',');
            $column->setDecimalSeparator('.');
            $column->setMinimalVisibility(ColumnVisibility::PHONE);
            $grid->AddViewColumn($column);
            //
            // View column for PO2.UN.ML.01.01 field
            //
            $column = new NumberViewColumn('PO2.UN.ML.01.01', 'PO2.UN.ML.01.01', 'PO2.UN.ML.01.01 [m3]', $this->dataset);
            $column->SetOrderable(true);
            $column->setNumberAfterDecimal(2);
            $column->setThousandsSeparator(',');
            $column->setDecimalSeparator('.');
            $column->setMinimalVisibility(ColumnVisibility::PHONE);
            $grid->AddViewColumn($column);
            //
            // View column for PO2.UN.ML.01.02 field
            //
            $column = new NumberViewColumn('PO2.UN.ML.01.02', 'PO2.UN.ML.01.02', 'PO2.UN.ML.01.02 [m3]', $this->dataset);
            $column->SetOrderable(true);
            $column->setNumberAfterDecimal(2);
            $column->setThousandsSeparator(',');
            $column->setDecimalSeparator('.');
            $column->setMinimalVisibility(ColumnVisibility::PHONE);
            $grid->AddViewColumn($column);
            //
            // View column for PO2.UN.ML.01.03 field
            //
            $column = new NumberViewColumn('PO2.UN.ML.01.03', 'PO2.UN.ML.01.03', 'PO2.UN.ML.01.03 [m3]', $this->dataset);
            $column->SetOrderable(true);
            $column->setNumberAfterDecimal(2);
            $column->setThousandsSeparator(',');
            $column->setDecimalSeparator('.');
            $column->setMinimalVisibility(ColumnVisibility::PHONE);
            $grid->AddViewColumn($column);
            //
            // View column for PO2.UN.ML.01.04 field
            //
            $column = new NumberViewColumn('PO2.UN.ML.01.04', 'PO2.UN.ML.01.04', 'PO2.UN.ML.01.04 [m3]', $this->dataset);
            $column->SetOrderable(true);
            $column->setNumberAfterDecimal(2);
            $column->setThousandsSeparator(',');
            $column->setDecimalSeparator('.');
            $column->setMinimalVisibility(ColumnVisibility::PHONE);
            $grid->AddViewColumn($column);
            //
            // View column for PO2.UN.ML.01.05 field
            //
            $column = new NumberViewColumn('PO2.UN.ML.01.05', 'PO2.UN.ML.01.05', 'PO2.UN.ML.01.05 [m3]', $this->dataset);
            $column->SetOrderable(true);
            $column->setNumberAfterDecimal(2);
            $column->setThousandsSeparator(',');
            $column->setDecimalSeparator('.');
            $column->setMinimalVisibility(ColumnVisibility::PHONE);
            $grid->AddViewColumn($column);
            //
            // View column for PO2.UN.ML.01.06 field
            //
            $column = new NumberViewColumn('PO2.UN.ML.01.06', 'PO2.UN.ML.01.06', 'PO2.UN.ML.01.06 [m3]', $this->dataset);
            $column->SetOrderable(true);
            $column->setNumberAfterDecimal(2);
            $column->setThousandsSeparator(',');
            $column->setDecimalSeparator('.');
            $column->setMinimalVisibility(ColumnVisibility::PHONE);
            $grid->AddViewColumn($column);
            //
            // View column for PO2.UN.ML.01.07 field
            //
            $column = new NumberViewColumn('PO2.UN.ML.01.07', 'PO2.UN.ML.01.07', 'PO2.UN.ML.01.07 [m3]', $this->dataset);
            $column->SetOrderable(true);
            $column->setNumberAfterDecimal(2);
            $column->setThousandsSeparator(',');
            $column->setDecimalSeparator('.');
            $column->setMinimalVisibility(ColumnVisibility::PHONE);
            $grid->AddViewColumn($column);
            //
            // View column for PO2.UN.ML.01.08 field
            //
            $column = new NumberViewColumn('PO2.UN.ML.01.08', 'PO2.UN.ML.01.08', 'PO2.UN.ML.01.08 [m3]', $this->dataset);
            $column->SetOrderable(true);
            $column->setNumberAfterDecimal(2);
            $column->setThousandsSeparator(',');
            $column->setDecimalSeparator('.');
            $column->setMinimalVisibility(ColumnVisibility::PHONE);
            $grid->AddViewColumn($column);
            //
            // View column for PO.010102B field
            //
            $column = new NumberViewColumn('PO.010102B', 'PO.010102B', 'PO.010102 B', $this->dataset);
            $column->SetOrderable(true);
            $column->setNumberAfterDecimal(0);
            $column->setThousandsSeparator(',');
            $column->setDecimalSeparator('.');
            $column->setMinimalVisibility(ColumnVisibility::PHONE);
            $grid->AddViewColumn($column);
            //
            // View column for PO.010102A field
            //
            $column = new NumberViewColumn('PO.010102A', 'PO.010102A', 'PO.010102 A', $this->dataset);
            $column->SetOrderable(true);
            $column->setNumberAfterDecimal(0);
            $column->setThousandsSeparator(',');
            $column->setDecimalSeparator('.');
            $column->setMinimalVisibility(ColumnVisibility::PHONE);
            $grid->AddViewColumn($column);
            //
            // View column for PO2.UN.ML.02.01 field
            //
            $column = new NumberViewColumn('PO2.UN.ML.02.01', 'PO2.UN.ML.02.01', 'PO2.UN.ML.02.01 [m2]', $this->dataset);
            $column->SetOrderable(true);
            $column->setNumberAfterDecimal(2);
            $column->setThousandsSeparator(',');
            $column->setDecimalSeparator('.');
            $column->setMinimalVisibility(ColumnVisibility::PHONE);
            $grid->AddViewColumn($column);
            //
            // View column for PO2.UN.ML.02.02 field
            //
            $column = new NumberViewColumn('PO2.UN.ML.02.02', 'PO2.UN.ML.02.02', 'PO2.UN.ML.02.02 [m2]', $this->dataset);
            $column->SetOrderable(true);
            $column->setNumberAfterDecimal(2);
            $column->setThousandsSeparator(',');
            $column->setDecimalSeparator('.');
            $column->setMinimalVisibility(ColumnVisibility::PHONE);
            $grid->AddViewColumn($column);
            //
            // View column for PO2.UN.ML.02.03 field
            //
            $column = new NumberViewColumn('PO2.UN.ML.02.03', 'PO2.UN.ML.02.03', 'PO2.UN.ML.02.03 [m2]', $this->dataset);
            $column->SetOrderable(true);
            $column->setNumberAfterDecimal(2);
            $column->setThousandsSeparator(',');
            $column->setDecimalSeparator('.');
            $column->setMinimalVisibility(ColumnVisibility::PHONE);
            $grid->AddViewColumn($column);
            //
            // View column for PO2.UN.ML.02.04 field
            //
            $column = new NumberViewColumn('PO2.UN.ML.02.04', 'PO2.UN.ML.02.04', 'PO2.UN.ML.02.04 [m2]', $this->dataset);
            $column->SetOrderable(true);
            $column->setNumberAfterDecimal(2);
            $column->setThousandsSeparator(',');
            $column->setDecimalSeparator('.');
            $column->setMinimalVisibility(ColumnVisibility::PHONE);
            $grid->AddViewColumn($column);
        }
    
        protected function AddSingleRecordViewColumns(Grid $grid)
        {
            //
            // View column for dte_status field
            //
            $column = new DateTimeViewColumn('ss_id', 'LA1', 'Stato', $this->dataset);
            $column->SetOrderable(true);
            $column->SetDateTimeFormat('Y-m-d');
            $grid->AddSingleRecordViewColumn($column);
            
            //
            // View column for mont_vol field
            //
            $column = new NumberViewColumn('mont_vol', 'mont_vol', 'Vol. Montato [m3]', $this->dataset);
            $column->SetOrderable(true);
            $column->setNumberAfterDecimal(2);
            $column->setThousandsSeparator(',');
            $column->setDecimalSeparator('.');
            $grid->AddSingleRecordViewColumn($column);
            
            //
            // View column for steppable_mont field
            //
            $column = new NumberViewColumn('steppable_mont', 'steppable_mont', 'Calp. Montato', $this->dataset);
            $column->SetOrderable(true);
            $column->setNumberAfterDecimal(2);
            $column->setThousandsSeparator(',');
            $column->setDecimalSeparator('.');
            $grid->AddSingleRecordViewColumn($column);
            
            //
            // View column for tot_vol field
            //
            $column = new NumberViewColumn('tot_vol', 'tot_vol', 'Volume Tot. [m3]', $this->dataset);
            $column->SetOrderable(true);
            $column->setNumberAfterDecimal(2);
            $column->setThousandsSeparator(',');
            $column->setDecimalSeparator('.');
            $grid->AddSingleRecordViewColumn($column);
            
            //
            // View column for support_vol field
            //
            $column = new NumberViewColumn('support_vol', 'support_vol', 'Volume Sbalzi [m3]', $this->dataset);
            $column->SetOrderable(true);
            $column->setNumberAfterDecimal(2);
            $column->setThousandsSeparator(',');
            $column->setDecimalSeparator('.');
            $grid->AddSingleRecordViewColumn($column);
            
            //
            // View column for max_h field
            //
            $column = new NumberViewColumn('max_h', 'max_h', 'Altezza max [m]', $this->dataset);
            $column->SetOrderable(true);
            $column->setNumberAfterDecimal(2);
            $column->setThousandsSeparator(',');
            $column->setDecimalSeparator('.');
            $grid->AddSingleRecordViewColumn($column);
            
            //
            // View column for PO2.UN.ML.01.01 field
            //
            $column = new NumberViewColumn('PO2.UN.ML.01.01', 'PO2.UN.ML.01.01', 'PO2.UN.ML.01.01 [m3]', $this->dataset);
            $column->SetOrderable(true);
            $column->setNumberAfterDecimal(2);
            $column->setThousandsSeparator(',');
            $column->setDecimalSeparator('.');
            $grid->AddSingleRecordViewColumn($column);
            
            //
            // View column for PO2.UN.ML.01.02 field
            //
            $column = new NumberViewColumn('PO2.UN.ML.01.02', 'PO2.UN.ML.01.02', 'PO2.UN.ML.01.02 [m3]', $this->dataset);
            $column->SetOrderable(true);
            $column->setNumberAfterDecimal(2);
            $column->setThousandsSeparator(',');
            $column->setDecimalSeparator('.');
            $grid->AddSingleRecordViewColumn($column);
            
            //
            // View column for PO2.UN.ML.01.03 field
            //
            $column = new NumberViewColumn('PO2.UN.ML.01.03', 'PO2.UN.ML.01.03', 'PO2.UN.ML.01.03 [m3]', $this->dataset);
            $column->SetOrderable(true);
            $column->setNumberAfterDecimal(2);
            $column->setThousandsSeparator(',');
            $column->setDecimalSeparator('.');
            $grid->AddSingleRecordViewColumn($column);
            
            //
            // View column for PO2.UN.ML.01.04 field
            //
            $column = new NumberViewColumn('PO2.UN.ML.01.04', 'PO2.UN.ML.01.04', 'PO2.UN.ML.01.04 [m3]', $this->dataset);
            $column->SetOrderable(true);
            $column->setNumberAfterDecimal(2);
            $column->setThousandsSeparator(',');
            $column->setDecimalSeparator('.');
            $grid->AddSingleRecordViewColumn($column);
            
            //
            // View column for PO2.UN.ML.01.05 field
            //
            $column = new NumberViewColumn('PO2.UN.ML.01.05', 'PO2.UN.ML.01.05', 'PO2.UN.ML.01.05 [m3]', $this->dataset);
            $column->SetOrderable(true);
            $column->setNumberAfterDecimal(2);
            $column->setThousandsSeparator(',');
            $column->setDecimalSeparator('.');
            $grid->AddSingleRecordViewColumn($column);
            
            //
            // View column for PO2.UN.ML.01.06 field
            //
            $column = new NumberViewColumn('PO2.UN.ML.01.06', 'PO2.UN.ML.01.06', 'PO2.UN.ML.01.06 [m3]', $this->dataset);
            $column->SetOrderable(true);
            $column->setNumberAfterDecimal(2);
            $column->setThousandsSeparator(',');
            $column->setDecimalSeparator('.');
            $grid->AddSingleRecordViewColumn($column);
            
            //
            // View column for PO2.UN.ML.01.07 field
            //
            $column = new NumberViewColumn('PO2.UN.ML.01.07', 'PO2.UN.ML.01.07', 'PO2.UN.ML.01.07 [m3]', $this->dataset);
            $column->SetOrderable(true);
            $column->setNumberAfterDecimal(2);
            $column->setThousandsSeparator(',');
            $column->setDecimalSeparator('.');
            $grid->AddSingleRecordViewColumn($column);
            
            //
            // View column for PO2.UN.ML.01.08 field
            //
            $column = new NumberViewColumn('PO2.UN.ML.01.08', 'PO2.UN.ML.01.08', 'PO2.UN.ML.01.08 [m3]', $this->dataset);
            $column->SetOrderable(true);
            $column->setNumberAfterDecimal(2);
            $column->setThousandsSeparator(',');
            $column->setDecimalSeparator('.');
            $grid->AddSingleRecordViewColumn($column);
            
            //
            // View column for PO.010102B field
            //
            $column = new NumberViewColumn('PO.010102B', 'PO.010102B', 'PO.010102 B', $this->dataset);
            $column->SetOrderable(true);
            $column->setNumberAfterDecimal(0);
            $column->setThousandsSeparator(',');
            $column->setDecimalSeparator('.');
            $grid->AddSingleRecordViewColumn($column);
            
            //
            // View column for PO.010102A field
            //
            $column = new NumberViewColumn('PO.010102A', 'PO.010102A', 'PO.010102 A', $this->dataset);
            $column->SetOrderable(true);
            $column->setNumberAfterDecimal(0);
            $column->setThousandsSeparator(',');
            $column->setDecimalSeparator('.');
            $grid->AddSingleRecordViewColumn($column);
            
            //
            // View column for PO2.UN.ML.02.01 field
            //
            $column = new NumberViewColumn('PO2.UN.ML.02.01', 'PO2.UN.ML.02.01', 'PO2.UN.ML.02.01 [m2]', $this->dataset);
            $column->SetOrderable(true);
            $column->setNumberAfterDecimal(2);
            $column->setThousandsSeparator(',');
            $column->setDecimalSeparator('.');
            $grid->AddSingleRecordViewColumn($column);
            
            //
            // View column for PO2.UN.ML.02.02 field
            //
            $column = new NumberViewColumn('PO2.UN.ML.02.02', 'PO2.UN.ML.02.02', 'PO2.UN.ML.02.02 [m2]', $this->dataset);
            $column->SetOrderable(true);
            $column->setNumberAfterDecimal(2);
            $column->setThousandsSeparator(',');
            $column->setDecimalSeparator('.');
            $grid->AddSingleRecordViewColumn($column);
            
            //
            // View column for PO2.UN.ML.02.03 field
            //
            $column = new NumberViewColumn('PO2.UN.ML.02.03', 'PO2.UN.ML.02.03', 'PO2.UN.ML.02.03 [m2]', $this->dataset);
            $column->SetOrderable(true);
            $column->setNumberAfterDecimal(2);
            $column->setThousandsSeparator(',');
            $column->setDecimalSeparator('.');
            $grid->AddSingleRecordViewColumn($column);
            
            //
            // View column for PO2.UN.ML.02.04 field
            //
            $column = new NumberViewColumn('PO2.UN.ML.02.04', 'PO2.UN.ML.02.04', 'PO2.UN.ML.02.04 [m2]', $this->dataset);
            $column->SetOrderable(true);
            $column->setNumberAfterDecimal(2);
            $column->setThousandsSeparator(',');
            $column->setDecimalSeparator('.');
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
            // View column for mont_vol field
            //
            $column = new NumberViewColumn('mont_vol', 'mont_vol', 'Vol. Montato [m3]', $this->dataset);
            $column->SetOrderable(true);
            $column->setNumberAfterDecimal(2);
            $column->setThousandsSeparator(',');
            $column->setDecimalSeparator('.');
            $grid->AddPrintColumn($column);
            
            //
            // View column for steppable_mont field
            //
            $column = new NumberViewColumn('steppable_mont', 'steppable_mont', 'Calp. Montato', $this->dataset);
            $column->SetOrderable(true);
            $column->setNumberAfterDecimal(2);
            $column->setThousandsSeparator(',');
            $column->setDecimalSeparator('.');
            $grid->AddPrintColumn($column);
            
            //
            // View column for tot_vol field
            //
            $column = new NumberViewColumn('tot_vol', 'tot_vol', 'Volume Tot. [m3]', $this->dataset);
            $column->SetOrderable(true);
            $column->setNumberAfterDecimal(2);
            $column->setThousandsSeparator(',');
            $column->setDecimalSeparator('.');
            $grid->AddPrintColumn($column);
            
            //
            // View column for support_vol field
            //
            $column = new NumberViewColumn('support_vol', 'support_vol', 'Volume Sbalzi [m3]', $this->dataset);
            $column->SetOrderable(true);
            $column->setNumberAfterDecimal(2);
            $column->setThousandsSeparator(',');
            $column->setDecimalSeparator('.');
            $grid->AddPrintColumn($column);
            
            //
            // View column for max_h field
            //
            $column = new NumberViewColumn('max_h', 'max_h', 'Altezza max [m]', $this->dataset);
            $column->SetOrderable(true);
            $column->setNumberAfterDecimal(2);
            $column->setThousandsSeparator(',');
            $column->setDecimalSeparator('.');
            $grid->AddPrintColumn($column);
            
            //
            // View column for PO2.UN.ML.01.01 field
            //
            $column = new NumberViewColumn('PO2.UN.ML.01.01', 'PO2.UN.ML.01.01', 'PO2.UN.ML.01.01 [m3]', $this->dataset);
            $column->SetOrderable(true);
            $column->setNumberAfterDecimal(2);
            $column->setThousandsSeparator(',');
            $column->setDecimalSeparator('.');
            $grid->AddPrintColumn($column);
            
            //
            // View column for PO2.UN.ML.01.02 field
            //
            $column = new NumberViewColumn('PO2.UN.ML.01.02', 'PO2.UN.ML.01.02', 'PO2.UN.ML.01.02 [m3]', $this->dataset);
            $column->SetOrderable(true);
            $column->setNumberAfterDecimal(2);
            $column->setThousandsSeparator(',');
            $column->setDecimalSeparator('.');
            $grid->AddPrintColumn($column);
            
            //
            // View column for PO2.UN.ML.01.03 field
            //
            $column = new NumberViewColumn('PO2.UN.ML.01.03', 'PO2.UN.ML.01.03', 'PO2.UN.ML.01.03 [m3]', $this->dataset);
            $column->SetOrderable(true);
            $column->setNumberAfterDecimal(2);
            $column->setThousandsSeparator(',');
            $column->setDecimalSeparator('.');
            $grid->AddPrintColumn($column);
            
            //
            // View column for PO2.UN.ML.01.04 field
            //
            $column = new NumberViewColumn('PO2.UN.ML.01.04', 'PO2.UN.ML.01.04', 'PO2.UN.ML.01.04 [m3]', $this->dataset);
            $column->SetOrderable(true);
            $column->setNumberAfterDecimal(2);
            $column->setThousandsSeparator(',');
            $column->setDecimalSeparator('.');
            $grid->AddPrintColumn($column);
            
            //
            // View column for PO2.UN.ML.01.05 field
            //
            $column = new NumberViewColumn('PO2.UN.ML.01.05', 'PO2.UN.ML.01.05', 'PO2.UN.ML.01.05 [m3]', $this->dataset);
            $column->SetOrderable(true);
            $column->setNumberAfterDecimal(2);
            $column->setThousandsSeparator(',');
            $column->setDecimalSeparator('.');
            $grid->AddPrintColumn($column);
            
            //
            // View column for PO2.UN.ML.01.06 field
            //
            $column = new NumberViewColumn('PO2.UN.ML.01.06', 'PO2.UN.ML.01.06', 'PO2.UN.ML.01.06 [m3]', $this->dataset);
            $column->SetOrderable(true);
            $column->setNumberAfterDecimal(2);
            $column->setThousandsSeparator(',');
            $column->setDecimalSeparator('.');
            $grid->AddPrintColumn($column);
            
            //
            // View column for PO2.UN.ML.01.07 field
            //
            $column = new NumberViewColumn('PO2.UN.ML.01.07', 'PO2.UN.ML.01.07', 'PO2.UN.ML.01.07 [m3]', $this->dataset);
            $column->SetOrderable(true);
            $column->setNumberAfterDecimal(2);
            $column->setThousandsSeparator(',');
            $column->setDecimalSeparator('.');
            $grid->AddPrintColumn($column);
            
            //
            // View column for PO2.UN.ML.01.08 field
            //
            $column = new NumberViewColumn('PO2.UN.ML.01.08', 'PO2.UN.ML.01.08', 'PO2.UN.ML.01.08 [m3]', $this->dataset);
            $column->SetOrderable(true);
            $column->setNumberAfterDecimal(2);
            $column->setThousandsSeparator(',');
            $column->setDecimalSeparator('.');
            $grid->AddPrintColumn($column);
            
            //
            // View column for PO.010102B field
            //
            $column = new NumberViewColumn('PO.010102B', 'PO.010102B', 'PO.010102 B', $this->dataset);
            $column->SetOrderable(true);
            $column->setNumberAfterDecimal(0);
            $column->setThousandsSeparator(',');
            $column->setDecimalSeparator('.');
            $grid->AddPrintColumn($column);
            
            //
            // View column for PO.010102A field
            //
            $column = new NumberViewColumn('PO.010102A', 'PO.010102A', 'PO.010102 A', $this->dataset);
            $column->SetOrderable(true);
            $column->setNumberAfterDecimal(0);
            $column->setThousandsSeparator(',');
            $column->setDecimalSeparator('.');
            $grid->AddPrintColumn($column);
            
            //
            // View column for PO2.UN.ML.02.01 field
            //
            $column = new NumberViewColumn('PO2.UN.ML.02.01', 'PO2.UN.ML.02.01', 'PO2.UN.ML.02.01 [m2]', $this->dataset);
            $column->SetOrderable(true);
            $column->setNumberAfterDecimal(2);
            $column->setThousandsSeparator(',');
            $column->setDecimalSeparator('.');
            $grid->AddPrintColumn($column);
            
            //
            // View column for PO2.UN.ML.02.02 field
            //
            $column = new NumberViewColumn('PO2.UN.ML.02.02', 'PO2.UN.ML.02.02', 'PO2.UN.ML.02.02 [m2]', $this->dataset);
            $column->SetOrderable(true);
            $column->setNumberAfterDecimal(2);
            $column->setThousandsSeparator(',');
            $column->setDecimalSeparator('.');
            $grid->AddPrintColumn($column);
            
            //
            // View column for PO2.UN.ML.02.03 field
            //
            $column = new NumberViewColumn('PO2.UN.ML.02.03', 'PO2.UN.ML.02.03', 'PO2.UN.ML.02.03 [m2]', $this->dataset);
            $column->SetOrderable(true);
            $column->setNumberAfterDecimal(2);
            $column->setThousandsSeparator(',');
            $column->setDecimalSeparator('.');
            $grid->AddPrintColumn($column);
            
            //
            // View column for PO2.UN.ML.02.04 field
            //
            $column = new NumberViewColumn('PO2.UN.ML.02.04', 'PO2.UN.ML.02.04', 'PO2.UN.ML.02.04 [m2]', $this->dataset);
            $column->SetOrderable(true);
            $column->setNumberAfterDecimal(2);
            $column->setThousandsSeparator(',');
            $column->setDecimalSeparator('.');
            $grid->AddPrintColumn($column);
        }
    
        protected function AddExportColumns(Grid $grid)
        {
            //
            // View column for mont_vol field
            //
            $column = new NumberViewColumn('mont_vol', 'mont_vol', 'Vol. Montato [m3]', $this->dataset);
            $column->SetOrderable(true);
            $column->setNumberAfterDecimal(2);
            $column->setThousandsSeparator(',');
            $column->setDecimalSeparator('.');
            $grid->AddExportColumn($column);
            
            //
            // View column for steppable_mont field
            //
            $column = new NumberViewColumn('steppable_mont', 'steppable_mont', 'Calp. Montato', $this->dataset);
            $column->SetOrderable(true);
            $column->setNumberAfterDecimal(2);
            $column->setThousandsSeparator(',');
            $column->setDecimalSeparator('.');
            $grid->AddExportColumn($column);
            
            //
            // View column for tot_vol field
            //
            $column = new NumberViewColumn('tot_vol', 'tot_vol', 'Volume Tot. [m3]', $this->dataset);
            $column->SetOrderable(true);
            $column->setNumberAfterDecimal(2);
            $column->setThousandsSeparator(',');
            $column->setDecimalSeparator('.');
            $grid->AddExportColumn($column);
            
            //
            // View column for support_vol field
            //
            $column = new NumberViewColumn('support_vol', 'support_vol', 'Volume Sbalzi [m3]', $this->dataset);
            $column->SetOrderable(true);
            $column->setNumberAfterDecimal(2);
            $column->setThousandsSeparator(',');
            $column->setDecimalSeparator('.');
            $grid->AddExportColumn($column);
            
            //
            // View column for max_h field
            //
            $column = new NumberViewColumn('max_h', 'max_h', 'Altezza max [m]', $this->dataset);
            $column->SetOrderable(true);
            $column->setNumberAfterDecimal(2);
            $column->setThousandsSeparator(',');
            $column->setDecimalSeparator('.');
            $grid->AddExportColumn($column);
            
            //
            // View column for PO2.UN.ML.01.01 field
            //
            $column = new NumberViewColumn('PO2.UN.ML.01.01', 'PO2.UN.ML.01.01', 'PO2.UN.ML.01.01 [m3]', $this->dataset);
            $column->SetOrderable(true);
            $column->setNumberAfterDecimal(2);
            $column->setThousandsSeparator(',');
            $column->setDecimalSeparator('.');
            $grid->AddExportColumn($column);
            
            //
            // View column for PO2.UN.ML.01.02 field
            //
            $column = new NumberViewColumn('PO2.UN.ML.01.02', 'PO2.UN.ML.01.02', 'PO2.UN.ML.01.02 [m3]', $this->dataset);
            $column->SetOrderable(true);
            $column->setNumberAfterDecimal(2);
            $column->setThousandsSeparator(',');
            $column->setDecimalSeparator('.');
            $grid->AddExportColumn($column);
            
            //
            // View column for PO2.UN.ML.01.03 field
            //
            $column = new NumberViewColumn('PO2.UN.ML.01.03', 'PO2.UN.ML.01.03', 'PO2.UN.ML.01.03 [m3]', $this->dataset);
            $column->SetOrderable(true);
            $column->setNumberAfterDecimal(2);
            $column->setThousandsSeparator(',');
            $column->setDecimalSeparator('.');
            $grid->AddExportColumn($column);
            
            //
            // View column for PO2.UN.ML.01.04 field
            //
            $column = new NumberViewColumn('PO2.UN.ML.01.04', 'PO2.UN.ML.01.04', 'PO2.UN.ML.01.04 [m3]', $this->dataset);
            $column->SetOrderable(true);
            $column->setNumberAfterDecimal(2);
            $column->setThousandsSeparator(',');
            $column->setDecimalSeparator('.');
            $grid->AddExportColumn($column);
            
            //
            // View column for PO2.UN.ML.01.05 field
            //
            $column = new NumberViewColumn('PO2.UN.ML.01.05', 'PO2.UN.ML.01.05', 'PO2.UN.ML.01.05 [m3]', $this->dataset);
            $column->SetOrderable(true);
            $column->setNumberAfterDecimal(2);
            $column->setThousandsSeparator(',');
            $column->setDecimalSeparator('.');
            $grid->AddExportColumn($column);
            
            //
            // View column for PO2.UN.ML.01.06 field
            //
            $column = new NumberViewColumn('PO2.UN.ML.01.06', 'PO2.UN.ML.01.06', 'PO2.UN.ML.01.06 [m3]', $this->dataset);
            $column->SetOrderable(true);
            $column->setNumberAfterDecimal(2);
            $column->setThousandsSeparator(',');
            $column->setDecimalSeparator('.');
            $grid->AddExportColumn($column);
            
            //
            // View column for PO2.UN.ML.01.07 field
            //
            $column = new NumberViewColumn('PO2.UN.ML.01.07', 'PO2.UN.ML.01.07', 'PO2.UN.ML.01.07 [m3]', $this->dataset);
            $column->SetOrderable(true);
            $column->setNumberAfterDecimal(2);
            $column->setThousandsSeparator(',');
            $column->setDecimalSeparator('.');
            $grid->AddExportColumn($column);
            
            //
            // View column for PO2.UN.ML.01.08 field
            //
            $column = new NumberViewColumn('PO2.UN.ML.01.08', 'PO2.UN.ML.01.08', 'PO2.UN.ML.01.08 [m3]', $this->dataset);
            $column->SetOrderable(true);
            $column->setNumberAfterDecimal(2);
            $column->setThousandsSeparator(',');
            $column->setDecimalSeparator('.');
            $grid->AddExportColumn($column);
            
            //
            // View column for PO.010102B field
            //
            $column = new NumberViewColumn('PO.010102B', 'PO.010102B', 'PO.010102 B', $this->dataset);
            $column->SetOrderable(true);
            $column->setNumberAfterDecimal(0);
            $column->setThousandsSeparator(',');
            $column->setDecimalSeparator('.');
            $grid->AddExportColumn($column);
            
            //
            // View column for PO.010102A field
            //
            $column = new NumberViewColumn('PO.010102A', 'PO.010102A', 'PO.010102 A', $this->dataset);
            $column->SetOrderable(true);
            $column->setNumberAfterDecimal(0);
            $column->setThousandsSeparator(',');
            $column->setDecimalSeparator('.');
            $grid->AddExportColumn($column);
            
            //
            // View column for PO2.UN.ML.02.01 field
            //
            $column = new NumberViewColumn('PO2.UN.ML.02.01', 'PO2.UN.ML.02.01', 'PO2.UN.ML.02.01 [m2]', $this->dataset);
            $column->SetOrderable(true);
            $column->setNumberAfterDecimal(2);
            $column->setThousandsSeparator(',');
            $column->setDecimalSeparator('.');
            $grid->AddExportColumn($column);
            
            //
            // View column for PO2.UN.ML.02.02 field
            //
            $column = new NumberViewColumn('PO2.UN.ML.02.02', 'PO2.UN.ML.02.02', 'PO2.UN.ML.02.02 [m2]', $this->dataset);
            $column->SetOrderable(true);
            $column->setNumberAfterDecimal(2);
            $column->setThousandsSeparator(',');
            $column->setDecimalSeparator('.');
            $grid->AddExportColumn($column);
            
            //
            // View column for PO2.UN.ML.02.03 field
            //
            $column = new NumberViewColumn('PO2.UN.ML.02.03', 'PO2.UN.ML.02.03', 'PO2.UN.ML.02.03 [m2]', $this->dataset);
            $column->SetOrderable(true);
            $column->setNumberAfterDecimal(2);
            $column->setThousandsSeparator(',');
            $column->setDecimalSeparator('.');
            $grid->AddExportColumn($column);
            
            //
            // View column for PO2.UN.ML.02.04 field
            //
            $column = new NumberViewColumn('PO2.UN.ML.02.04', 'PO2.UN.ML.02.04', 'PO2.UN.ML.02.04 [m2]', $this->dataset);
            $column->SetOrderable(true);
            $column->setNumberAfterDecimal(2);
            $column->setThousandsSeparator(',');
            $column->setDecimalSeparator('.');
            $grid->AddExportColumn($column);
        }
    
        private function AddCompareColumns(Grid $grid)
        {
            //
            // View column for mont_vol field
            //
            $column = new NumberViewColumn('mont_vol', 'mont_vol', 'Vol. Montato [m3]', $this->dataset);
            $column->SetOrderable(true);
            $column->setNumberAfterDecimal(2);
            $column->setThousandsSeparator(',');
            $column->setDecimalSeparator('.');
            $grid->AddCompareColumn($column);
            
            //
            // View column for steppable_mont field
            //
            $column = new NumberViewColumn('steppable_mont', 'steppable_mont', 'Calp. Montato', $this->dataset);
            $column->SetOrderable(true);
            $column->setNumberAfterDecimal(2);
            $column->setThousandsSeparator(',');
            $column->setDecimalSeparator('.');
            $grid->AddCompareColumn($column);
            
            //
            // View column for tot_vol field
            //
            $column = new NumberViewColumn('tot_vol', 'tot_vol', 'Volume Tot. [m3]', $this->dataset);
            $column->SetOrderable(true);
            $column->setNumberAfterDecimal(2);
            $column->setThousandsSeparator(',');
            $column->setDecimalSeparator('.');
            $grid->AddCompareColumn($column);
            
            //
            // View column for support_vol field
            //
            $column = new NumberViewColumn('support_vol', 'support_vol', 'Volume Sbalzi [m3]', $this->dataset);
            $column->SetOrderable(true);
            $column->setNumberAfterDecimal(2);
            $column->setThousandsSeparator(',');
            $column->setDecimalSeparator('.');
            $grid->AddCompareColumn($column);
            
            //
            // View column for max_h field
            //
            $column = new NumberViewColumn('max_h', 'max_h', 'Altezza max [m]', $this->dataset);
            $column->SetOrderable(true);
            $column->setNumberAfterDecimal(2);
            $column->setThousandsSeparator(',');
            $column->setDecimalSeparator('.');
            $grid->AddCompareColumn($column);
            
            //
            // View column for PO2.UN.ML.01.01 field
            //
            $column = new NumberViewColumn('PO2.UN.ML.01.01', 'PO2.UN.ML.01.01', 'PO2.UN.ML.01.01 [m3]', $this->dataset);
            $column->SetOrderable(true);
            $column->setNumberAfterDecimal(2);
            $column->setThousandsSeparator(',');
            $column->setDecimalSeparator('.');
            $grid->AddCompareColumn($column);
            
            //
            // View column for PO2.UN.ML.01.02 field
            //
            $column = new NumberViewColumn('PO2.UN.ML.01.02', 'PO2.UN.ML.01.02', 'PO2.UN.ML.01.02 [m3]', $this->dataset);
            $column->SetOrderable(true);
            $column->setNumberAfterDecimal(2);
            $column->setThousandsSeparator(',');
            $column->setDecimalSeparator('.');
            $grid->AddCompareColumn($column);
            
            //
            // View column for PO2.UN.ML.01.03 field
            //
            $column = new NumberViewColumn('PO2.UN.ML.01.03', 'PO2.UN.ML.01.03', 'PO2.UN.ML.01.03 [m3]', $this->dataset);
            $column->SetOrderable(true);
            $column->setNumberAfterDecimal(2);
            $column->setThousandsSeparator(',');
            $column->setDecimalSeparator('.');
            $grid->AddCompareColumn($column);
            
            //
            // View column for PO2.UN.ML.01.04 field
            //
            $column = new NumberViewColumn('PO2.UN.ML.01.04', 'PO2.UN.ML.01.04', 'PO2.UN.ML.01.04 [m3]', $this->dataset);
            $column->SetOrderable(true);
            $column->setNumberAfterDecimal(2);
            $column->setThousandsSeparator(',');
            $column->setDecimalSeparator('.');
            $grid->AddCompareColumn($column);
            
            //
            // View column for PO2.UN.ML.01.05 field
            //
            $column = new NumberViewColumn('PO2.UN.ML.01.05', 'PO2.UN.ML.01.05', 'PO2.UN.ML.01.05 [m3]', $this->dataset);
            $column->SetOrderable(true);
            $column->setNumberAfterDecimal(2);
            $column->setThousandsSeparator(',');
            $column->setDecimalSeparator('.');
            $grid->AddCompareColumn($column);
            
            //
            // View column for PO2.UN.ML.01.06 field
            //
            $column = new NumberViewColumn('PO2.UN.ML.01.06', 'PO2.UN.ML.01.06', 'PO2.UN.ML.01.06 [m3]', $this->dataset);
            $column->SetOrderable(true);
            $column->setNumberAfterDecimal(2);
            $column->setThousandsSeparator(',');
            $column->setDecimalSeparator('.');
            $grid->AddCompareColumn($column);
            
            //
            // View column for PO2.UN.ML.01.07 field
            //
            $column = new NumberViewColumn('PO2.UN.ML.01.07', 'PO2.UN.ML.01.07', 'PO2.UN.ML.01.07 [m3]', $this->dataset);
            $column->SetOrderable(true);
            $column->setNumberAfterDecimal(2);
            $column->setThousandsSeparator(',');
            $column->setDecimalSeparator('.');
            $grid->AddCompareColumn($column);
            
            //
            // View column for PO2.UN.ML.01.08 field
            //
            $column = new NumberViewColumn('PO2.UN.ML.01.08', 'PO2.UN.ML.01.08', 'PO2.UN.ML.01.08 [m3]', $this->dataset);
            $column->SetOrderable(true);
            $column->setNumberAfterDecimal(2);
            $column->setThousandsSeparator(',');
            $column->setDecimalSeparator('.');
            $grid->AddCompareColumn($column);
            
            //
            // View column for PO.010102B field
            //
            $column = new NumberViewColumn('PO.010102B', 'PO.010102B', 'PO.010102 B', $this->dataset);
            $column->SetOrderable(true);
            $column->setNumberAfterDecimal(0);
            $column->setThousandsSeparator(',');
            $column->setDecimalSeparator('.');
            $grid->AddCompareColumn($column);
            
            //
            // View column for PO.010102A field
            //
            $column = new NumberViewColumn('PO.010102A', 'PO.010102A', 'PO.010102 A', $this->dataset);
            $column->SetOrderable(true);
            $column->setNumberAfterDecimal(0);
            $column->setThousandsSeparator(',');
            $column->setDecimalSeparator('.');
            $grid->AddCompareColumn($column);
            
            //
            // View column for PO2.UN.ML.02.01 field
            //
            $column = new NumberViewColumn('PO2.UN.ML.02.01', 'PO2.UN.ML.02.01', 'PO2.UN.ML.02.01 [m2]', $this->dataset);
            $column->SetOrderable(true);
            $column->setNumberAfterDecimal(2);
            $column->setThousandsSeparator(',');
            $column->setDecimalSeparator('.');
            $grid->AddCompareColumn($column);
            
            //
            // View column for PO2.UN.ML.02.02 field
            //
            $column = new NumberViewColumn('PO2.UN.ML.02.02', 'PO2.UN.ML.02.02', 'PO2.UN.ML.02.02 [m2]', $this->dataset);
            $column->SetOrderable(true);
            $column->setNumberAfterDecimal(2);
            $column->setThousandsSeparator(',');
            $column->setDecimalSeparator('.');
            $grid->AddCompareColumn($column);
            
            //
            // View column for PO2.UN.ML.02.03 field
            //
            $column = new NumberViewColumn('PO2.UN.ML.02.03', 'PO2.UN.ML.02.03', 'PO2.UN.ML.02.03 [m2]', $this->dataset);
            $column->SetOrderable(true);
            $column->setNumberAfterDecimal(2);
            $column->setThousandsSeparator(',');
            $column->setDecimalSeparator('.');
            $grid->AddCompareColumn($column);
            
            //
            // View column for PO2.UN.ML.02.04 field
            //
            $column = new NumberViewColumn('PO2.UN.ML.02.04', 'PO2.UN.ML.02.04', 'PO2.UN.ML.02.04 [m2]', $this->dataset);
            $column->SetOrderable(true);
            $column->setNumberAfterDecimal(2);
            $column->setThousandsSeparator(',');
            $column->setDecimalSeparator('.');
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
            $defaultSortedColumns[] = new SortColumn('LA1', 'ASC');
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
    
        }
    
        protected function doRegisterHandlers() {
            
            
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
    
    class scf_scaffolding_maint_eventNestedPage extends NestedFormPage
    {
        protected function DoBeforeCreate()
        {
            $this->dataset = new TableDataset(
                PgConnectionFactory::getInstance(),
                GetConnectionOptions(),
                '"x"."maintenance_events"');
            $this->dataset->addFields(
                array(
                    new IntegerField('id', true, true, true),
                    new StringField('event_name'),
                    new BooleanField('is_active', true)
                )
            );
        }
    
        protected function DoPrepare() {
    
        }
    
        protected function AddInsertColumns(Grid $grid)
        {
            //
            // Edit column for event_name field
            //
            $editor = new TextEdit('event_name_edit');
            $editor->SetMaxLength(40);
            $editColumn = new CustomEditColumn('Nome evento', 'event_name', $editor, $this->dataset);
            $editColumn->SetAllowSetToNull(true);
            $this->ApplyCommonColumnEditProperties($editColumn);
            $grid->AddInsertColumn($editColumn);
        }
    
        function GetCustomClientScript()
        {
            return ;
        }
        
        function GetOnPageLoadedClientScript()
        {
            return ;
        }
    
        protected function setClientSideEvents(Grid $grid) {
    
        }
    
        protected function ApplyCommonColumnEditProperties(CustomEditColumn $column)
        {
            $column->SetDisplaySetToNullCheckBox(false);
            $column->SetDisplaySetToDefaultCheckBox(false);
            $column->SetVariableContainer($this->GetColumnVariableContainer());
        }
    
       static public function getNestedInsertHandlerName()
        {
            return __CLASS__ . '_form_insert';
        }
    
        public function GetGridInsertHandler()
        {
            return self::getNestedInsertHandlerName();
        }
    
        protected function doGetCustomTemplate($type, $part, $mode, &$result, &$params)
        {
    
        }
    
        protected function doGetCustomFormLayout($mode, FixedKeysArray $columns, FormLayout $layout)
        {
    
        }
    
        protected function doFileUpload($fieldName, $rowData, &$result, &$accept, $originalFileName, $originalFileExtension, $fileSize, $tempFileName)
        {
    
        }
    
        public function doCustomDefaultValues(&$values, &$handled) 
        {
    
        }
    
        protected function doBeforeInsertRecord($page, &$rowData, $tableName, &$cancel, &$message, &$messageDisplayTime)
        {
    
        }
    
        protected function doAfterInsertRecord($page, $rowData, $tableName, &$success, &$message, &$messageDisplayTime)
        {
    
        }
    
    }
    
    class scf_scaffolding_responsible_idNestedPage extends NestedFormPage
    {
        protected function DoBeforeCreate()
        {
            $this->dataset = new TableDataset(
                PgConnectionFactory::getInstance(),
                GetConnectionOptions(),
                '"x"."x_preposto"');
            $this->dataset->addFields(
                array(
                    new IntegerField('id', true, true, true),
                    new StringField('nome'),
                    new StringField('cognome'),
                    new StringField('contr_prefix')
                )
            );
        }
    
        protected function DoPrepare() {
    
        }
    
        protected function AddInsertColumns(Grid $grid)
        {
            //
            // Edit column for nome field
            //
            $editor = new TextEdit('nome_edit');
            $editColumn = new CustomEditColumn('Nome', 'nome', $editor, $this->dataset);
            $editColumn->SetAllowSetToNull(true);
            $this->ApplyCommonColumnEditProperties($editColumn);
            $grid->AddInsertColumn($editColumn);
            
            //
            // Edit column for cognome field
            //
            $editor = new TextEdit('cognome_edit');
            $editColumn = new CustomEditColumn('Cognome', 'cognome', $editor, $this->dataset);
            $editColumn->SetAllowSetToNull(true);
            $this->ApplyCommonColumnEditProperties($editColumn);
            $grid->AddInsertColumn($editColumn);
        }
    
        function GetCustomClientScript()
        {
            return ;
        }
        
        function GetOnPageLoadedClientScript()
        {
            return ;
        }
    
        protected function setClientSideEvents(Grid $grid) {
    
        }
    
        protected function ApplyCommonColumnEditProperties(CustomEditColumn $column)
        {
            $column->SetDisplaySetToNullCheckBox(false);
            $column->SetDisplaySetToDefaultCheckBox(false);
            $column->SetVariableContainer($this->GetColumnVariableContainer());
        }
    
       static public function getNestedInsertHandlerName()
        {
            return __CLASS__ . '_form_insert';
        }
    
        public function GetGridInsertHandler()
        {
            return self::getNestedInsertHandlerName();
        }
    
        protected function doGetCustomTemplate($type, $part, $mode, &$result, &$params)
        {
    
        }
    
        protected function doGetCustomFormLayout($mode, FixedKeysArray $columns, FormLayout $layout)
        {
    
        }
    
        protected function doFileUpload($fieldName, $rowData, &$result, &$accept, $originalFileName, $originalFileExtension, $fileSize, $tempFileName)
        {
    
        }
    
        public function doCustomDefaultValues(&$values, &$handled) 
        {
    
        }
    
        protected function doBeforeInsertRecord($page, &$rowData, $tableName, &$cancel, &$message, &$messageDisplayTime)
        {
            if(!is_null($_SESSION['company_data'])){
               $rowData['contr_prefix'] = $_SESSION["company_data"]["scaffolding_prefix"];                                     
            }
        }
    
        protected function doAfterInsertRecord($page, $rowData, $tableName, &$success, &$message, &$messageDisplayTime)
        {
    
        }
    
    }
    
    // OnBeforePageExecute event handler
    
    
    
    class scf_scaffoldingPage extends Page
    {
        protected function DoBeforeCreate()
        {
            $this->SetTitle('Registro ponteggi');
            $this->SetMenuLabel('Registro ponteggi');
    
            $this->dataset = new TableDataset(
                PgConnectionFactory::getInstance(),
                GetConnectionOptions(),
                '"scf"."scaffolding"');
            $this->dataset->addFields(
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
                    new StringField('temp_eq_section'),
                    new StringField('temp_eq_object_type'),
                    new StringField('temp_eq_fun_loc')
                )
            );
            $this->dataset->AddLookupField('maint_event', 'x.maintenance_events', new IntegerField('id'), new StringField('event_name', false, false, false, false, 'LA1', 'LT1'), 'LT1');
            $this->dataset->AddLookupField('trg_template_id', 'scf.scaffolding', new IntegerField('id'), new StringField('note', false, false, false, false, 'LA2', 'LT2'), 'LT2');
            $this->dataset->AddLookupField('supplier_prefix', 'x.contractor', new StringField('scaffolding_prefix'), new StringField('contractor', false, false, false, false, 'LA3', 'LT3'), 'LT3');
            $this->dataset->AddLookupField('grid_coords', 'x.grid', new StringField('full_coord'), new StringField('full_coord', false, false, false, false, 'LA4', 'LT4'), 'LT4');
            $this->dataset->AddLookupField('responsible_id', 'x.x_preposto', new IntegerField('id'), new StringField('cognome', false, false, false, false, 'LA5', 'LT5'), 'LT5');
            $this->dataset->AddCustomCondition(EnvVariablesUtils::EvaluateVariableTemplate($this->GetColumnVariableContainer(), '"scf"."scaffolding"."is_fixed_price" = false'));
        }
    
        protected function DoPrepare() {
            require_once 'validate_odl.php';
            
            if (isset($_SESSION["selected_event_id"])) {
                $selectedEventId = $_SESSION["selected_event_id"];
                $this->dataset->AddCustomCondition("scf.scaffolding.maint_event = $selectedEventId");
            }
            
            
            $user_role = end(explode('_', $_SESSION["role_to_set"]));
            
            /*===================================================
            COLUMN HIDING LOGIC BASED ON ROLE
            ===================================================*/
            $sql = "SELECT get_hidden_cols('".$user_role."', 'scaffolding');"; 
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
            $sql = "SELECT get_readonly_cols('".$user_role."', 'scaffolding');"; 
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
                    }
                }
            }
            
            /*===================================================
            COLUMN NO INSERT LOGIC BASED ON ROLE 
            ===================================================*/
            $sql = "SELECT get_noinsert_cols('".$user_role."', 'scaffolding');"; 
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
                new FilterColumn($this->dataset, 'maint_event', 'LA1', 'Evento di manutenzione'),
                new FilterColumn($this->dataset, 'eq_section', 'eq_section', 'Gruppo Impianti'),
                new FilterColumn($this->dataset, 'eq_object_type', 'eq_object_type', 'Impianti'),
                new FilterColumn($this->dataset, 'eq_fun_loc', 'eq_fun_loc', 'Sede tecnica'),
                new FilterColumn($this->dataset, 'id', 'id', 'ID'),
                new FilterColumn($this->dataset, 'suffix', 'suffix', 'Targa'),
                new FilterColumn($this->dataset, 'auto_tag', 'auto_tag', 'Targa'),
                new FilterColumn($this->dataset, 'scf_label', 'scf_label', 'Etichetta'),
                new FilterColumn($this->dataset, 'workorder_ponum', 'workorder_ponum', 'No. OdC'),
                new FilterColumn($this->dataset, 'pdl', 'pdl', 'Permeso di Lavoro'),
                new FilterColumn($this->dataset, 'spazio_conf', 'spazio_conf', 'Spazio Confinato'),
                new FilterColumn($this->dataset, 'int_bacino', 'int_bacino', 'Int. Bacino'),
                new FilterColumn($this->dataset, 'start_level', 'start_level', 'Altezza di inizio'),
                new FilterColumn($this->dataset, 'is_fixed_price', 'is_fixed_price', 'Ponteggio a corpo'),
                new FilterColumn($this->dataset, 'is_usable', 'is_usable', 'Agibile'),
                new FilterColumn($this->dataset, 'is_safe', 'is_safe', 'Controllo SGS'),
                new FilterColumn($this->dataset, 'is_mounted', 'is_mounted', 'Montato'),
                new FilterColumn($this->dataset, 'audit_state', 'audit_state', 'Stato Audit'),
                new FilterColumn($this->dataset, 'is_closed', 'is_closed', 'Stato contabile'),
                new FilterColumn($this->dataset, 'auto_work_mont', 'auto_work_mont', 'Volume montato'),
                new FilterColumn($this->dataset, 'auto_work_smont', 'auto_work_smont', 'Volume smontato'),
                new FilterColumn($this->dataset, 'trg_template_id', 'LA2', 'Crea da template'),
                new FilterColumn($this->dataset, 'geolocation', 'geolocation', 'Posizione'),
                new FilterColumn($this->dataset, 'supplier_prefix', 'LA3', 'Contrattista'),
                new FilterColumn($this->dataset, 'note', 'note', 'Note'),
                new FilterColumn($this->dataset, 'grid_coords', 'LA4', 'Coordinate'),
                new FilterColumn($this->dataset, 'responsible', 'responsible', 'Preposto'),
                new FilterColumn($this->dataset, 'responsible_id', 'LA5', 'Preposto'),
                new FilterColumn($this->dataset, 'temp_eq_section', 'temp_eq_section', 'Temp Eq Section'),
                new FilterColumn($this->dataset, 'temp_eq_object_type', 'temp_eq_object_type', 'Temp Eq Object Type'),
                new FilterColumn($this->dataset, 'temp_eq_fun_loc', 'temp_eq_fun_loc', 'Temp Eq Fun Loc')
            );
        }
    
        protected function setupQuickFilter(QuickFilter $quickFilter, FixedKeysArray $columns)
        {
            $quickFilter
                ->addColumn($columns['eq_section'])
                ->addColumn($columns['eq_object_type'])
                ->addColumn($columns['eq_fun_loc'])
                ->addColumn($columns['id'])
                ->addColumn($columns['auto_tag'])
                ->addColumn($columns['scf_label'])
                ->addColumn($columns['workorder_ponum'])
                ->addColumn($columns['pdl'])
                ->addColumn($columns['spazio_conf'])
                ->addColumn($columns['int_bacino'])
                ->addColumn($columns['is_usable'])
                ->addColumn($columns['is_safe'])
                ->addColumn($columns['is_mounted'])
                ->addColumn($columns['audit_state'])
                ->addColumn($columns['is_closed'])
                ->addColumn($columns['geolocation'])
                ->addColumn($columns['supplier_prefix'])
                ->addColumn($columns['note'])
                ->addColumn($columns['responsible_id']);
        }
    
        protected function setupColumnFilter(ColumnFilter $columnFilter)
        {
            $columnFilter
                ->setOptionsFor('eq_fun_loc')
                ->setOptionsFor('workorder_ponum')
                ->setOptionsFor('spazio_conf')
                ->setOptionsFor('int_bacino')
                ->setOptionsFor('is_usable')
                ->setOptionsFor('is_safe')
                ->setOptionsFor('is_mounted')
                ->setOptionsFor('audit_state')
                ->setOptionsFor('is_closed')
                ->setOptionsFor('supplier_prefix')
                ->setOptionsFor('responsible_id');
        }
    
        protected function setupFilterBuilder(FilterBuilder $filterBuilder, FixedKeysArray $columns)
        {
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
            
            $main_editor = new ComboBox('eq_object_type_edit', $this->GetLocalizerCaptions()->GetMessageString('PleaseSelect'));
            $main_editor->SetAllowNullValue(false);
            
            $multi_value_select_editor = new MultiValueSelect('eq_object_type');
            $multi_value_select_editor->setChoices($main_editor->getChoices());
            
            $text_editor = new TextEdit('eq_object_type');
            
            $filterBuilder->addColumn(
                $columns['eq_object_type'],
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
            
            $main_editor = new ComboBox('eq_fun_loc_edit', $this->GetLocalizerCaptions()->GetMessageString('PleaseSelect'));
            $main_editor->SetAllowNullValue(false);
            
            $multi_value_select_editor = new MultiValueSelect('eq_fun_loc');
            $multi_value_select_editor->setChoices($main_editor->getChoices());
            
            $text_editor = new TextEdit('eq_fun_loc');
            
            $filterBuilder->addColumn(
                $columns['eq_fun_loc'],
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
            
            $main_editor = new TextEdit('auto_tag_edit');
            $main_editor->SetMaxLength(16);
            
            $filterBuilder->addColumn(
                $columns['auto_tag'],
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
            
            $main_editor = new TextEdit('scf_label_edit');
            
            $filterBuilder->addColumn(
                $columns['scf_label'],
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
            
            $main_editor = new TextEdit('workorder_ponum_edit');
            
            $filterBuilder->addColumn(
                $columns['workorder_ponum'],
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
            
            $main_editor = new ComboBox('spazio_conf');
            $main_editor->SetAllowNullValue(false);
            $main_editor->addChoice(true, $this->GetLocalizerCaptions()->GetMessageString('True'));
            $main_editor->addChoice(false, $this->GetLocalizerCaptions()->GetMessageString('False'));
            
            $filterBuilder->addColumn(
                $columns['spazio_conf'],
                array(
                    FilterConditionOperator::EQUALS => $main_editor,
                    FilterConditionOperator::DOES_NOT_EQUAL => $main_editor,
                    FilterConditionOperator::IS_BLANK => null,
                    FilterConditionOperator::IS_NOT_BLANK => null
                )
            );
            
            $main_editor = new ComboBox('int_bacino');
            $main_editor->SetAllowNullValue(false);
            $main_editor->addChoice(true, $this->GetLocalizerCaptions()->GetMessageString('True'));
            $main_editor->addChoice(false, $this->GetLocalizerCaptions()->GetMessageString('False'));
            
            $filterBuilder->addColumn(
                $columns['int_bacino'],
                array(
                    FilterConditionOperator::EQUALS => $main_editor,
                    FilterConditionOperator::DOES_NOT_EQUAL => $main_editor,
                    FilterConditionOperator::IS_BLANK => null,
                    FilterConditionOperator::IS_NOT_BLANK => null
                )
            );
            
            $main_editor = new ComboBox('is_usable');
            $main_editor->SetAllowNullValue(false);
            $main_editor->addChoice(true, $this->GetLocalizerCaptions()->GetMessageString('True'));
            $main_editor->addChoice(false, $this->GetLocalizerCaptions()->GetMessageString('False'));
            
            $filterBuilder->addColumn(
                $columns['is_usable'],
                array(
                    FilterConditionOperator::EQUALS => $main_editor,
                    FilterConditionOperator::DOES_NOT_EQUAL => $main_editor,
                    FilterConditionOperator::IS_BLANK => null,
                    FilterConditionOperator::IS_NOT_BLANK => null
                )
            );
            
            $main_editor = new ComboBox('is_safe');
            $main_editor->SetAllowNullValue(false);
            $main_editor->addChoice(true, $this->GetLocalizerCaptions()->GetMessageString('True'));
            $main_editor->addChoice(false, $this->GetLocalizerCaptions()->GetMessageString('False'));
            
            $filterBuilder->addColumn(
                $columns['is_safe'],
                array(
                    FilterConditionOperator::EQUALS => $main_editor,
                    FilterConditionOperator::DOES_NOT_EQUAL => $main_editor,
                    FilterConditionOperator::IS_BLANK => null,
                    FilterConditionOperator::IS_NOT_BLANK => null
                )
            );
            
            $main_editor = new ComboBox('is_mounted');
            $main_editor->SetAllowNullValue(false);
            $main_editor->addChoice(true, $this->GetLocalizerCaptions()->GetMessageString('True'));
            $main_editor->addChoice(false, $this->GetLocalizerCaptions()->GetMessageString('False'));
            
            $filterBuilder->addColumn(
                $columns['is_mounted'],
                array(
                    FilterConditionOperator::EQUALS => $main_editor,
                    FilterConditionOperator::DOES_NOT_EQUAL => $main_editor,
                    FilterConditionOperator::IS_BLANK => null,
                    FilterConditionOperator::IS_NOT_BLANK => null
                )
            );
            
            $main_editor = new ComboBox('audit_state_edit', $this->GetLocalizerCaptions()->GetMessageString('PleaseSelect'));
            $main_editor->addChoice('NA', 'NA');
            $main_editor->addChoice('NO', 'NO');
            $main_editor->addChoice('YES', 'YES');
            $main_editor->SetAllowNullValue(false);
            
            $multi_value_select_editor = new MultiValueSelect('audit_state');
            $multi_value_select_editor->setChoices($main_editor->getChoices());
            
            $text_editor = new TextEdit('audit_state');
            
            $filterBuilder->addColumn(
                $columns['audit_state'],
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
            
            $main_editor = new ComboBox('is_closed');
            $main_editor->SetAllowNullValue(false);
            $main_editor->addChoice(true, $this->GetLocalizerCaptions()->GetMessageString('True'));
            $main_editor->addChoice(false, $this->GetLocalizerCaptions()->GetMessageString('False'));
            
            $filterBuilder->addColumn(
                $columns['is_closed'],
                array(
                    FilterConditionOperator::EQUALS => $main_editor,
                    FilterConditionOperator::DOES_NOT_EQUAL => $main_editor,
                    FilterConditionOperator::IS_BLANK => null,
                    FilterConditionOperator::IS_NOT_BLANK => null
                )
            );
            
            $main_editor = new TextEdit('auto_work_mont_edit');
            
            $filterBuilder->addColumn(
                $columns['auto_work_mont'],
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
            
            $main_editor = new TextEdit('auto_work_smont_edit');
            
            $filterBuilder->addColumn(
                $columns['auto_work_smont'],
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
            
            $main_editor = new TextEdit('geolocation_edit');
            
            $filterBuilder->addColumn(
                $columns['geolocation'],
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
            
            $main_editor = new DynamicCombobox('supplier_prefix_edit', $this->CreateLinkBuilder());
            $main_editor->setAllowClear(true);
            $main_editor->setMinimumInputLength(0);
            $main_editor->SetAllowNullValue(false);
            $main_editor->SetHandlerName('filter_builder_scf_scaffolding_supplier_prefix_search');
            
            $multi_value_select_editor = new RemoteMultiValueSelect('supplier_prefix', $this->CreateLinkBuilder());
            $multi_value_select_editor->SetHandlerName('filter_builder_scf_scaffolding_supplier_prefix_search');
            
            $filterBuilder->addColumn(
                $columns['supplier_prefix'],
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
            
            $main_editor = new DynamicCombobox('responsible_id_edit', $this->CreateLinkBuilder());
            $main_editor->setAllowClear(true);
            $main_editor->setMinimumInputLength(0);
            $main_editor->setFormatSelection('return item.formatted_value;');
            $main_editor->setFormatResult('return item.formatted_value;');
            $main_editor->SetAllowNullValue(false);
            $main_editor->SetHandlerName('filter_builder_scf_scaffolding_responsible_id_search');
            
            $multi_value_select_editor = new RemoteMultiValueSelect('responsible_id', $this->CreateLinkBuilder());
            $multi_value_select_editor->SetHandlerName('filter_builder_scf_scaffolding_responsible_id_search');
            
            $text_editor = new TextEdit('responsible_id');
            
            $filterBuilder->addColumn(
                $columns['responsible_id'],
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
        }
    
        protected function AddOperationsColumns(Grid $grid)
        {
            $actions = $grid->getActions();
            $actions->setCaption($this->GetLocalizerCaptions()->GetMessageString('Actions'));
            $actions->setPosition(ActionList::POSITION_LEFT);
            
            if ($this->GetSecurityInfo()->HasViewGrant())
            {
                $operation = new LinkOperation($this->GetLocalizerCaptions()->GetMessageString('View'), OPERATION_VIEW, $this->dataset, $grid);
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
        }
    
        protected function AddFieldColumns(Grid $grid, $withDetails = true)
        {
            if (GetCurrentUserPermissionsForPage('scf.scaffolding.scf.scaffolding_state')->HasViewGrant() && $withDetails)
            {
            //
            // View column for scf_scaffolding_scf_scaffolding_state detail
            //
            $column = new DetailColumn(array('id'), 'scf.scaffolding.scf.scaffolding_state', 'scf_scaffolding_scf_scaffolding_state_handler', $this->dataset, 'Stato');
            $column->setMinimalVisibility(ColumnVisibility::PHONE);
            $grid->AddViewColumn($column);
            }
            
            if (GetCurrentUserPermissionsForPage('scf.scaffolding.scf.scf_documents')->HasViewGrant() && $withDetails)
            {
            //
            // View column for scf_scaffolding_scf_scf_documents detail
            //
            $column = new DetailColumn(array('id'), 'scf.scaffolding.scf.scf_documents', 'scf_scaffolding_scf_scf_documents_handler', $this->dataset, 'Allegati');
            $column->setMinimalVisibility(ColumnVisibility::PHONE);
            $grid->AddViewColumn($column);
            }
            
            if (GetCurrentUserPermissionsForPage('scf.scaffolding.tr.scf_state_pricelist')->HasViewGrant() && $withDetails)
            {
            //
            // View column for scf_scaffolding_tr_scf_state_pricelist detail
            //
            $column = new DetailColumn(array('id'), 'scf.scaffolding.tr.scf_state_pricelist', 'scf_scaffolding_tr_scf_state_pricelist_handler', $this->dataset, 'Contabilità');
            $column->setMinimalVisibility(ColumnVisibility::PHONE);
            $grid->AddViewColumn($column);
            }

            //
            // View column for id field
            //
            $column = new NumberViewColumn('id', 'id', 'ID', $this->dataset);
            $column->SetOrderable(true);
            $column->setNumberAfterDecimal(0);
            $column->setThousandsSeparator('');
            $column->setDecimalSeparator('.');
            $column->setMinimalVisibility(ColumnVisibility::PHONE);
            $grid->AddViewColumn($column);
            //
            // View column for eq_section field
            //
            $column = new TextViewColumn('eq_section', 'eq_section', 'Gruppo Impianti', $this->dataset);
            $column->SetOrderable(true);
            $column->setMinimalVisibility(ColumnVisibility::PHONE);
            $grid->AddViewColumn($column);
            //
            // View column for eq_fun_loc field
            //
            $column = new TextViewColumn('eq_fun_loc', 'eq_fun_loc', 'Sede tecnica', $this->dataset);
            $column->SetOrderable(true);
            $column->setMinimalVisibility(ColumnVisibility::PHONE);
            $grid->AddViewColumn($column);
            //
            // View column for auto_tag field
            //
            $column = new TextViewColumn('auto_tag', 'auto_tag', 'Targa', $this->dataset);
            $column->SetOrderable(true);
            $column->setMinimalVisibility(ColumnVisibility::PHONE);
            $grid->AddViewColumn($column);
            //
            // View column for scf_label field
            //
            $column = new TextViewColumn('scf_label', 'scf_label', 'Etichetta', $this->dataset);
            $column->SetOrderable(true);
            $column->setMinimalVisibility(ColumnVisibility::PHONE);
            $grid->AddViewColumn($column);
            //
            // View column for workorder_ponum field
            //
            $column = new NumberViewColumn('workorder_ponum', 'workorder_ponum', 'No. OdC', $this->dataset);
            $column->SetOrderable(true);
            $column->SetMaxLength(75);
            $column->setNumberAfterDecimal(2);
            $column->setThousandsSeparator(',');
            $column->setDecimalSeparator('.');
            $column->setMinimalVisibility(ColumnVisibility::PHONE);
            $grid->AddViewColumn($column);
            //
            // View column for pdl field
            //
            $column = new TextViewColumn('pdl', 'pdl', 'Permeso di Lavoro', $this->dataset);
            $column->SetOrderable(true);
            $column->setMinimalVisibility(ColumnVisibility::PHONE);
            $grid->AddViewColumn($column);
            //
            // View column for spazio_conf field
            //
            $column = new CheckboxViewColumn('spazio_conf', 'spazio_conf', 'Spazio Confinato', $this->dataset);
            $column->SetOrderable(true);
            $column->setDisplayValues('<span class="pg-row-checkbox checked"></span>', '<span class="pg-row-checkbox"></span>');
            $column->setMinimalVisibility(ColumnVisibility::PHONE);
            $grid->AddViewColumn($column);
            //
            // View column for int_bacino field
            //
            $column = new CheckboxViewColumn('int_bacino', 'int_bacino', 'Int. Bacino', $this->dataset);
            $column->SetOrderable(true);
            $column->setDisplayValues('<span class="pg-row-checkbox checked"></span>', '<span class="pg-row-checkbox"></span>');
            $column->setMinimalVisibility(ColumnVisibility::PHONE);
            $grid->AddViewColumn($column);
            //
            // View column for is_usable field
            //
            $column = new CheckboxViewColumn('is_usable', 'is_usable', 'Agibile', $this->dataset);
            $column->SetOrderable(true);
            $column->setDisplayValues('<span class="pg-row-checkbox checked"></span>', '<span class="pg-row-checkbox"></span>');
            $column->setMinimalVisibility(ColumnVisibility::PHONE);
            $grid->AddViewColumn($column);
            //
            // View column for is_safe field
            //
            $column = new TextViewColumn('is_safe', 'is_safe', 'Controllo SGS', $this->dataset);
            $column->SetOrderable(true);
            $column->setMinimalVisibility(ColumnVisibility::PHONE);
            $grid->AddViewColumn($column);
            //
            // View column for is_mounted field
            //
            $column = new CheckboxViewColumn('is_mounted', 'is_mounted', 'Montato', $this->dataset);
            $column->SetOrderable(true);
            $column->setDisplayValues('<span class="pg-row-checkbox checked"></span>', '<span class="pg-row-checkbox"></span>');
            $column->setMinimalVisibility(ColumnVisibility::PHONE);
            $grid->AddViewColumn($column);
            //
            // View column for audit_state field
            //
            $column = new TextViewColumn('audit_state', 'audit_state', 'Stato Audit', $this->dataset);
            $column->SetOrderable(true);
            $column->setMinimalVisibility(ColumnVisibility::PHONE);
            $grid->AddViewColumn($column);
            //
            // View column for is_closed field
            //
            $column = new CheckboxViewColumn('is_closed', 'is_closed', 'Stato contabile', $this->dataset);
            $column->SetOrderable(true);
            $column->setDisplayValues('Chiuso', 'Aperto');
            $column->setMinimalVisibility(ColumnVisibility::PHONE);
            $grid->AddViewColumn($column);
            //
            // View column for auto_work_mont field
            //
            $column = new NumberViewColumn('auto_work_mont', 'auto_work_mont', 'Volume montato', $this->dataset);
            $column->SetOrderable(true);
            $column->setNumberAfterDecimal(2);
            $column->setThousandsSeparator(',');
            $column->setDecimalSeparator('.');
            $column->setMinimalVisibility(ColumnVisibility::PHONE);
            $grid->AddViewColumn($column);
            //
            // View column for auto_work_smont field
            //
            $column = new NumberViewColumn('auto_work_smont', 'auto_work_smont', 'Volume smontato', $this->dataset);
            $column->SetOrderable(true);
            $column->setNumberAfterDecimal(2);
            $column->setThousandsSeparator(',');
            $column->setDecimalSeparator('.');
            $column->setMinimalVisibility(ColumnVisibility::PHONE);
            $grid->AddViewColumn($column);
            //
            // View column for contractor field
            //
            $column = new TextViewColumn('supplier_prefix', 'LA3', 'Contrattista', $this->dataset);
            $column->SetOrderable(true);
            $column->setMinimalVisibility(ColumnVisibility::PHONE);
            $grid->AddViewColumn($column);
            //
            // View column for note field
            //
            $column = new TextViewColumn('note', 'note', 'Note', $this->dataset);
            $column->SetOrderable(true);
            $column->setMinimalVisibility(ColumnVisibility::PHONE);
            $grid->AddViewColumn($column);
            //
            // View column for cognome field
            //
            $column = new TextViewColumn('responsible_id', 'LA5', 'Preposto', $this->dataset);
            $column->SetOrderable(true);
            $column->setMinimalVisibility(ColumnVisibility::PHONE);
            $grid->AddViewColumn($column);
        }
    
        protected function AddSingleRecordViewColumns(Grid $grid)
        {
            //
            // View column for eq_section field
            //
            $column = new TextViewColumn('eq_section', 'eq_section', 'Gruppo Impianti', $this->dataset);
            $column->SetOrderable(true);
            $grid->AddSingleRecordViewColumn($column);
            
            //
            // View column for eq_fun_loc field
            //
            $column = new TextViewColumn('eq_fun_loc', 'eq_fun_loc', 'Sede tecnica', $this->dataset);
            $column->SetOrderable(true);
            $grid->AddSingleRecordViewColumn($column);
            
            //
            // View column for id field
            //
            $column = new ToggleViewColumn('id', 'id', 'Id', $this->dataset, 'Yes', 'No', false, 'id_edit');
            $column->SetOrderable(true);
            $grid->AddSingleRecordViewColumn($column);
            
            //
            // View column for auto_tag field
            //
            $column = new TextViewColumn('auto_tag', 'auto_tag', 'Targa', $this->dataset);
            $column->SetOrderable(true);
            $grid->AddSingleRecordViewColumn($column);
            
            //
            // View column for scf_label field
            //
            $column = new TextViewColumn('scf_label', 'scf_label', 'Etichetta', $this->dataset);
            $column->SetOrderable(true);
            $grid->AddSingleRecordViewColumn($column);
            
            //
            // View column for workorder_ponum field
            //
            $column = new NumberViewColumn('workorder_ponum', 'workorder_ponum', 'No. OdC', $this->dataset);
            $column->SetOrderable(true);
            $column->SetMaxLength(75);
            $column->setNumberAfterDecimal(2);
            $column->setThousandsSeparator(',');
            $column->setDecimalSeparator('.');
            $grid->AddSingleRecordViewColumn($column);
            
            //
            // View column for pdl field
            //
            $column = new TextViewColumn('pdl', 'pdl', 'Permeso di Lavoro', $this->dataset);
            $column->SetOrderable(true);
            $grid->AddSingleRecordViewColumn($column);
            
            //
            // View column for spazio_conf field
            //
            $column = new CheckboxViewColumn('spazio_conf', 'spazio_conf', 'Spazio Confinato', $this->dataset);
            $column->SetOrderable(true);
            $column->setDisplayValues('<span class="pg-row-checkbox checked"></span>', '<span class="pg-row-checkbox"></span>');
            $grid->AddSingleRecordViewColumn($column);
            
            //
            // View column for int_bacino field
            //
            $column = new CheckboxViewColumn('int_bacino', 'int_bacino', 'Int. Bacino', $this->dataset);
            $column->SetOrderable(true);
            $column->setDisplayValues('<span class="pg-row-checkbox checked"></span>', '<span class="pg-row-checkbox"></span>');
            $grid->AddSingleRecordViewColumn($column);
            
            //
            // View column for is_usable field
            //
            $column = new CheckboxViewColumn('is_usable', 'is_usable', 'Agibile', $this->dataset);
            $column->SetOrderable(true);
            $column->setDisplayValues('<span class="pg-row-checkbox checked"></span>', '<span class="pg-row-checkbox"></span>');
            $grid->AddSingleRecordViewColumn($column);
            
            //
            // View column for is_safe field
            //
            $column = new TextViewColumn('is_safe', 'is_safe', 'Controllo SGS', $this->dataset);
            $column->SetOrderable(true);
            $grid->AddSingleRecordViewColumn($column);
            
            //
            // View column for is_mounted field
            //
            $column = new CheckboxViewColumn('is_mounted', 'is_mounted', 'Montato', $this->dataset);
            $column->SetOrderable(true);
            $column->setDisplayValues('<span class="pg-row-checkbox checked"></span>', '<span class="pg-row-checkbox"></span>');
            $grid->AddSingleRecordViewColumn($column);
            
            //
            // View column for audit_state field
            //
            $column = new TextViewColumn('audit_state', 'audit_state', 'Stato Audit', $this->dataset);
            $column->SetOrderable(true);
            $grid->AddSingleRecordViewColumn($column);
            
            //
            // View column for is_closed field
            //
            $column = new CheckboxViewColumn('is_closed', 'is_closed', 'Stato contabile', $this->dataset);
            $column->SetOrderable(true);
            $column->setDisplayValues('Chiuso', 'Aperto');
            $grid->AddSingleRecordViewColumn($column);
            
            //
            // View column for auto_work_mont field
            //
            $column = new NumberViewColumn('auto_work_mont', 'auto_work_mont', 'Volume montato', $this->dataset);
            $column->SetOrderable(true);
            $column->setNumberAfterDecimal(2);
            $column->setThousandsSeparator(',');
            $column->setDecimalSeparator('.');
            $grid->AddSingleRecordViewColumn($column);
            
            //
            // View column for auto_work_smont field
            //
            $column = new NumberViewColumn('auto_work_smont', 'auto_work_smont', 'Volume smontato', $this->dataset);
            $column->SetOrderable(true);
            $column->setNumberAfterDecimal(2);
            $column->setThousandsSeparator(',');
            $column->setDecimalSeparator('.');
            $grid->AddSingleRecordViewColumn($column);
            
            //
            // View column for contractor field
            //
            $column = new TextViewColumn('supplier_prefix', 'LA3', 'Contrattista', $this->dataset);
            $column->SetOrderable(true);
            $grid->AddSingleRecordViewColumn($column);
            
            //
            // View column for note field
            //
            $column = new TextViewColumn('note', 'note', 'Note', $this->dataset);
            $column->SetOrderable(true);
            $grid->AddSingleRecordViewColumn($column);
            
            //
            // View column for cognome field
            //
            $column = new TextViewColumn('responsible_id', 'LA5', 'Preposto', $this->dataset);
            $column->SetOrderable(true);
            $grid->AddSingleRecordViewColumn($column);
        }
    
        protected function AddEditColumns(Grid $grid)
        {
            //
            // Edit column for maint_event field
            //
            $editor = new DynamicCombobox('maint_event_edit', $this->CreateLinkBuilder());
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
            $editColumn = new DynamicLookupEditColumn('Evento di manutenzione', 'maint_event', 'LA1', 'edit_scf_scaffolding_maint_event_search', $editor, $this->dataset, $lookupDataset, 'id', 'event_name', '');
            $editColumn->setNestedInsertFormLink(
                $this->GetHandlerLink(scf_scaffolding_maint_eventNestedPage::getNestedInsertHandlerName())
            );
            $editColumn->SetAllowSetToNull(true);
            $editColumn->setAllowListCellEdit(false);
            $editColumn->setAllowSingleViewCellEdit(false);
            $this->ApplyCommonColumnEditProperties($editColumn);
            $grid->AddEditColumn($editColumn);
            
            //
            // Edit column for eq_section field
            //
            $editor = new ComboBox('eq_section_edit', $this->GetLocalizerCaptions()->GetMessageString('PleaseSelect'));
            $editColumn = new CustomEditColumn('Gruppo Impianti', 'eq_section', $editor, $this->dataset);
            $validator = new RequiredValidator(StringUtils::Format($this->GetLocalizerCaptions()->GetMessageString('RequiredValidationMessage'), $editColumn->GetCaption()));
            $editor->GetValidatorCollection()->AddValidator($validator);
            $editColumn->setAllowListCellEdit(false);
            $editColumn->setAllowSingleViewCellEdit(false);
            $this->ApplyCommonColumnEditProperties($editColumn);
            $grid->AddEditColumn($editColumn);
            
            //
            // Edit column for eq_object_type field
            //
            $editor = new ComboBox('eq_object_type_edit', $this->GetLocalizerCaptions()->GetMessageString('PleaseSelect'));
            $editColumn = new CustomEditColumn('Impianti', 'eq_object_type', $editor, $this->dataset);
            $editColumn->SetAllowSetToNull(true);
            $editColumn->setAllowListCellEdit(false);
            $editColumn->setAllowSingleViewCellEdit(false);
            $this->ApplyCommonColumnEditProperties($editColumn);
            $grid->AddEditColumn($editColumn);
            
            //
            // Edit column for eq_fun_loc field
            //
            $editor = new ComboBox('eq_fun_loc_edit', $this->GetLocalizerCaptions()->GetMessageString('PleaseSelect'));
            $editColumn = new CustomEditColumn('Sede tecnica', 'eq_fun_loc', $editor, $this->dataset);
            $editColumn->SetAllowSetToNull(true);
            $editColumn->setAllowListCellEdit(false);
            $editColumn->setAllowSingleViewCellEdit(false);
            $this->ApplyCommonColumnEditProperties($editColumn);
            $grid->AddEditColumn($editColumn);
            
            //
            // Edit column for id field
            //
            $editor = new TextEdit('id_edit');
            $editColumn = new CustomEditColumn('Id', 'id', $editor, $this->dataset);
            $editColumn->SetReadOnly(true);
            $editColumn->setVisible(false);
            $validator = new RequiredValidator(StringUtils::Format($this->GetLocalizerCaptions()->GetMessageString('RequiredValidationMessage'), $editColumn->GetCaption()));
            $editor->GetValidatorCollection()->AddValidator($validator);
            $editColumn->setAllowListCellEdit(false);
            $editColumn->setAllowSingleViewCellEdit(false);
            $this->ApplyCommonColumnEditProperties($editColumn);
            $grid->AddEditColumn($editColumn);
            
            //
            // Edit column for suffix field
            //
            $editor = new TextEdit('suffix_edit');
            $editor->SetMaxLength(3);
            $editColumn = new CustomEditColumn('Targa', 'suffix', $editor, $this->dataset);
            $editColumn->SetAllowSetToNull(true);
            $editColumn->setAllowListCellEdit(false);
            $editColumn->setAllowSingleViewCellEdit(false);
            $this->ApplyCommonColumnEditProperties($editColumn);
            $grid->AddEditColumn($editColumn);
            
            //
            // Edit column for scf_label field
            //
            $editor = new TextEdit('scf_label_edit');
            $editColumn = new CustomEditColumn('Etichetta', 'scf_label', $editor, $this->dataset);
            $editColumn->SetAllowSetToNull(true);
            $editColumn->setAllowListCellEdit(false);
            $editColumn->setAllowSingleViewCellEdit(false);
            $this->ApplyCommonColumnEditProperties($editColumn);
            $grid->AddEditColumn($editColumn);
            
            //
            // Edit column for workorder_ponum field
            //
            $editor = new TextEdit('workorder_ponum_edit');
            $editColumn = new CustomEditColumn('No. OdC', 'workorder_ponum', $editor, $this->dataset);
            $editColumn->SetAllowSetToNull(true);
            $editColumn->setAllowListCellEdit(false);
            $editColumn->setAllowSingleViewCellEdit(false);
            $this->ApplyCommonColumnEditProperties($editColumn);
            $grid->AddEditColumn($editColumn);
            
            //
            // Edit column for pdl field
            //
            $editor = new TextEdit('pdl_edit');
            $editColumn = new CustomEditColumn('Permeso di Lavoro', 'pdl', $editor, $this->dataset);
            $editColumn->SetAllowSetToNull(true);
            $editColumn->setAllowListCellEdit(false);
            $editColumn->setAllowSingleViewCellEdit(false);
            $this->ApplyCommonColumnEditProperties($editColumn);
            $grid->AddEditColumn($editColumn);
            
            //
            // Edit column for spazio_conf field
            //
            $editor = new CheckBox('spazio_conf_edit');
            $editColumn = new CustomEditColumn('Spazio Confinato', 'spazio_conf', $editor, $this->dataset);
            $editColumn->SetAllowSetToNull(true);
            $editColumn->setAllowListCellEdit(false);
            $editColumn->setAllowSingleViewCellEdit(false);
            $this->ApplyCommonColumnEditProperties($editColumn);
            $grid->AddEditColumn($editColumn);
            
            //
            // Edit column for int_bacino field
            //
            $editor = new CheckBox('int_bacino_edit');
            $editColumn = new CustomEditColumn('Int. Bacino', 'int_bacino', $editor, $this->dataset);
            $editColumn->SetAllowSetToNull(true);
            $editColumn->setAllowListCellEdit(false);
            $editColumn->setAllowSingleViewCellEdit(false);
            $this->ApplyCommonColumnEditProperties($editColumn);
            $grid->AddEditColumn($editColumn);
            
            //
            // Edit column for geolocation field
            //
            $editor = new TextEdit('geolocation_edit');
            $editColumn = new CustomEditColumn('Posizione', 'geolocation', $editor, $this->dataset);
            $editColumn->SetAllowSetToNull(true);
            $editColumn->setAllowListCellEdit(false);
            $editColumn->setAllowSingleViewCellEdit(false);
            $this->ApplyCommonColumnEditProperties($editColumn);
            $grid->AddEditColumn($editColumn);
            
            //
            // Edit column for supplier_prefix field
            //
            $editor = new DynamicCombobox('supplier_prefix_edit', $this->CreateLinkBuilder());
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
            $editColumn = new DynamicLookupEditColumn('Contrattista', 'supplier_prefix', 'LA3', '_scf_scaffolding_supplier_prefix_search', $editor, $this->dataset, $lookupDataset, 'scaffolding_prefix', 'contractor', '');
            $editColumn->SetAllowSetToNull(true);
            $editColumn->setAllowListCellEdit(false);
            $editColumn->setAllowSingleViewCellEdit(false);
            $this->ApplyCommonColumnEditProperties($editColumn);
            $grid->AddEditColumn($editColumn);
            
            //
            // Edit column for note field
            //
            $editor = new TextEdit('note_edit');
            $editColumn = new CustomEditColumn('Note', 'note', $editor, $this->dataset);
            $editColumn->SetAllowSetToNull(true);
            $editColumn->setAllowListCellEdit(false);
            $editColumn->setAllowSingleViewCellEdit(false);
            $this->ApplyCommonColumnEditProperties($editColumn);
            $grid->AddEditColumn($editColumn);
            
            //
            // Edit column for responsible_id field
            //
            $editor = new DynamicCombobox('responsible_id_edit', $this->CreateLinkBuilder());
            $editor->setAllowClear(true);
            $editor->setMinimumInputLength(0);
            $editor->setFormatSelection('return item.formatted_value;');
            $editor->setFormatResult('return item.formatted_value;');
            $lookupDataset = new TableDataset(
                PgConnectionFactory::getInstance(),
                GetConnectionOptions(),
                '"x"."x_preposto"');
            $lookupDataset->addFields(
                array(
                    new IntegerField('id', true, true, true),
                    new StringField('nome'),
                    new StringField('cognome'),
                    new StringField('contr_prefix')
                )
            );
            $lookupDataset->setOrderByField('cognome', 'ASC');
            $editColumn = new DynamicLookupEditColumn('Preposto', 'responsible_id', 'LA5', '_scf_scaffolding_responsible_id_search', $editor, $this->dataset, $lookupDataset, 'id', 'cognome', '%nome% %cognome%');
            $editColumn->setNestedInsertFormLink(
                $this->GetHandlerLink(scf_scaffolding_responsible_idNestedPage::getNestedInsertHandlerName())
            );
            $editColumn->SetAllowSetToNull(true);
            $editColumn->setAllowListCellEdit(false);
            $editColumn->setAllowSingleViewCellEdit(false);
            $this->ApplyCommonColumnEditProperties($editColumn);
            $grid->AddEditColumn($editColumn);
            
            //
            // Edit column for temp_eq_section field
            //
            $editor = new TextEdit('temp_eq_section_edit');
            $editColumn = new CustomEditColumn('Temp Eq Section', 'temp_eq_section', $editor, $this->dataset);
            $editColumn->setVisible(false);
            $editColumn->SetAllowSetToNull(true);
            $editColumn->setAllowListCellEdit(false);
            $editColumn->setAllowSingleViewCellEdit(false);
            $this->ApplyCommonColumnEditProperties($editColumn);
            $grid->AddEditColumn($editColumn);
            
            //
            // Edit column for temp_eq_object_type field
            //
            $editor = new TextEdit('temp_eq_object_type_edit');
            $editColumn = new CustomEditColumn('Temp Eq Object Type', 'temp_eq_object_type', $editor, $this->dataset);
            $editColumn->setVisible(false);
            $editColumn->SetAllowSetToNull(true);
            $editColumn->setAllowListCellEdit(false);
            $editColumn->setAllowSingleViewCellEdit(false);
            $this->ApplyCommonColumnEditProperties($editColumn);
            $grid->AddEditColumn($editColumn);
            
            //
            // Edit column for temp_eq_fun_loc field
            //
            $editor = new TextEdit('temp_eq_fun_loc_edit');
            $editColumn = new CustomEditColumn('Temp Eq Fun Loc', 'temp_eq_fun_loc', $editor, $this->dataset);
            $editColumn->setVisible(false);
            $editColumn->SetAllowSetToNull(true);
            $editColumn->setAllowListCellEdit(false);
            $editColumn->setAllowSingleViewCellEdit(false);
            $this->ApplyCommonColumnEditProperties($editColumn);
            $grid->AddEditColumn($editColumn);
        }
    
        protected function AddMultiEditColumns(Grid $grid)
        {
            //
            // Edit column for maint_event field
            //
            $editor = new DynamicCombobox('maint_event_edit', $this->CreateLinkBuilder());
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
            $editColumn = new DynamicLookupEditColumn('Evento di manutenzione', 'maint_event', 'LA1', 'multi_edit_scf_scaffolding_maint_event_search', $editor, $this->dataset, $lookupDataset, 'id', 'event_name', '');
            $editColumn->setNestedInsertFormLink(
                $this->GetHandlerLink(scf_scaffolding_maint_eventNestedPage::getNestedInsertHandlerName())
            );
            $editColumn->SetAllowSetToNull(true);
            $this->ApplyCommonColumnEditProperties($editColumn);
            $grid->AddMultiEditColumn($editColumn);
            
            //
            // Edit column for id field
            //
            $editor = new TextEdit('id_edit');
            $editColumn = new CustomEditColumn('Id', 'id', $editor, $this->dataset);
            $editColumn->SetReadOnly(true);
            $editColumn->setVisible(false);
            $validator = new RequiredValidator(StringUtils::Format($this->GetLocalizerCaptions()->GetMessageString('RequiredValidationMessage'), $editColumn->GetCaption()));
            $editor->GetValidatorCollection()->AddValidator($validator);
            $this->ApplyCommonColumnEditProperties($editColumn);
            $grid->AddMultiEditColumn($editColumn);
            
            //
            // Edit column for scf_label field
            //
            $editor = new TextEdit('scf_label_edit');
            $editColumn = new CustomEditColumn('Etichetta', 'scf_label', $editor, $this->dataset);
            $editColumn->SetAllowSetToNull(true);
            $this->ApplyCommonColumnEditProperties($editColumn);
            $grid->AddMultiEditColumn($editColumn);
            
            //
            // Edit column for spazio_conf field
            //
            $editor = new CheckBox('spazio_conf_edit');
            $editColumn = new CustomEditColumn('Spazio Confinato', 'spazio_conf', $editor, $this->dataset);
            $editColumn->SetAllowSetToNull(true);
            $this->ApplyCommonColumnEditProperties($editColumn);
            $grid->AddMultiEditColumn($editColumn);
            
            //
            // Edit column for int_bacino field
            //
            $editor = new CheckBox('int_bacino_edit');
            $editColumn = new CustomEditColumn('Int. Bacino', 'int_bacino', $editor, $this->dataset);
            $editColumn->SetAllowSetToNull(true);
            $this->ApplyCommonColumnEditProperties($editColumn);
            $grid->AddMultiEditColumn($editColumn);
            
            //
            // Edit column for geolocation field
            //
            $editor = new TextEdit('geolocation_edit');
            $editColumn = new CustomEditColumn('Posizione', 'geolocation', $editor, $this->dataset);
            $editColumn->SetAllowSetToNull(true);
            $this->ApplyCommonColumnEditProperties($editColumn);
            $grid->AddMultiEditColumn($editColumn);
            
            //
            // Edit column for responsible_id field
            //
            $editor = new DynamicCombobox('responsible_id_edit', $this->CreateLinkBuilder());
            $editor->setAllowClear(true);
            $editor->setMinimumInputLength(0);
            $editor->setFormatSelection('return item.formatted_value;');
            $editor->setFormatResult('return item.formatted_value;');
            $lookupDataset = new TableDataset(
                PgConnectionFactory::getInstance(),
                GetConnectionOptions(),
                '"x"."x_preposto"');
            $lookupDataset->addFields(
                array(
                    new IntegerField('id', true, true, true),
                    new StringField('nome'),
                    new StringField('cognome'),
                    new StringField('contr_prefix')
                )
            );
            $lookupDataset->setOrderByField('cognome', 'ASC');
            $editColumn = new DynamicLookupEditColumn('Preposto', 'responsible_id', 'LA5', 'multi_edit_scf_scaffolding_responsible_id_search', $editor, $this->dataset, $lookupDataset, 'id', 'cognome', '%nome% %cognome%');
            $editColumn->setNestedInsertFormLink(
                $this->GetHandlerLink(scf_scaffolding_responsible_idNestedPage::getNestedInsertHandlerName())
            );
            $editColumn->SetAllowSetToNull(true);
            $this->ApplyCommonColumnEditProperties($editColumn);
            $grid->AddMultiEditColumn($editColumn);
            
            //
            // Edit column for temp_eq_section field
            //
            $editor = new TextEdit('temp_eq_section_edit');
            $editColumn = new CustomEditColumn('Temp Eq Section', 'temp_eq_section', $editor, $this->dataset);
            $editColumn->setVisible(false);
            $editColumn->SetAllowSetToNull(true);
            $this->ApplyCommonColumnEditProperties($editColumn);
            $grid->AddMultiEditColumn($editColumn);
            
            //
            // Edit column for temp_eq_object_type field
            //
            $editor = new TextEdit('temp_eq_object_type_edit');
            $editColumn = new CustomEditColumn('Temp Eq Object Type', 'temp_eq_object_type', $editor, $this->dataset);
            $editColumn->setVisible(false);
            $editColumn->SetAllowSetToNull(true);
            $this->ApplyCommonColumnEditProperties($editColumn);
            $grid->AddMultiEditColumn($editColumn);
            
            //
            // Edit column for temp_eq_fun_loc field
            //
            $editor = new TextEdit('temp_eq_fun_loc_edit');
            $editColumn = new CustomEditColumn('Temp Eq Fun Loc', 'temp_eq_fun_loc', $editor, $this->dataset);
            $editColumn->setVisible(false);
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
            // Edit column for eq_section field
            //
            $editor = new ComboBox('eq_section_edit', $this->GetLocalizerCaptions()->GetMessageString('PleaseSelect'));
            $editColumn = new CustomEditColumn('Gruppo Impianti', 'eq_section', $editor, $this->dataset);
            $validator = new RequiredValidator(StringUtils::Format($this->GetLocalizerCaptions()->GetMessageString('RequiredValidationMessage'), $editColumn->GetCaption()));
            $editor->GetValidatorCollection()->AddValidator($validator);
            $this->ApplyCommonColumnEditProperties($editColumn);
            $grid->AddInsertColumn($editColumn);
            
            //
            // Edit column for eq_object_type field
            //
            $editor = new ComboBox('eq_object_type_edit', $this->GetLocalizerCaptions()->GetMessageString('PleaseSelect'));
            $editColumn = new CustomEditColumn('Impianti', 'eq_object_type', $editor, $this->dataset);
            $editColumn->SetAllowSetToNull(true);
            $this->ApplyCommonColumnEditProperties($editColumn);
            $grid->AddInsertColumn($editColumn);
            
            //
            // Edit column for eq_fun_loc field
            //
            $editor = new ComboBox('eq_fun_loc_edit', $this->GetLocalizerCaptions()->GetMessageString('PleaseSelect'));
            $editColumn = new CustomEditColumn('Sede tecnica', 'eq_fun_loc', $editor, $this->dataset);
            $editColumn->SetAllowSetToNull(true);
            $this->ApplyCommonColumnEditProperties($editColumn);
            $grid->AddInsertColumn($editColumn);
            
            //
            // Edit column for suffix field
            //
            $editor = new TextEdit('suffix_edit');
            $editor->SetMaxLength(3);
            $editColumn = new CustomEditColumn('Targa', 'suffix', $editor, $this->dataset);
            $editColumn->SetAllowSetToNull(true);
            $this->ApplyCommonColumnEditProperties($editColumn);
            $grid->AddInsertColumn($editColumn);
            
            //
            // Edit column for scf_label field
            //
            $editor = new TextEdit('scf_label_edit');
            $editColumn = new CustomEditColumn('Etichetta', 'scf_label', $editor, $this->dataset);
            $editColumn->SetAllowSetToNull(true);
            $this->ApplyCommonColumnEditProperties($editColumn);
            $grid->AddInsertColumn($editColumn);
            
            //
            // Edit column for workorder_ponum field
            //
            $editor = new TextEdit('workorder_ponum_edit');
            $editColumn = new CustomEditColumn('No. OdC', 'workorder_ponum', $editor, $this->dataset);
            $editColumn->SetAllowSetToNull(true);
            $this->ApplyCommonColumnEditProperties($editColumn);
            $grid->AddInsertColumn($editColumn);
            
            //
            // Edit column for pdl field
            //
            $editor = new TextEdit('pdl_edit');
            $editColumn = new CustomEditColumn('Permeso di Lavoro', 'pdl', $editor, $this->dataset);
            $editColumn->SetAllowSetToNull(true);
            $this->ApplyCommonColumnEditProperties($editColumn);
            $grid->AddInsertColumn($editColumn);
            
            //
            // Edit column for spazio_conf field
            //
            $editor = new CheckBox('spazio_conf_edit');
            $editColumn = new CustomEditColumn('Spazio Confinato', 'spazio_conf', $editor, $this->dataset);
            $editColumn->SetAllowSetToNull(true);
            $this->ApplyCommonColumnEditProperties($editColumn);
            $grid->AddInsertColumn($editColumn);
            
            //
            // Edit column for int_bacino field
            //
            $editor = new CheckBox('int_bacino_edit');
            $editColumn = new CustomEditColumn('Int. Bacino', 'int_bacino', $editor, $this->dataset);
            $editColumn->SetAllowSetToNull(true);
            $this->ApplyCommonColumnEditProperties($editColumn);
            $grid->AddInsertColumn($editColumn);
            
            //
            // Edit column for is_fixed_price field
            //
            $editor = new ToggleEditor('is_fixed_price_edit', 'Yes', 'No');
            $editColumn = new CustomEditColumn('Ponteggio a corpo', 'is_fixed_price', $editor, $this->dataset);
            $editColumn->setVisible(false);
            $validator = new RequiredValidator(StringUtils::Format($this->GetLocalizerCaptions()->GetMessageString('RequiredValidationMessage'), $editColumn->GetCaption()));
            $editor->GetValidatorCollection()->AddValidator($validator);
            $this->ApplyCommonColumnEditProperties($editColumn);
            $grid->AddInsertColumn($editColumn);
            
            //
            // Edit column for trg_template_id field
            //
            $editor = new DynamicCombobox('trg_template_id_edit', $this->CreateLinkBuilder());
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
                    new StringField('temp_eq_section'),
                    new StringField('temp_eq_object_type'),
                    new StringField('temp_eq_fun_loc')
                )
            );
            $lookupDataset->setOrderByField('note', 'ASC');
            $lookupDataset->AddCustomCondition(EnvVariablesUtils::EvaluateVariableTemplate($this->GetColumnVariableContainer(), 'is_fixed_price = true'));
            $editColumn = new DynamicLookupEditColumn('Crea da template', 'trg_template_id', 'LA2', 'insert_scf_scaffolding_trg_template_id_search', $editor, $this->dataset, $lookupDataset, 'id', 'note', '');
            $editColumn->SetAllowSetToNull(true);
            $this->ApplyCommonColumnEditProperties($editColumn);
            $grid->AddInsertColumn($editColumn);
            
            //
            // Edit column for geolocation field
            //
            $editor = new TextEdit('geolocation_edit');
            $editColumn = new CustomEditColumn('Posizione', 'geolocation', $editor, $this->dataset);
            $editColumn->SetAllowSetToNull(true);
            $this->ApplyCommonColumnEditProperties($editColumn);
            $grid->AddInsertColumn($editColumn);
            
            //
            // Edit column for supplier_prefix field
            //
            $editor = new DynamicCombobox('supplier_prefix_edit', $this->CreateLinkBuilder());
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
            $editColumn = new DynamicLookupEditColumn('Contrattista', 'supplier_prefix', 'LA3', 'insert_scf_scaffolding_supplier_prefix_search', $editor, $this->dataset, $lookupDataset, 'scaffolding_prefix', 'contractor', '');
            $editColumn->SetAllowSetToNull(true);
            $this->ApplyCommonColumnEditProperties($editColumn);
            $grid->AddInsertColumn($editColumn);
            
            //
            // Edit column for note field
            //
            $editor = new TextEdit('note_edit');
            $editColumn = new CustomEditColumn('Note', 'note', $editor, $this->dataset);
            $editColumn->SetAllowSetToNull(true);
            $this->ApplyCommonColumnEditProperties($editColumn);
            $grid->AddInsertColumn($editColumn);
            
            //
            // Edit column for responsible_id field
            //
            $editor = new DynamicCombobox('responsible_id_edit', $this->CreateLinkBuilder());
            $editor->setAllowClear(true);
            $editor->setMinimumInputLength(0);
            $editor->setFormatSelection('return item.formatted_value;');
            $editor->setFormatResult('return item.formatted_value;');
            $lookupDataset = new TableDataset(
                PgConnectionFactory::getInstance(),
                GetConnectionOptions(),
                '"x"."x_preposto"');
            $lookupDataset->addFields(
                array(
                    new IntegerField('id', true, true, true),
                    new StringField('nome'),
                    new StringField('cognome'),
                    new StringField('contr_prefix')
                )
            );
            $lookupDataset->setOrderByField('cognome', 'ASC');
            $editColumn = new DynamicLookupEditColumn('Preposto', 'responsible_id', 'LA5', 'insert_scf_scaffolding_responsible_id_search', $editor, $this->dataset, $lookupDataset, 'id', 'cognome', '%nome% %cognome%');
            $editColumn->setNestedInsertFormLink(
                $this->GetHandlerLink(scf_scaffolding_responsible_idNestedPage::getNestedInsertHandlerName())
            );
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
            // View column for eq_section field
            //
            $column = new TextViewColumn('eq_section', 'eq_section', 'Gruppo Impianti', $this->dataset);
            $column->SetOrderable(true);
            $grid->AddPrintColumn($column);
            
            //
            // View column for eq_object_type field
            //
            $column = new TextViewColumn('eq_object_type', 'eq_object_type', 'Impianti', $this->dataset);
            $column->SetOrderable(true);
            $grid->AddPrintColumn($column);
            
            //
            // View column for eq_fun_loc field
            //
            $column = new TextViewColumn('eq_fun_loc', 'eq_fun_loc', 'Sede tecnica', $this->dataset);
            $column->SetOrderable(true);
            $grid->AddPrintColumn($column);
            
            //
            // View column for id field
            //
            $column = new ToggleViewColumn('id', 'id', 'Id', $this->dataset, 'Yes', 'No', false, 'id_edit');
            $column->SetOrderable(true);
            $grid->AddPrintColumn($column);
            
            //
            // View column for auto_tag field
            //
            $column = new TextViewColumn('auto_tag', 'auto_tag', 'Targa', $this->dataset);
            $column->SetOrderable(true);
            $grid->AddPrintColumn($column);
            
            //
            // View column for scf_label field
            //
            $column = new TextViewColumn('scf_label', 'scf_label', 'Etichetta', $this->dataset);
            $column->SetOrderable(true);
            $grid->AddPrintColumn($column);
            
            //
            // View column for workorder_ponum field
            //
            $column = new NumberViewColumn('workorder_ponum', 'workorder_ponum', 'No. OdC', $this->dataset);
            $column->SetOrderable(true);
            $column->SetMaxLength(75);
            $column->setNumberAfterDecimal(2);
            $column->setThousandsSeparator(',');
            $column->setDecimalSeparator('.');
             $grid->AddPrintColumn($column);
            
            //
            // View column for pdl field
            //
            $column = new TextViewColumn('pdl', 'pdl', 'Permeso di Lavoro', $this->dataset);
            $column->SetOrderable(true);
            $grid->AddPrintColumn($column);
            
            //
            // View column for spazio_conf field
            //
            $column = new CheckboxViewColumn('spazio_conf', 'spazio_conf', 'Spazio Confinato', $this->dataset);
            $column->SetOrderable(true);
            $column->setDisplayValues('<span class="pg-row-checkbox checked"></span>', '<span class="pg-row-checkbox"></span>');
            $grid->AddPrintColumn($column);
            
            //
            // View column for int_bacino field
            //
            $column = new CheckboxViewColumn('int_bacino', 'int_bacino', 'Int. Bacino', $this->dataset);
            $column->SetOrderable(true);
            $column->setDisplayValues('<span class="pg-row-checkbox checked"></span>', '<span class="pg-row-checkbox"></span>');
            $grid->AddPrintColumn($column);
            
            //
            // View column for is_usable field
            //
            $column = new CheckboxViewColumn('is_usable', 'is_usable', 'Agibile', $this->dataset);
            $column->SetOrderable(true);
            $column->setDisplayValues('<span class="pg-row-checkbox checked"></span>', '<span class="pg-row-checkbox"></span>');
            $grid->AddPrintColumn($column);
            
            //
            // View column for is_safe field
            //
            $column = new TextViewColumn('is_safe', 'is_safe', 'Controllo SGS', $this->dataset);
            $column->SetOrderable(true);
            $grid->AddPrintColumn($column);
            
            //
            // View column for is_mounted field
            //
            $column = new CheckboxViewColumn('is_mounted', 'is_mounted', 'Montato', $this->dataset);
            $column->SetOrderable(true);
            $column->setDisplayValues('<span class="pg-row-checkbox checked"></span>', '<span class="pg-row-checkbox"></span>');
            $grid->AddPrintColumn($column);
            
            //
            // View column for audit_state field
            //
            $column = new TextViewColumn('audit_state', 'audit_state', 'Stato Audit', $this->dataset);
            $column->SetOrderable(true);
            $grid->AddPrintColumn($column);
            
            //
            // View column for is_closed field
            //
            $column = new CheckboxViewColumn('is_closed', 'is_closed', 'Stato contabile', $this->dataset);
            $column->SetOrderable(true);
            $column->setDisplayValues('Chiuso', 'Aperto');
            $grid->AddPrintColumn($column);
            
            //
            // View column for auto_work_mont field
            //
            $column = new NumberViewColumn('auto_work_mont', 'auto_work_mont', 'Volume montato', $this->dataset);
            $column->SetOrderable(true);
            $column->setNumberAfterDecimal(2);
            $column->setThousandsSeparator(',');
            $column->setDecimalSeparator('.');
            $grid->AddPrintColumn($column);
            
            //
            // View column for auto_work_smont field
            //
            $column = new NumberViewColumn('auto_work_smont', 'auto_work_smont', 'Volume smontato', $this->dataset);
            $column->SetOrderable(true);
            $column->setNumberAfterDecimal(2);
            $column->setThousandsSeparator(',');
            $column->setDecimalSeparator('.');
            $grid->AddPrintColumn($column);
            
            //
            // View column for geolocation field
            //
            $column = new TextViewColumn('geolocation', 'geolocation', 'Posizione', $this->dataset);
            $column->SetOrderable(true);
            $grid->AddPrintColumn($column);
            
            //
            // View column for contractor field
            //
            $column = new TextViewColumn('supplier_prefix', 'LA3', 'Contrattista', $this->dataset);
            $column->SetOrderable(true);
            $grid->AddPrintColumn($column);
            
            //
            // View column for note field
            //
            $column = new TextViewColumn('note', 'note', 'Note', $this->dataset);
            $column->SetOrderable(true);
            $grid->AddPrintColumn($column);
            
            //
            // View column for cognome field
            //
            $column = new TextViewColumn('responsible_id', 'LA5', 'Preposto', $this->dataset);
            $column->SetOrderable(true);
            $grid->AddPrintColumn($column);
        }
    
        protected function AddExportColumns(Grid $grid)
        {
            //
            // View column for eq_section field
            //
            $column = new TextViewColumn('eq_section', 'eq_section', 'Gruppo Impianti', $this->dataset);
            $column->SetOrderable(true);
            $grid->AddExportColumn($column);
            
            //
            // View column for eq_object_type field
            //
            $column = new TextViewColumn('eq_object_type', 'eq_object_type', 'Impianti', $this->dataset);
            $column->SetOrderable(true);
            $grid->AddExportColumn($column);
            
            //
            // View column for eq_fun_loc field
            //
            $column = new TextViewColumn('eq_fun_loc', 'eq_fun_loc', 'Sede tecnica', $this->dataset);
            $column->SetOrderable(true);
            $grid->AddExportColumn($column);
            
            //
            // View column for id field
            //
            $column = new ToggleViewColumn('id', 'id', 'Id', $this->dataset, 'Yes', 'No', false, 'id_edit');
            $column->SetOrderable(true);
            $grid->AddExportColumn($column);
            
            //
            // View column for auto_tag field
            //
            $column = new TextViewColumn('auto_tag', 'auto_tag', 'Targa', $this->dataset);
            $column->SetOrderable(true);
            $grid->AddExportColumn($column);
            
            //
            // View column for scf_label field
            //
            $column = new TextViewColumn('scf_label', 'scf_label', 'Etichetta', $this->dataset);
            $column->SetOrderable(true);
            $grid->AddExportColumn($column);
            
            //
            // View column for workorder_ponum field
            //
            $column = new NumberViewColumn('workorder_ponum', 'workorder_ponum', 'No. OdC', $this->dataset);
            $column->SetOrderable(true);
            $column->SetMaxLength(75);
            $column->setNumberAfterDecimal(2);
            $column->setThousandsSeparator(',');
             $column->setDecimalSeparator('.');
            $grid->AddExportColumn($column);
            
            //
            // View column for pdl field
            //
            $column = new TextViewColumn('pdl', 'pdl', 'Permeso di Lavoro', $this->dataset);
            $column->SetOrderable(true);
            $grid->AddExportColumn($column);
            
            //
            // View column for spazio_conf field
            //
            $column = new CheckboxViewColumn('spazio_conf', 'spazio_conf', 'Spazio Confinato', $this->dataset);
            $column->SetOrderable(true);
            $column->setDisplayValues('<span class="pg-row-checkbox checked"></span>', '<span class="pg-row-checkbox"></span>');
            $grid->AddExportColumn($column);
            
            //
            // View column for int_bacino field
            //
            $column = new CheckboxViewColumn('int_bacino', 'int_bacino', 'Int. Bacino', $this->dataset);
            $column->SetOrderable(true);
            $column->setDisplayValues('<span class="pg-row-checkbox checked"></span>', '<span class="pg-row-checkbox"></span>');
            $grid->AddExportColumn($column);
            
            //
            // View column for is_usable field
            //
            $column = new CheckboxViewColumn('is_usable', 'is_usable', 'Agibile', $this->dataset);
            $column->SetOrderable(true);
            $column->setDisplayValues('<span class="pg-row-checkbox checked"></span>', '<span class="pg-row-checkbox"></span>');
            $grid->AddExportColumn($column);
            
            //
            // View column for is_safe field
            //
            $column = new TextViewColumn('is_safe', 'is_safe', 'Controllo SGS', $this->dataset);
            $column->SetOrderable(true);
            $grid->AddExportColumn($column);
            
            //
            // View column for is_mounted field
            //
            $column = new CheckboxViewColumn('is_mounted', 'is_mounted', 'Montato', $this->dataset);
            $column->SetOrderable(true);
            $column->setDisplayValues('<span class="pg-row-checkbox checked"></span>', '<span class="pg-row-checkbox"></span>');
            $grid->AddExportColumn($column);
            
            //
            // View column for audit_state field
            //
            $column = new TextViewColumn('audit_state', 'audit_state', 'Stato Audit', $this->dataset);
            $column->SetOrderable(true);
            $grid->AddExportColumn($column);
            
            //
            // View column for is_closed field
            //
            $column = new CheckboxViewColumn('is_closed', 'is_closed', 'Stato contabile', $this->dataset);
            $column->SetOrderable(true);
            $column->setDisplayValues('Chiuso', 'Aperto');
            $grid->AddExportColumn($column);
            
            //
            // View column for auto_work_mont field
            //
            $column = new NumberViewColumn('auto_work_mont', 'auto_work_mont', 'Volume montato', $this->dataset);
            $column->SetOrderable(true);
            $column->setNumberAfterDecimal(2);
            $column->setThousandsSeparator(',');
            $column->setDecimalSeparator('.');
            $grid->AddExportColumn($column);
            
            //
            // View column for auto_work_smont field
            //
            $column = new NumberViewColumn('auto_work_smont', 'auto_work_smont', 'Volume smontato', $this->dataset);
            $column->SetOrderable(true);
            $column->setNumberAfterDecimal(2);
            $column->setThousandsSeparator(',');
            $column->setDecimalSeparator('.');
            $grid->AddExportColumn($column);
            
            //
            // View column for geolocation field
            //
            $column = new TextViewColumn('geolocation', 'geolocation', 'Posizione', $this->dataset);
            $column->SetOrderable(true);
            $grid->AddExportColumn($column);
            
            //
            // View column for contractor field
            //
            $column = new TextViewColumn('supplier_prefix', 'LA3', 'Contrattista', $this->dataset);
            $column->SetOrderable(true);
            $grid->AddExportColumn($column);
            
            //
            // View column for note field
            //
            $column = new TextViewColumn('note', 'note', 'Note', $this->dataset);
            $column->SetOrderable(true);
            $grid->AddExportColumn($column);
            
            //
            // View column for cognome field
            //
            $column = new TextViewColumn('responsible_id', 'LA5', 'Preposto', $this->dataset);
            $column->SetOrderable(true);
            $grid->AddExportColumn($column);
        }
    
        private function AddCompareColumns(Grid $grid)
        {
            //
            // View column for eq_section field
            //
            $column = new TextViewColumn('eq_section', 'eq_section', 'Gruppo Impianti', $this->dataset);
            $column->SetOrderable(true);
            $grid->AddCompareColumn($column);
            
            //
            // View column for eq_object_type field
            //
            $column = new TextViewColumn('eq_object_type', 'eq_object_type', 'Impianti', $this->dataset);
            $column->SetOrderable(true);
            $grid->AddCompareColumn($column);
            
            //
            // View column for eq_fun_loc field
            //
            $column = new TextViewColumn('eq_fun_loc', 'eq_fun_loc', 'Sede tecnica', $this->dataset);
            $column->SetOrderable(true);
            $grid->AddCompareColumn($column);
            
            //
            // View column for auto_tag field
            //
            $column = new TextViewColumn('auto_tag', 'auto_tag', 'Targa', $this->dataset);
            $column->SetOrderable(true);
            $grid->AddCompareColumn($column);
            
            //
            // View column for scf_label field
            //
            $column = new TextViewColumn('scf_label', 'scf_label', 'Etichetta', $this->dataset);
            $column->SetOrderable(true);
            $grid->AddCompareColumn($column);
            
            //
            // View column for workorder_ponum field
            //
            $column = new NumberViewColumn('workorder_ponum', 'workorder_ponum', 'No. OdC', $this->dataset);
            $column->SetOrderable(true);
            $column->SetMaxLength(75);
            $column->setNumberAfterDecimal(2);
            $column->setThousandsSeparator(',');
            $column->setDecimalSeparator('.');
            $grid->AddCompareColumn($column);
            
            //
            // View column for pdl field
            //
            $column = new TextViewColumn('pdl', 'pdl', 'Permeso di Lavoro', $this->dataset);
            $column->SetOrderable(true);
            $grid->AddCompareColumn($column);
            
            //
            // View column for spazio_conf field
            //
            $column = new CheckboxViewColumn('spazio_conf', 'spazio_conf', 'Spazio Confinato', $this->dataset);
            $column->SetOrderable(true);
            $column->setDisplayValues('<span class="pg-row-checkbox checked"></span>', '<span class="pg-row-checkbox"></span>');
            $grid->AddCompareColumn($column);
            
            //
            // View column for int_bacino field
            //
            $column = new CheckboxViewColumn('int_bacino', 'int_bacino', 'Int. Bacino', $this->dataset);
            $column->SetOrderable(true);
            $column->setDisplayValues('<span class="pg-row-checkbox checked"></span>', '<span class="pg-row-checkbox"></span>');
            $grid->AddCompareColumn($column);
            
            //
            // View column for is_usable field
            //
            $column = new CheckboxViewColumn('is_usable', 'is_usable', 'Agibile', $this->dataset);
            $column->SetOrderable(true);
            $column->setDisplayValues('<span class="pg-row-checkbox checked"></span>', '<span class="pg-row-checkbox"></span>');
            $grid->AddCompareColumn($column);
            
            //
            // View column for is_safe field
            //
            $column = new TextViewColumn('is_safe', 'is_safe', 'Controllo SGS', $this->dataset);
            $column->SetOrderable(true);
            $grid->AddCompareColumn($column);
            
            //
            // View column for is_mounted field
            //
            $column = new CheckboxViewColumn('is_mounted', 'is_mounted', 'Montato', $this->dataset);
            $column->SetOrderable(true);
            $column->setDisplayValues('<span class="pg-row-checkbox checked"></span>', '<span class="pg-row-checkbox"></span>');
            $grid->AddCompareColumn($column);
            
            //
            // View column for audit_state field
            //
            $column = new TextViewColumn('audit_state', 'audit_state', 'Stato Audit', $this->dataset);
            $column->SetOrderable(true);
            $grid->AddCompareColumn($column);
            
            //
            // View column for is_closed field
            //
            $column = new CheckboxViewColumn('is_closed', 'is_closed', 'Stato contabile', $this->dataset);
            $column->SetOrderable(true);
            $column->setDisplayValues('Chiuso', 'Aperto');
            $grid->AddCompareColumn($column);
            
            //
            // View column for auto_work_mont field
            //
            $column = new NumberViewColumn('auto_work_mont', 'auto_work_mont', 'Volume montato', $this->dataset);
            $column->SetOrderable(true);
            $column->setNumberAfterDecimal(2);
            $column->setThousandsSeparator(',');
            $column->setDecimalSeparator('.');
            $grid->AddCompareColumn($column);
            
            //
            // View column for auto_work_smont field
            //
            $column = new NumberViewColumn('auto_work_smont', 'auto_work_smont', 'Volume smontato', $this->dataset);
            $column->SetOrderable(true);
            $column->setNumberAfterDecimal(2);
            $column->setThousandsSeparator(',');
            $column->setDecimalSeparator('.');
            $grid->AddCompareColumn($column);
            
            //
            // View column for geolocation field
            //
            $column = new TextViewColumn('geolocation', 'geolocation', 'Posizione', $this->dataset);
            $column->SetOrderable(true);
            $grid->AddCompareColumn($column);
            
            //
            // View column for contractor field
            //
            $column = new TextViewColumn('supplier_prefix', 'LA3', 'Contrattista', $this->dataset);
            $column->SetOrderable(true);
            $grid->AddCompareColumn($column);
            
            //
            // View column for note field
            //
            $column = new TextViewColumn('note', 'note', 'Note', $this->dataset);
            $column->SetOrderable(true);
            $grid->AddCompareColumn($column);
            
            //
            // View column for cognome field
            //
            $column = new TextViewColumn('responsible_id', 'LA5', 'Preposto', $this->dataset);
            $column->SetOrderable(true);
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
            $result->setTableCondensed(true);
            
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
            $result->SetUseFixedHeader(false);
            $result->SetShowLineNumbers(false);
            $result->SetShowKeyColumnsImagesInHeader(false);
            $result->SetViewMode(ViewMode::TABLE);
            $result->setEnableRuntimeCustomization(true);
            $result->setAllowAddMultipleRecords(false);
            $result->setAllowCompare(true);
            $this->AddCompareHeaderColumns($result);
            $this->AddCompareColumns($result);
            $result->setMultiEditAllowed($this->GetSecurityInfo()->HasEditGrant() && false);
            $result->setIncludeAllFieldsForMultiEditByDefault(false);
            $result->setTableBordered(true);
            $result->setTableCondensed(true);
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
            $this->setAllowedActions(array('view', 'insert', 'edit', 'delete', 'multi-delete'));
            $this->setPrintListAvailable(true);
            $this->setPrintListRecordAvailable(true);
            $this->setPrintOneRecordAvailable(true);
            $this->setAllowPrintSelectedRecords(true);
            $this->setExportListAvailable(array('pdf', 'excel', 'csv'));
            $this->setExportSelectedRecordsAvailable(array('pdf', 'excel', 'csv'));
            $this->setExportListRecordAvailable(array());
            $this->setExportOneRecordAvailable(array('pdf', 'excel', 'csv'));
    
            return $result;
        }
     
        protected function setClientSideEvents(Grid $grid) {
            $grid->SetInsertClientEditorValueChangedScript('if (sender.getFieldName() == \'eq_section\')
            {
                    //GET GROUP ID
                    var eq_section = sender.getData();
                    
                    editors.eq_object_type.clear();
                    //clear object drop down
                    
                    editors.eq_object_type
                        .setData(null)
                        .setEnabled(eq_section);
                    
                    //clear floc drop down
                    editors.eq_fun_loc
                        .setData(null)
                        .setEnabled(false);
                    
            
                    //populate object drop down with new values  
                    getObjectTypes(eq_section).then(tipiOggetto => {
                        tipiOggetto.forEach(tipo => {
                              const label = tipo.description +  " ["+tipo.unitCode+"]";
                              const id = tipo.unitCode;   
                              editors[\'eq_object_type\'].addItem(id, label);
                        });
                    });
            
            
            
            
            }
            
            if (sender.getFieldName() == \'eq_object_type\')
            {
                    var eq_section = editors.eq_section.getData();
                    var eq_fun_loc = sender.getData();
                
                    editors.eq_fun_loc.clear();
            
                    //clear floc drop down
                    editors.eq_fun_loc
                        .setData(null)
                        .setEnabled(eq_fun_loc);
                    
                    
                    //populate object drop down with new values  
                    getFunctionalLocations(eq_section, eq_fun_loc).then(ubicazioniFunzionali => {
                        ubicazioniFunzionali.forEach(ubicazione => {
                            const label = ubicazione.funcloc;
                            const id = ubicazione.unitCode;
                            editors[\'eq_fun_loc\'].addItem(label, label);
                        });
                    });
            
            
            
            }
            
            
            if (sender.getFieldName() == \'workorder_ponum\'){
            
               var odc = sender.getData();
               
               fetch(`get_subappalti.php?odc=${odc}`)
              .then(response => {
                if (!response.ok) {
                  throw new Error("Errore nella risposta del server");
                }
                return response.json();
              })
              .then(data => {
                if (data.success) {
                  console.log("Lista CODICI_AZIENDA:", data.CODICI_AZIENDA);
                } else {
                  console.error("Errore:", data.message);
                }
              })
              .catch(err => {
                console.error("Request failed:", err);
              });
              console.log(editors);
            }');
            
            $grid->SetEditClientEditorValueChangedScript('if (sender.getFieldName() == \'eq_section\')
            {
                    //GET GROUP ID
                    var eq_section = sender.getData();
                    
                    editors.eq_object_type.clear();
                    //clear object drop down
                    
                    editors.eq_object_type
                        .setData(null)
                        .setEnabled(eq_section);
                    
                    //clear floc drop down
                    editors.eq_fun_loc
                        .setData(null)
                        .setEnabled(false);
                    
                    
                    //populate object drop down with new values  
                    getObjectTypes(eq_section).then(tipiOggetto => {
                        tipiOggetto.forEach(tipo => {
                              const label = tipo.description +  " ["+tipo.unitCode+"]";
                              const id = tipo.unitCode;   
                              editors[\'eq_object_type\'].addItem(id, label);
                        });
                    });
            
            
            
            
            }
            
            
            if (sender.getFieldName() == \'eq_object_type\')
            {
                    var eq_section = editors.eq_section.getData();
                    var eq_fun_loc = sender.getData();
                
                    editors.eq_fun_loc.clear();
            
                    //clear floc drop down
                    editors.eq_fun_loc
                        .setData(null)
                        .setEnabled(eq_fun_loc);
                    
                    
                    //populate object drop down with new values  
                    getFunctionalLocations(eq_section, eq_fun_loc).then(ubicazioniFunzionali => {
                        ubicazioniFunzionali.forEach(ubicazione => {
                            const label = ubicazione.funcloc;
                            const id = ubicazione.unitCode;
                            editors[\'eq_fun_loc\'].addItem(label, label);
                        });
                    });
            
            
            
            }
            
            
            //Validate Contractors by ODC subappalti
            if (sender.getFieldName() == \'workorder_ponum\'){
            
               var odc = sender.getData();
               
               fetch(`get_subappalti.php?odc=${odc}`)
              .then(response => {
                if (!response.ok) {
                  throw new Error("Errore nella risposta del server");
                }
                return response.json();
              })
              .then(data => {
                if (data.success) {
                  console.log("Lista CODICI_AZIENDA:", data.CODICI_AZIENDA);
                } else {
                  console.error("Errore:", data.message);
                }
              })
              .catch(err => {
                console.error("Request failed:", err);
              });
            
            }');
            
            $grid->SetInsertClientFormLoadedScript('editors[\'eq_object_type\'].setEnabled(false)
            editors[\'eq_fun_loc\'].setEnabled(false)
            
            getPlants().then(plantsArray => {
                 plantsArray.forEach(plant => {
                        const label = plant.description+" ["+plant.unitGroup+"]";
                        const id = plant.unitGroup;       
                        editors[\'eq_section\'].addItem(id, label);
                    });
            });
            
            
            (function () {
                function loadLeafletMap() {
                    const container = document.querySelector(\'div[data-column="geolocation"]\');
                    if (!container) return;
            
                    // Prevent duplicate map
                    if (document.getElementById(\'leaflet-map\')) return;
            
                    const mapDiv = document.createElement(\'div\');
                    mapDiv.id = \'leaflet-map\';
                    mapDiv.style = \'height: 300px; width: 100%; margin-top: 10px;\';
                    container.appendChild(mapDiv);
            
                    const input = container.querySelector(\'input\');
                    if (input) input.style.display = \'none\';
            
                    let lat = 38.205;
                    let lng = 15.270;
            
                    // Try to parse existing input if available
                    if (input && input.value.startsWith(\'POINT\')) {
                        const match = input.value.match(/POINT\s*\(([-\d.]+)\s+([-\d.]+)\)/);
                        if (match) {
                            lng = parseFloat(match[1]);
                            lat = parseFloat(match[2]);
                        }
                    }
            
                    const map = L.map(\'leaflet-map\').setView([lat, lng], 13);
            
                    L.tileLayer(\'https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png\', {
                        attribution: \'&copy; OpenStreetMap contributors\'
                    }).addTo(map);
            
                    const marker = L.marker([lat, lng], { draggable: true }).addTo(map);
            
                    setTimeout(() => {
                        map.invalidateSize();
                        map.setView([lat, lng], 13);
                    }, 200);
            
                    // Save position to input
                    marker.on(\'dragend\', function () {
                        const pos = marker.getLatLng();
                        if (input) {
                            input.value = `POINT (${pos.lng.toFixed(12)} ${pos.lat.toFixed(12)})`;
                        }
                    });
                }
            
                // Load Leaflet CSS
                const leafletCSS = document.createElement(\'link\');
                leafletCSS.rel = \'stylesheet\';
                leafletCSS.href = \'https://unpkg.com/leaflet@1.9.4/dist/leaflet.css\';
                document.head.appendChild(leafletCSS);
            
                // Load Leaflet JS
                const leafletJS = document.createElement(\'script\');
                leafletJS.src = \'https://unpkg.com/leaflet@1.9.4/dist/leaflet.js\';
                leafletJS.onload = loadLeafletMap;
                document.head.appendChild(leafletJS);
            
            })();');
            
            $grid->SetEditClientFormLoadedScript('editors[\'eq_object_type\'].setEnabled(false)
            editors[\'eq_fun_loc\'].setEnabled(false)
            
            const eq_sect = editors[\'temp_eq_section\'][\'rootElement\'][0].defaultValue;
            
            getPlants().then(plantsArray => {
                plantsArray.forEach(plant => {
                    const label = `${plant.description} [${plant.unitGroup}]`;
                    const id = plant.unitGroup;
            
                    editors[\'eq_section\'].addItem(id, label);
                    console.log(id + " == "+eq_sect);
                    if (id === eq_sect) {
                        editors[\'eq_section\'].setValue(id);
            
                        const eq_object_type = editors[\'temp_eq_object_type\'][\'rootElement\'][0].defaultValue;
            
                        
                        getObjectTypes(eq_sect).then(tipiOggetto => {
                            tipiOggetto.forEach(tipo => {
                                const label = `${tipo.description} [${tipo.unitCode}]`;
                                const id = tipo.unitCode;
            
                                editors[\'eq_object_type\'].addItem(id, label);
                                console.log(tipo.unitCode + " == "+eq_object_type);
                                if (tipo.unitCode === eq_object_type) {
                                    editors[\'eq_object_type\'].setValue(id);
            
                                    const eq_fun_loc =
                                        editors[\'temp_eq_fun_loc\'][\'rootElement\'][0].defaultValue;
            
                                    getFunctionalLocations(eq_sect, eq_fun_loc)
                                        .then(ubicazioniFunzionali => {
                                            ubicazioniFunzionali.forEach(ubicazione => {
                                                const label = ubicazione.funcloc;
                                                const id = ubicazione.unitCode;
            
                                                editors[\'eq_fun_loc\'].addItem(label, label);
                                                console.log(id + " == "+eq_fun_loc);
                                                if (id === eq_fun_loc) {
                                                    editors[\'eq_fun_loc\'].setValue(id);
                                                }
                                            });
                                        });
                                }
                            });
                        });
                    }
                });
            });
            
            
            (function () {
                function hexToBytes(hex) {
                    const bytes = new Uint8Array(hex.length / 2);
                    for (let i = 0; i < hex.length; i += 2) {
                        bytes[i / 2] = parseInt(hex.substr(i, 2), 16);
                    }
                    return bytes;
                }
            
                function parseWKBHexPoint(wkbHex) {
                    const bytes = hexToBytes(wkbHex);
                    const view = new DataView(bytes.buffer);
            
                    const byteOrder = view.getUint8(0);
                    const littleEndian = byteOrder === 1;
            
                    // Skip: 1 byte byte order, 4 bytes type, 4 bytes SRID
                    const x = view.getFloat64(9, littleEndian);
                    const y = view.getFloat64(17, littleEndian);
            
                    return [y, x]; // Leaflet format: [lat, lng]
                }
            
                function loadLeafletMap() {
                    const container = document.querySelector(\'div[data-column="geolocation"]\');
                    if (!container) return;
            
                    const mapDiv = document.createElement(\'div\');
                    mapDiv.id = \'leaflet-map\';
                    mapDiv.style = \'height: 300px; width: 100%; margin-top: 10px;\';
                    container.appendChild(mapDiv);
            
                    const input = container.querySelector(\'input\');
                    input.style.display = \'none\';
            
                    let lat = 38.205, lng = 15.270;
                    try {
                        const wkbHex = editors.geolocation.getData().trim();
                        const coords = parseWKBHexPoint(wkbHex);
                        lat = coords[0];
                        lng = coords[1];
                    } catch (e) {
                        console.warn(\'WKB parse error. Using default location.\', e);
                    }
            
                    const map = L.map(\'leaflet-map\').setView([lat, lng], 13);
            
                    L.tileLayer(\'https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png\', {
                        attribution: \'&copy; OpenStreetMap contributors\'
                    }).addTo(map);
            
                    const marker = L.marker([lat, lng], { draggable: true }).addTo(map);
            
                    marker.on(\'dragend\', function () {
                        const pos = marker.getLatLng();
                        input.value = \'POINT (\'+`${pos.lng.toFixed(12)} ${pos.lat.toFixed(12)}`+\')\';
                    });
                }
            
                // Load Leaflet assets
                const leafletCSS = document.createElement(\'link\');
                leafletCSS.rel = \'stylesheet\';
                leafletCSS.href = \'https://unpkg.com/leaflet@1.9.4/dist/leaflet.css\';
                document.head.appendChild(leafletCSS);
            
                const leafletJS = document.createElement(\'script\');
                leafletJS.src = \'https://unpkg.com/leaflet@1.9.4/dist/leaflet.js\';
                leafletJS.onload = loadLeafletMap;
                document.head.appendChild(leafletJS);
            })();');
        }
    
        protected function doRegisterHandlers() {
            $detailPage = new scf_scaffolding_scf_scaffolding_statePage('scf_scaffolding_scf_scaffolding_state', $this, array('scaffolding_id'), array('id'), $this->GetForeignKeyFields(), $this->CreateMasterDetailRecordGrid(), $this->dataset, GetCurrentUserPermissionsForPage('scf.scaffolding.scf.scaffolding_state'), 'UTF-8');
            $detailPage->SetRecordPermission(GetCurrentUserRecordPermissionsForDataSource('scf.scaffolding.scf.scaffolding_state'));
            $detailPage->SetHttpHandlerName('scf_scaffolding_scf_scaffolding_state_handler');
            $handler = new PageHTTPHandler('scf_scaffolding_scf_scaffolding_state_handler', $detailPage);
            GetApplication()->RegisterHTTPHandler($handler);
            
            $detailPage = new scf_scaffolding_scf_scf_documentsPage('scf_scaffolding_scf_scf_documents', $this, array('s_id'), array('id'), $this->GetForeignKeyFields(), $this->CreateMasterDetailRecordGrid(), $this->dataset, GetCurrentUserPermissionsForPage('scf.scaffolding.scf.scf_documents'), 'UTF-8');
            $detailPage->SetRecordPermission(GetCurrentUserRecordPermissionsForDataSource('scf.scaffolding.scf.scf_documents'));
            $detailPage->SetHttpHandlerName('scf_scaffolding_scf_scf_documents_handler');
            $handler = new PageHTTPHandler('scf_scaffolding_scf_scf_documents_handler', $detailPage);
            GetApplication()->RegisterHTTPHandler($handler);
            
            $detailPage = new scf_scaffolding_tr_scf_state_pricelistPage('scf_scaffolding_tr_scf_state_pricelist', $this, array('s_id'), array('id'), $this->GetForeignKeyFields(), $this->CreateMasterDetailRecordGrid(), $this->dataset, GetCurrentUserPermissionsForPage('scf.scaffolding.tr.scf_state_pricelist'), 'UTF-8');
            $detailPage->SetRecordPermission(GetCurrentUserRecordPermissionsForDataSource('scf.scaffolding.tr.scf_state_pricelist'));
            $detailPage->SetHttpHandlerName('scf_scaffolding_tr_scf_state_pricelist_handler');
             $handler = new PageHTTPHandler('scf_scaffolding_tr_scf_state_pricelist_handler', $detailPage);
            GetApplication()->RegisterHTTPHandler($handler);
            
            $lookupDataset = new TableDataset(
                PgConnectionFactory::getInstance(),
                GetConnectionOptions(),
                '"ext"."equipment"');
            $lookupDataset->addFields(
                array(
                    new IntegerField('id', true, true, true),
                    new BooleanField('is_equipment', true),
                    new StringField('functional_location'),
                    new StringField('tag_or_linenumber'),
                    new IntegerField('objecttype_id'),
                    new IntegerField('superior_equipment'),
                    new StringField('superior_functional_location'),
                    new BooleanField('is_active'),
                    new StringField('geolocation'),
                    new StringField('description'),
                    new StringField('area'),
                    new StringField('sap_id')
                )
            );
            $lookupDataset->setOrderByField('functional_location', 'ASC');
            $handler = new DynamicSearchHandler($lookupDataset, 'insert_scf_scaffolding_eq_fun_loc_search', 'functional_location', 'functional_location', '%description% - %functional_location%', 20);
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
                    new StringField('temp_eq_section'),
                    new StringField('temp_eq_object_type'),
                    new StringField('temp_eq_fun_loc')
                )
            );
            $lookupDataset->setOrderByField('note', 'ASC');
            $lookupDataset->AddCustomCondition(EnvVariablesUtils::EvaluateVariableTemplate($this->GetColumnVariableContainer(), 'is_fixed_price = true'));
            $handler = new DynamicSearchHandler($lookupDataset, 'insert_scf_scaffolding_trg_template_id_search', 'id', 'note', null, 20);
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
            $handler = new DynamicSearchHandler($lookupDataset, 'insert_scf_scaffolding_supplier_prefix_search', 'scaffolding_prefix', 'contractor', null, 20);
            GetApplication()->RegisterHTTPHandler($handler);
            
            $lookupDataset = new TableDataset(
                PgConnectionFactory::getInstance(),
                GetConnectionOptions(),
                '"x"."x_preposto"');
            $lookupDataset->addFields(
                array(
                    new IntegerField('id', true, true, true),
                    new StringField('nome'),
                    new StringField('cognome'),
                    new StringField('contr_prefix')
                )
            );
            $lookupDataset->setOrderByField('cognome', 'ASC');
             $handler = new DynamicSearchHandler($lookupDataset, 'insert_scf_scaffolding_responsible_id_search', 'id', 'cognome', '%nome% %cognome%', 20);
            GetApplication()->RegisterHTTPHandler($handler);
            
            $lookupDataset = new TableDataset(
                PgConnectionFactory::getInstance(),
                GetConnectionOptions(),
                '"ext"."equipment"');
            $lookupDataset->addFields(
                array(
                    new IntegerField('id', true, true, true),
                    new BooleanField('is_equipment', true),
                    new StringField('functional_location'),
                    new StringField('tag_or_linenumber'),
                    new IntegerField('objecttype_id'),
                    new IntegerField('superior_equipment'),
                    new StringField('superior_functional_location'),
                    new BooleanField('is_active'),
                    new StringField('geolocation'),
                    new StringField('description'),
                    new StringField('area'),
                    new StringField('sap_id')
                )
            );
            $lookupDataset->setOrderByField('functional_location', 'ASC');
            $handler = new DynamicSearchHandler($lookupDataset, 'filter_builder_scf_scaffolding_eq_fun_loc_search', 'functional_location', 'functional_location', '%description% - %functional_location%', 20);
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
            $handler = new DynamicSearchHandler($lookupDataset, 'filter_builder_scf_scaffolding_supplier_prefix_search', 'scaffolding_prefix', 'contractor', null, 20);
            GetApplication()->RegisterHTTPHandler($handler);
            
            $lookupDataset = new TableDataset(
                PgConnectionFactory::getInstance(),
                GetConnectionOptions(),
                '"x"."x_preposto"');
            $lookupDataset->addFields(
                array(
                    new IntegerField('id', true, true, true),
                    new StringField('nome'),
                    new StringField('cognome'),
                    new StringField('contr_prefix')
                )
            );
            $lookupDataset->setOrderByField('cognome', 'ASC');
            $handler = new DynamicSearchHandler($lookupDataset, 'filter_builder_scf_scaffolding_responsible_id_search', 'id', 'cognome', '%nome% %cognome%', 20);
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
            $handler = new DynamicSearchHandler($lookupDataset, 'edit_scf_scaffolding_maint_event_search', 'id', 'event_name', null, 20);
            GetApplication()->RegisterHTTPHandler($handler);
            
            $lookupDataset = new TableDataset(
                PgConnectionFactory::getInstance(),
                GetConnectionOptions(),
                '"ext"."equipment"');
            $lookupDataset->addFields(
                array(
                    new IntegerField('id', true, true, true),
                    new BooleanField('is_equipment', true),
                    new StringField('functional_location'),
                    new StringField('tag_or_linenumber'),
                    new IntegerField('objecttype_id'),
                    new IntegerField('superior_equipment'),
                    new StringField('superior_functional_location'),
                    new BooleanField('is_active'),
                    new StringField('geolocation'),
                    new StringField('description'),
                    new StringField('area'),
                    new StringField('sap_id')
                )
            );
            $lookupDataset->setOrderByField('functional_location', 'ASC');
            $handler = new DynamicSearchHandler($lookupDataset, '_scf_scaffolding_eq_fun_loc_search', 'functional_location', 'functional_location', '%description% - %functional_location%', 20);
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
            $handler = new DynamicSearchHandler($lookupDataset, '_scf_scaffolding_supplier_prefix_search', 'scaffolding_prefix', 'contractor', null, 20);
            GetApplication()->RegisterHTTPHandler($handler);
            
            $lookupDataset = new TableDataset(
                PgConnectionFactory::getInstance(),
                GetConnectionOptions(),
                '"x"."x_preposto"');
            $lookupDataset->addFields(
                array(
                    new IntegerField('id', true, true, true),
                    new StringField('nome'),
                    new StringField('cognome'),
                    new StringField('contr_prefix')
                )
            );
            $lookupDataset->setOrderByField('cognome', 'ASC');
            $handler = new DynamicSearchHandler($lookupDataset, '_scf_scaffolding_responsible_id_search', 'id', 'cognome', '%nome% %cognome%', 20);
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
            $handler = new DynamicSearchHandler($lookupDataset, 'multi_edit_scf_scaffolding_maint_event_search', 'id', 'event_name', null, 20);
            GetApplication()->RegisterHTTPHandler($handler);
            
            $lookupDataset = new TableDataset(
                PgConnectionFactory::getInstance(),
                GetConnectionOptions(),
                '"x"."x_preposto"');
            $lookupDataset->addFields(
                array(
                    new IntegerField('id', true, true, true),
                    new StringField('nome'),
                    new StringField('cognome'),
                    new StringField('contr_prefix')
                )
            );
            $lookupDataset->setOrderByField('cognome', 'ASC');
            $handler = new DynamicSearchHandler($lookupDataset, 'multi_edit_scf_scaffolding_responsible_id_search', 'id', 'cognome', '%nome% %cognome%', 20);
            GetApplication()->RegisterHTTPHandler($handler);
            
            
            
            
            
            
            new scf_scaffolding_maint_eventNestedPage($this, GetCurrentUserPermissionsForPage('scf.scaffolding.maint_event'));
            new scf_scaffolding_responsible_idNestedPage($this, GetCurrentUserPermissionsForPage('scf.scaffolding.responsible_id'));
        }
       
        protected function doCustomRenderColumn($fieldName, $fieldData, $rowData, &$customText, &$handled)
        { 
            if ($fieldName == 'audit_state') {
                if ($fieldData == 'NO') {
                    $customText = '<div style="color:black; background-color: red">Disputa</div>';
                    
                } elseif ($fieldData == 'NA') {
                    $customText = '--';
                } elseif ($fieldData == 'YES') {
                    $customText = '<div style="color:black; background-color: green">Approvato</di>';
                }
                $handled = true;
            }
            
            
            if ($fieldName == 'is_safe') {
                if ($fieldData == 'NON SICURO') {
                    $customText = '<div style="color:black; background-color: red">Non sicuro</div>';
                    
                } elseif ($fieldData == '--') {
                    $customText = '--';
                } elseif ($fieldData == 'SICURO') {
                    $customText = '<div style="color:black; background-color: green">Sicuro</di>';
                }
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
    error_log("================================================================================");
    error_log("=== INIZIO BEFORE INSERT - SCAFFOLDING REGISTER ===");
    error_log("================================================================================");
    
    // DEBUG: Tutti i dati del form
    error_log("--- DATI FORM (rowData) ---");
    error_log(print_r($rowData, true));
    
    // DEBUG: Dati sessione
    error_log("--- DATI SESSIONE ---");
    error_log("Session ID: " . session_id());
    error_log("User role: " . ($_SESSION['role'] ?? 'NON SETTATO'));
    error_log("App user ID: " . ($_SESSION['app_user_id'] ?? 'NON SETTATO'));
    error_log("Role to set: " . ($_SESSION['role_to_set'] ?? 'NON SETTATO'));
    error_log("Is admin: " . (isset($_SESSION['is_admin']) ? ($_SESSION['is_admin'] ? 'SI' : 'NO') : 'NON SETTATO'));
    
    // DEBUG: Company data dalla sessione
    if (isset($_SESSION['company_data'])) {
        error_log("--- COMPANY DATA (dalla sessione) ---");
        error_log(print_r($_SESSION['company_data'], true));
        error_log("  - ID: " . ($_SESSION['company_data']['id'] ?? 'NULL'));
        error_log("  - Contractor: " . ($_SESSION['company_data']['contractor'] ?? 'NULL'));
        error_log("  - Scaffolding prefix: " . ($_SESSION['company_data']['scaffolding_prefix'] ?? 'NULL'));
        error_log("  - RAM ID (alfanumerico): " . ($_SESSION['company_data']['ram_id'] ?? 'NULL'));
        error_log("  - Is util: " . ($_SESSION['company_data']['is_util'] ?? 'NULL'));
    } else {
        error_log("--- COMPANY DATA NON PRESENTE IN SESSIONE ---");
    }
    
    // DEBUG: Supplier prefix dal form
    error_log("--- SUPPLIER PREFIX ---");
    error_log("Supplier prefix dal form: " . ($rowData['supplier_prefix'] ?? 'NULL'));
    
    // DEBUG: ODL dal form
    error_log("--- WORKORDER ---");
    error_log("Workorder PO num dal form: " . ($rowData['workorder_ponum'] ?? 'NULL'));
    
    error_log("================================================================================");
    
    $rowData['is_fixed_price'] = false;
    
    // SETTING DEFAULT supplier for new scaffolding
    if(!is_null($_SESSION['company_data'])){
        error_log("AZIONE: Setto supplier_prefix da company_data");
        $rowData['supplier_prefix'] = $_SESSION["company_data"]["scaffolding_prefix"];
        error_log("Supplier prefix settato a: " . $rowData['supplier_prefix']);
    } else {
        error_log("ATTENZIONE: company_data è NULL, supplier_prefix non viene settato automaticamente");
    }
    
    if (isset($_SESSION["selected_event_id"])) {
        $selectedEventId = $_SESSION["selected_event_id"];
        $rowData['maint_event'] = $selectedEventId;
        error_log("Evento manutenzione settato: $selectedEventId");
    } else {
        error_log("ATTENZIONE: Nessun evento di manutenzione selezionato");
        $message = "Nessun evento di manutenzione selezionato";
    }
    
    if (!is_null($rowData['eq_object_type'])) {
        $plant_id = $rowData['eq_object_type'];
        error_log("Elaborazione eq_object_type: $plant_id");
        
        if (isset($_SESSION['plants']) && is_array($_SESSION['plants'])) {
            foreach ($_SESSION['plants'] as $plant) {
                if (isset($plant['unitCode']) && $plant['unitCode'] === $plant_id) {
                    $rowData['eq_object_type'] = $plant['description'];
                    error_log("eq_object_type convertito in: " . $plant['description']);
                    break;
                }
            }
        }
    }
    
    error_log("================================================================================");
    error_log("=== INIZIO VERIFICA ODL ===");
    error_log("================================================================================");
    
    // Ottieni dati contractor
    $company_code = null;
    $company_name = null;
    
    if (isset($_SESSION['company_data'])) {
        error_log("AZIONE: Recupero dati contractor da sessione");
        $company_code = $_SESSION['company_data']['ram_id'];
        $company_name = $_SESSION['company_data']['contractor'];
        
        error_log("DATI CONTRACTOR (da sessione):");
        error_log("  - Company code (alfanum): '$company_code'");
        error_log("  - Company name: '$company_name'");
        
    } else if (!empty($rowData['supplier_prefix'])) {
        error_log("AZIONE: company_data non in sessione, recupero da query");
        error_log("Supplier prefix per query: " . $rowData['supplier_prefix']);
        
        $sql = "SELECT * FROM x.contractor WHERE scaffolding_prefix = '%s';";
        $query_formatted = sprintf($sql, $rowData['supplier_prefix']);
        error_log("Query SQL: $query_formatted");
        
        $contractor_data = null;
        $this->GetConnection()->ExecQueryToArray($query_formatted, $contractor_data);
        
        error_log("Risultato query: " . print_r($contractor_data, true));
        
        if (!empty($contractor_data)) {
            $company_code = $contractor_data[0]['ram_id'];
            $company_name = $contractor_data[0]['contractor'];
            
            error_log("DATI CONTRACTOR (da query):");
            error_log("  - Company code (alfanum): '$company_code'");
            error_log("  - Company name: '$company_name'");
        } else {
            error_log("ERRORE: Query non ha restituito risultati!");
        }
    } else {
        error_log("ERRORE: Né company_data né supplier_prefix disponibili!");
    }
    
    error_log("--------------------------------------------------------------------------------");
    
    // Verifica ODL code
    if (!is_null($rowData['workorder_ponum'])) {
        $numeroOrdine = trim($rowData['workorder_ponum']);
        error_log("ODL presente nel form: '$numeroOrdine'");
        
        if($numeroOrdine !== '') {
            error_log("ODL non vuoto, procedo con verifica");
            
            error_log("--- Chiamata verificaODC ---");
            error_log("Parametro numeroOrdine: '$numeroOrdine'");
            
            // VERIFICA ESISTENZA ODC
            $result = verificaODC($numeroOrdine);
            
            error_log("Risposta verificaODC:");
            error_log(print_r($result, true));
            
            if ($result['success'] == false) {
                error_log("VERIFICA FALLITA: ODC non trovato");
                $cancel = true;
                $message = "L'ODC inserito non risulta presente.";
                $messageDisplayTime = 5;
            } else {
                error_log("ODC TROVATO!");
                
                // VERIFICA CHE L'AZIENDA SIA ABILITATA
                $fornitore = $result['Fornitore'];
                $contratto = $result['Contratto'];
                $descFornitore = $result['DescFornitore'] ?? '';
                
                error_log("--- Dettagli ODC ---");
                error_log("  - Fornitore (numerico): $fornitore");
                error_log("  - Desc Fornitore: $descFornitore");
                error_log("  - Contratto: $contratto");
                
                error_log("--- Chiamata subappaltiPerContratto ---");
                error_log("Parametri: fornitore=$fornitore, contratto=$contratto");
                
                $subappalti = subappaltiPerContratto($fornitore, $contratto);
                
                error_log("Risposta subappaltiPerContratto:");
                error_log(print_r($subappalti, true));
                
                if ($subappalti['success']) {
                    error_log("Subappalti ottenuti con successo");
                    error_log("Numero righe in 'data': " . count($subappalti['data']));
                    
                    // Estrai i codici numerici
                    $codici = array_map(function($row) {
                        return $row['AZIENDA'];
                    }, $subappalti['data']);
                    
                    // Aggiungi il fornitore principale
                    $codici[] = (int)$fornitore;
                    $codici = array_unique($codici);
                    
                    error_log("================================================================================");
                    error_log("=== CONFRONTO FINALE ===");
                    error_log("================================================================================");
                    error_log("Company name: $company_name");
                    error_log("Codici autorizzati nell'ODC: " . implode(', ', $codici));
                    error_log("Totale codici autorizzati: " . count($codici));
                    
                    // Confronta
                    if (!in_array($company_code, $codici)) {
                        error_log("VERIFICA FALLITA!");
                        error_log("$company_code NON TROVATO in [" . implode(', ', $codici) . "]");
                        $cancel = true;
                        $message = "L'azienda $company_name (cod. $company_code) non risulta abilitata per l'ODC $numeroOrdine.";
                        $messageDisplayTime = 5;
                    } else {
                        error_log("VERIFICA OK!");
                        error_log("$company_code TROVATO nei codici autorizzati");
                    }
                } else {
                    error_log("ERRORE: chiamata subappaltiPerContratto fallita");
                    error_log("Messaggio: " . ($subappalti['message'] ?? 'nessun messaggio'));
                    $cancel = true;
                    $message = "Impossibile verificare i subappalti per l'ODC $numeroOrdine.";
                    $messageDisplayTime = 5;
                }
            }
        } else {
            error_log("ODL vuoto, imposto a null");
            $rowData['workorder_ponum'] = null;
        }
    } else {
        error_log("Nessun ODL nel form");
    }
    
    error_log("================================================================================");
    error_log("=== FINE BEFORE INSERT ===");
    error_log("================================================================================");
}

protected function doBeforeUpdateRecord($page, $oldRowData, &$rowData, $tableName, &$cancel, &$message, &$messageDisplayTime)
{
    error_log("================================================================================");
    error_log("=== INIZIO BEFORE UPDATE - SCAFFOLDING REGISTER ===");
    error_log("================================================================================");
    
    // DEBUG: Dati vecchi e nuovi
    error_log("--- DATI VECCHI (oldRowData) ---");
    error_log(print_r($oldRowData, true));
    
    error_log("--- DATI NUOVI (rowData) ---");
    error_log(print_r($rowData, true));
    
    // DEBUG: Dati sessione
    error_log("--- DATI SESSIONE ---");
    error_log("Session ID: " . session_id());
    error_log("User role: " . ($_SESSION['role'] ?? 'NON SETTATO'));
    error_log("App user ID: " . ($_SESSION['app_user_id'] ?? 'NON SETTATO'));
    error_log("Role to set: " . ($_SESSION['role_to_set'] ?? 'NON SETTATO'));
    error_log("Is admin: " . (isset($_SESSION['is_admin']) ? ($_SESSION['is_admin'] ? 'SI' : 'NO') : 'NON SETTATO'));
    
    // DEBUG: Company data dalla sessione
    if (isset($_SESSION['company_data'])) {
        error_log("--- COMPANY DATA (dalla sessione) ---");
        error_log(print_r($_SESSION['company_data'], true));
        error_log("  - ID: " . ($_SESSION['company_data']['id'] ?? 'NULL'));
        error_log("  - Contractor: " . ($_SESSION['company_data']['contractor'] ?? 'NULL'));
        error_log("  - Scaffolding prefix: " . ($_SESSION['company_data']['scaffolding_prefix'] ?? 'NULL'));
        error_log("  - RAM ID (alfanumerico): " . ($_SESSION['company_data']['ram_id'] ?? 'NULL'));
        error_log("  - Is util: " . ($_SESSION['company_data']['is_util'] ?? 'NULL'));
    } else {
        error_log("--- COMPANY DATA NON PRESENTE IN SESSIONE ---");
    }
    
    // DEBUG: Supplier prefix dal form
    error_log("--- SUPPLIER PREFIX ---");
    error_log("Supplier prefix dal form: " . ($rowData['supplier_prefix'] ?? 'NULL'));
    
    // DEBUG: ODL dal form
    error_log("--- WORKORDER ---");
    error_log("Workorder PO num dal form: " . ($rowData['workorder_ponum'] ?? 'NULL'));
    error_log("Workorder PO num vecchio: " . ($oldRowData['workorder_ponum'] ?? 'NULL'));
    
    error_log("================================================================================");
    error_log("=== INIZIO VERIFICA ODL ===");
    error_log("================================================================================");
    
    // Ottieni dati contractor
    $company_code = null;
    $company_name = null;
    
    if (isset($_SESSION['company_data'])) {
        error_log("AZIONE: Recupero dati contractor da sessione");
        $company_code = $_SESSION['company_data']['ram_id'];
        $company_name = $_SESSION['company_data']['contractor'];
        
        error_log("DATI CONTRACTOR (da sessione):");
        error_log("  - Company code (alfanum): '$company_code'");
        error_log("  - Company name: '$company_name'");
        
    } else if (!empty($rowData['supplier_prefix'])) {
        error_log("AZIONE: company_data non in sessione, recupero da query");
        error_log("Supplier prefix per query: " . $rowData['supplier_prefix']);
        
        $sql = "SELECT * FROM x.contractor WHERE scaffolding_prefix = '%s';";
        $query_formatted = sprintf($sql, $rowData['supplier_prefix']);
        error_log("Query SQL: $query_formatted");
        
        $contractor_data = null;
        $this->GetConnection()->ExecQueryToArray($query_formatted, $contractor_data);
        
        error_log("Risultato query: " . print_r($contractor_data, true));
        
        if (!empty($contractor_data)) {
            $company_code = $contractor_data[0]['ram_id'];
            $company_name = $contractor_data[0]['contractor'];
            
            error_log("DATI CONTRACTOR (da query):");
            error_log("  - Company code (alfanum): '$company_code'");
            error_log("  - Company name: '$company_name'");
        } else {
            error_log("ERRORE: Query non ha restituito risultati!");
        }
    } else {
        error_log("ERRORE: Né company_data né supplier_prefix disponibili!");
    }
    
    error_log("--------------------------------------------------------------------------------");
    
    // Verifica ODL code
    if (!is_null($rowData['workorder_ponum'])) {
        $numeroOrdine = trim($rowData['workorder_ponum']);
        error_log("ODL presente nel form: '$numeroOrdine'");
        
        if($numeroOrdine !== '') {
            error_log("ODL non vuoto, procedo con verifica");
            
            error_log("--- Chiamata verificaODC ---");
            error_log("Parametro numeroOrdine: '$numeroOrdine'");
            
            // VERIFICA ESISTENZA ODC
            $result = verificaODC($numeroOrdine);
            
            error_log("Risposta verificaODC:");
            error_log(print_r($result, true));
            
            if ($result['success'] == false) {
                error_log("VERIFICA FALLITA: ODC non trovato");
                $cancel = true;
                $message = "L'ODL inserito non risulta presente.";
                $messageDisplayTime = 5;
            } else {
                error_log("ODC TROVATO!");
                
                // VERIFICA CHE L'AZIENDA SIA ABILITATA
                $fornitore = $result['Fornitore'];
                $contratto = $result['Contratto'];
                $descFornitore = $result['DescFornitore'] ?? '';
                
                error_log("--- Dettagli ODC ---");
                error_log("  - Fornitore (numerico): $fornitore");
                error_log("  - Desc Fornitore: $descFornitore");
                error_log("  - Contratto: $contratto");
                
                error_log("--- Chiamata subappaltiPerContratto ---");
                error_log("Parametri: fornitore=$fornitore, contratto=$contratto");
                
                $subappalti = subappaltiPerContratto($fornitore, $contratto);
                
                error_log("Risposta subappaltiPerContratto:");
                error_log(print_r($subappalti, true));
                
                if ($subappalti['success']) {
                    error_log("Subappalti ottenuti con successo");
                    error_log("Numero righe in 'data': " . count($subappalti['data']));
                    
                    // Estrai i codici numerici
                    $codici = array_map(function($row) {
                        return $row['AZIENDA'];
                    }, $subappalti['data']);
                    
                    // IMPORTANTE: Aggiungi il fornitore principale
                    $codici[] = (int)$fornitore;
                    $codici = array_unique($codici);
                    
                    error_log("================================================================================");
                    error_log("=== CONFRONTO FINALE ===");
                    error_log("================================================================================");
                    error_log("Company name: $company_name");
                    error_log("Codici autorizzati nell'ODC: " . implode(', ', $codici));
                    error_log("Totale codici autorizzati: " . count($codici));
                    
                    // Confronta con il codice NUMERICO
                    if (!in_array($company_code, $codici)) {
                        error_log("VERIFICA FALLITA!");
                        error_log("$company_code NON TROVATO in [" . implode(', ', $codici) . "]");
                        $cancel = true;
                        $message = "L'azienda $company_name (cod. $company_code) non risulta abilitata per l'ODC $numeroOrdine.";
                        $messageDisplayTime = 5;
                    } else {
                        error_log("VERIFICA OK!");
                        error_log("$company_code TROVATO nei codici autorizzati");
                    }
                } else {
                    error_log("ERRORE: chiamata subappaltiPerContratto fallita");
                    error_log("Messaggio: " . ($subappalti['message'] ?? 'nessun messaggio'));
                    $cancel = true;
                    $message = "Impossibile verificare i subappalti per l'ODC $numeroOrdine.";
                    $messageDisplayTime = 5;
                }
            }
        } else {
            error_log("ODL vuoto, imposto a null");
            $rowData['workorder_ponum'] = null;
        }
    } else {
        error_log("Nessun ODL nel form");
    }
    
    error_log("--------------------------------------------------------------------------------");
    
    // Gestione eq_object_type
    if (!is_null($rowData['eq_object_type'])) {
        $plant_id = $rowData['eq_object_type'];
        error_log("Elaborazione eq_object_type: $plant_id");
        
        if (isset($_SESSION['plants']) && is_array($_SESSION['plants'])) {
            foreach ($_SESSION['plants'] as $plant) {
                if (isset($plant['unitCode']) && $plant['unitCode'] === $plant_id) {
                    $rowData['eq_object_type'] = $plant['description'];
                    error_log("eq_object_type convertito in: " . $plant['description']);
                    break;
                }
            }
        }
    }
    
    error_log("================================================================================");
    error_log("=== FINE BEFORE UPDATE ===");
    error_log("================================================================================");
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
            echo '<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
                         integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY="
                         crossorigin=""/>
                  <script src="https://cdnjs.cloudflare.com/ajax/libs/svg.js/3.2.0/svg.min.js"></script>
                  <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
                         integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo="
                         crossorigin=""></script>
                  <script src="https://cdnjs.cloudflare.com/ajax/libs/pako/2.1.0/pako.min.js"></script>';
                 
            
            
            include_once dirname(__FILE__) . '/' . 'phpgen_settings.php';
            
            $conn_options = GetGlobalConnectionOptions();
            
            $dsn = "pgsql:host={$conn_options['server']};port={$conn_options['port']};dbname={$conn_options['database']}";
            
            
            try {
                $pdo = new PDO($dsn, $conn_options['username'], $conn_options['password']);
                $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION); 
            
             $query = "SELECT id, event_name FROM x.maintenance_events me where me.is_active = true";
                $stmt = $pdo->prepare($query);
                $stmt->execute();
                $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
               if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['event_id'])) {
                    if ($_POST['event_id'] === 'all') {
                        unset($_SESSION['selected_event_id']); // Unset the session variable if "All" is selected
                    } else {
                        $_SESSION['selected_event_id'] = $_POST['event_id'];
                    }
            
                    header("Location: " . $_SERVER['REQUEST_URI']);
                    exit;
                }
            
                
            echo <<<HTML
            <div class="container-fluid" style="border: 3px solid #15151596; position: relative; top: 8px; border-radius: 7px; background-color: #EBE4D2; width: 23%; float: left; padding: 10px; padding-top: 20px; margin-left: 20px;">
                 <form method="POST" action="" style="display: flex; align-items: center; gap: 10px;">
                       <label style="margin-bottom: 0px; font-size: medium;" for="event_id"><strong style="color: #BE1E2D;">Evento:</strong></label>
                       <select name="event_id" id="event_id" style="color: black; font-size: 16px; padding: 10px; height: 40px; border-radius: 5px;">
                            <option value="all" 
            HTML;
            
            // Check if no event is selected
            echo !isset($_SESSION['selected_event_id']) ? ' selected' : '';
            
            echo '>Tutti</option>';
            
            foreach ($results as $row) {
                $selected = (isset($_SESSION['selected_event_id']) && $_SESSION['selected_event_id'] == $row['id']) ? 'selected' : '';
                echo "<option value='" . htmlspecialchars($row['id']) . "' $selected>" . htmlspecialchars($row['event_name']) . "</option>";
            }
            
            echo <<<HTML
                        </select>
                        <button class="btn btn-default" style="background-color: #21409a; color:#fff;" type="submit">Filtra</button>
                    </form>
                
            </div>
            HTML;
            
            
                  
            } catch (PDOException $e) {
                die("Error: " . $e->getMessage());
            }
            
	  $customHtmlHeaderText = <<<'EOD'
            <script>
            function runDrawAction(id) {
                // Rimuovi eventuali messaggi precedenti
                const existingMessage = document.getElementById("loading-message");
                if (existingMessage) {
                    existingMessage.remove();
                }
                
                // Crea e mostra il messaggio di caricamento
                const loadingDiv = document.createElement("div");
                loadingDiv.id = "loading-message";
                loadingDiv.style.cssText = `
                    position: fixed;
                    top: 50%;
                    left: 50%;
                    transform: translate(-50%, -50%);
                    background: rgba(0, 0, 0, 0.9);
                    color: white;
                    padding: 30px 40px;
                    border-radius: 10px;
                    z-index: 9999;
                    text-align: center;
                    font-size: 18px;
                    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.3);
                `;
                loadingDiv.innerHTML = `
                    <div style="margin-bottom: 15px;">
                        <div style="border: 4px solid #f3f3f3; border-top: 4px solid #3498db; 
                                    border-radius: 50%; width: 40px; height: 40px; 
                                    animation: spin 1s linear infinite; margin: 0 auto;">
                        </div>
                    </div>
                    <div>Generazione del disegno in corso...</div>
                    <div style="font-size: 14px; margin-top: 10px; color: #ccc;">
                        Tra poco verrai reindirizzato alla pagina del disegno
                    </div>
                `;
                
                // Aggiungi lo stile per l'animazione dello spinner
                if (!document.getElementById("spinner-style")) {
                    const style = document.createElement("style");
                    style.id = "spinner-style";
                    style.textContent = `
                        @keyframes spin {
                            0% { transform: rotate(0deg); }
                            100% { transform: rotate(360deg); }
                        }
                    `;
                    document.head.appendChild(style);
                }
                
                document.body.appendChild(loadingDiv);
                
                // Call your PHP endpoint to run the SQL
                fetch("run_draw_json.php?id=" + id)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // Mostra messaggio di successo
                        loadingDiv.innerHTML = `
                            <div style="font-size: 24px; margin-bottom: 10px;">✓</div>
                            <div>Disegno generato con successo!</div>
                            <div style="font-size: 14px; margin-top: 10px; color: #4CAF50;">
                                Reindirizzamento in corso...
                            </div>
                        `;
            
                        // Attendi un secondo, poi invia i dati
                        setTimeout(() => {
                            loadingDiv.remove();
            
                            // Crea un form temporaneo per inviare autotag in POST
                            const form = document.createElement('form');
                            form.method = 'POST';
                            form.action = `draw/?id=${encodeURIComponent(id)}&draw_json=${encodeURIComponent(data.encodedJson)}`;
            
                            // Aggiungi autotag come campo POST nascosto
                            const inputAutotag = document.createElement('input');
                            inputAutotag.type = 'hidden';
                            inputAutotag.name = 'autotag';
                            inputAutotag.value = data.autotag;
                            form.appendChild(inputAutotag);
            
                            document.body.appendChild(form);
                            form.submit(); // invia POST + GET insieme
                        }, 1000);
                    } else {
                        // Mostra errore
                        loadingDiv.style.background = "rgba(211, 47, 47, 0.9)";
                        loadingDiv.innerHTML = `
                            <div style="font-size: 24px; margin-bottom: 10px;">✗</div>
                            <div>Errore: ${data.message}</div>
                        `;
                        setTimeout(() => loadingDiv.remove(), 3000);
                    }
                })
                .catch(err => {
                    loadingDiv.style.background = "rgba(211, 47, 47, 0.9)";
                    loadingDiv.innerHTML = `
                        <div style="font-size: 24px; margin-bottom: 10px;">✗</div>
                        <div>Richiesta fallita: ${err}</div>
                    `;
                    setTimeout(() => loadingDiv.remove(), 3000);
                });
            }
            
            // Rimuovi il messaggio quando la pagina viene caricata (es. tornando indietro)
            window.addEventListener("pageshow", function(event) {
                const loadingMessage = document.getElementById("loading-message");
                if (loadingMessage) {
                    loadingMessage.remove();
                }
            });
            
            // ============================================
            // FUNZIONI COMUNI PER GESTIONE CAMPI DINAMICI
            // ============================================
            
            function addCustomStyles() {
              if (!$('#customPlaceholderStyle').length) {
                $('head').append(`
                  <style id="customPlaceholderStyle">
                    ::placeholder {
                      color: #aaa;
                      opacity: 0.5;
                      font-size: 11px;
                      font-style: italic;
                    }
                    :-ms-input-placeholder {
                      color: #aaa;
                      opacity: 0.5;
                      font-size: 11px;
                      font-style: italic;
                    }
                    ::-ms-input-placeholder {
                      color: #aaa;
                      opacity: 0.5;
                      font-size: 11px;
                      font-style: italic;
                    }
                    .input-stepper-container {
                      position: relative;
                      display: flex;
                      width: 100%;
                    }
                    .input-stepper-container input {
                      flex-grow: 1;
                      padding-right: 60px;
                    }
                    .stepper-buttons {
                      position: absolute;
                      right: 0;
                      top: 0;
                      height: 100%;
                      display: flex;
                      flex-direction: column;
                      border-left: 1px solid #ccc;
                    }
                    .stepper-button {
                      flex: 1;
                      width: 30px;
                      border: none;
                      background: #f8f8f8;
                      cursor: pointer;
                      font-weight: bold;
                      padding: 0;
                      margin: 0;
                      display: flex;
                      align-items: center;
                      justify-content: center;
                    }
                    .stepper-button:first-child {
                      border-bottom: 1px solid #ccc;
                    }
                    .stepper-button:hover {
                      background: #e9e9e9;
                    }
                  </style>
                `);
              }
            }
            
            // Helper function per ottenere il form context dinamicamente CON RETRY
            function getFormContextFromEditors(editors, retryCount) {
              retryCount = retryCount || 0;
              
              // Prova diversi approcci per trovare il form
              
              // Approccio 1: Cerca tramite l'elemento DOM dell'editor
              for (var key in editors) {
                if (editors.hasOwnProperty(key) && editors[key]) {
                  var editor = editors[key];
                  
                  // Prova diverse proprietà dove potrebbe essere l'elemento DOM
                  var element = editor.element || editor.$element || editor.input || editor.container;
                  
                  if (element) {
                    var $element = $(element);
                    if ($element.length > 0) {
                      var $form = $element.closest('form');
                      if ($form.length > 0) {
                        console.log("Found form via editor element");
                        return $form;
                      }
                    }
                  }
                }
              }
              
              // Approccio 2: Cerca il form tramite il campo cells appena modificato
              var $recentCellsInput = $('input[data-field-name="cells"]').filter(function() {
                return $(this).is(':focus') || $(this).closest('form').is(':visible');
              }).first();
              
              if ($recentCellsInput.length > 0) {
                console.log("Found form via recent cells input");
                return $recentCellsInput.closest('form');
              }
              
              // Approccio 3: Usa l'ultimo form visibile con il campo cells
              var $forms = $('form:visible').has('input[data-field-name="cells"]');
              if ($forms.length > 0) {
                console.log("Found form via visible forms");
                return $forms.last(); // Prendi l'ultimo (probabilmente quello appena aggiunto/modificato)
              }
              
              // Se non trova e non ha ancora fatto retry, aspetta e riprova
              if (retryCount < 3) {
                console.log("Form not found, retrying in 100ms... (attempt " + (retryCount + 1) + ")");
                return 'RETRY'; // Segnale speciale per indicare che serve un retry
              }
              
              console.error("Unable to find form context after " + retryCount + " retries");
              return undefined;
            }
            
            function getFormContextFromSender(sender) {
              var fieldName = sender.getFieldName();
              
              console.log("Looking for form with field:", fieldName);
              
              // APPROCCIO 1: Cerca l'input con focus
              var $focusedInput = $('input[data-field-name="' + fieldName + '"]:focus');
              
              if ($focusedInput.length > 0) {
                console.log("Found form via focused input");
                return $focusedInput.closest('form');
              }
              
              // APPROCCIO 2: Cerca l'input che è stato modificato più recentemente
              // (verrà marcato dall'event handler che aggiungeremo)
              var $markedInput = $('input[data-field-name="' + fieldName + '"][data-just-changed="true"]');
              
              if ($markedInput.length > 0) {
                console.log("Found form via marked input");
                $markedInput.removeAttr('data-just-changed'); // Pulisci il marker
                return $markedInput.closest('form');
              }
              
              console.error("Unable to find form context from sender");
              return undefined;
            }
            
            function getFormContextFromValidation() {
              try {
                var functionName;
                
                try {
                  functionName = arguments.callee.caller.name;
                } catch(e) {
                  var stack = new Error().stack;
                  var stackLines = stack.split('\n');
                  
                  for (var i = 0; i < stackLines.length; i++) {
                    var match = stackLines[i].match(/(Form[a-zA-Z0-9]+)Validation/);
                    if (match) {
                      functionName = match[1];
                      break;
                    }
                  }
                }
                
                if (functionName) {
                  console.log("Found function name for validation:", functionName);
                  
                  // RIMUOVI "Validation" se presente
                  var formId = functionName.replace(/Validation$/, '');
                  console.log("Looking for form ID:", formId);
                  
                  // Cerca il form per ID
                  var $form = $('#' + formId);
                  if ($form.length > 0 && $form.is('form')) {
                    console.log("Found form by ID:", formId);
                    return $form;
                  }
                  
                  // Cerca un form che contiene input con quell'ID come prefisso
                  $form = $('form').filter(function() {
                    return $(this).find('input[id^="' + formId + '"]').length > 0;
                  }).first();
                  
                  if ($form.length > 0) {
                    console.log("Found form by input prefix");
                    return $form;
                  }
                }
              } catch(e) {
                console.error("Error in getFormContextFromValidation:", e);
              }
              
              // FALLBACK MIGLIORATO: NON usare .first() ma cerca il form attualmente in submit
              console.warn("Using fallback - trying to find form in submit state");
              
              // Cerca un form con pulsante submit disabilitato (segno che è in submit)
              var $form = $('form:visible').has('input[name="cell_heights_edit"]').filter(function() {
                return $(this).find('button[type="submit"]:disabled, input[type="submit"]:disabled').length > 0;
              }).first();
              
              if ($form.length > 0) {
                console.log("Found form via submit button state");
                return $form;
              }
              
              // Ultimo fallback: prendi il form visibile più recente (ultimo nel DOM)
              $form = $('form:visible').has('input[name="cell_heights_edit"]').last();
              if ($form.length > 0) {
                console.log("Found form via last visible form");
                return $form;
              }
              
              return undefined;
            }
            
            function updateCellHeightsField(formContext) {
              var cellHeights = [];
              $('.cell-height-input', formContext).each(function() {
                var val = $(this).val();
                if (val && /^[0-9]+$/.test(val)) {
                  cellHeights.push(val);
                }
              });
              
              var cellHeightsString = cellHeights.join(',');
              $('input[name="cell_heights_edit"]', formContext).val(cellHeightsString);
              console.log("Updated cell_heights field with:", cellHeightsString);
            }
            
            function generateDynamicCellRows(cellCount, existingValues, formContext) {
              $('.dynamic-cell-row', formContext).remove();
              
              var cellsRow = $('input[data-field-name="cells"]', formContext).closest('.row');
              
              if (cellCount > 0 && cellsRow.length > 0) {
                var values = [];
                if (existingValues && typeof existingValues === 'string' && existingValues.trim() !== '') {
                  values = existingValues.split(',').map(function(v) { return v.trim(); });
                }
                
                for (var i = 0; i < cellCount; i++) {
                  var newRow = $('<div class="row dynamic-cell-row"></div>');
                  
                  var labelCol = $('<div class="form-group form-group-label col-sm-3"></div>');
                  var label = $('<label class="control-label">Altezza Cella ' + (i+1) + '</label>');
                  labelCol.append(label);
                  
                  var inputCol = $('<div class="form-group col-sm-9"></div>');
                  var inputWrapper = $('<div class="col-input" style="width:100%;max-width:100%"></div>');
                  
                  var stepperContainer = $('<div class="input-stepper-container"></div>');
                  
                  var initialValue = values[i] || '0';
                  
                  var input = $('<input type="text" class="form-control cell-height-input" data-field-name="cell_value_' + (i+1) + 
                               '" name="cell_value_' + (i+1) + '" placeholder="Solo valori numerici multipli di 1" value="' + initialValue + '">');
                  
                  var stepperButtons = $('<div class="stepper-buttons"></div>');
                  var increaseButton = $('<button type="button" class="stepper-button increase-btn">+</button>');
                  var decreaseButton = $('<button type="button" class="stepper-button decrease-btn">−</button>');
                  
                  (function(currentFormContext) {
                    increaseButton.on('click', function() {
                      var input = $(this).closest('.input-stepper-container').find('input');
                      var currentValue = parseInt(input.val()) || 0;
                      input.val(currentValue + 1);
                      input.trigger('input');
                    });
                    
                    decreaseButton.on('click', function() {
                      var input = $(this).closest('.input-stepper-container').find('input');
                      var currentValue = parseInt(input.val()) || 0;
                      var newValue = Math.max(0, currentValue - 1);
                      input.val(newValue);
                      input.trigger('input');
                    });
                    
                    input.on('input', function() {
                      var inputValue = $(this).val().trim();
                      
                      // Gestisci il caso vuoto separatamente
                      if (inputValue === '') {
                        $(this).css('border-color', '');
                        $(this).closest('.input-stepper-container').next('.numeric-error-msg').hide();
                        // Imposta 0 come default per campo vuoto
                        updateCellHeightsField(currentFormContext);
                        return;
                      }
                      
                      // Valida: solo numeri interi positivi (1 o più cifre)
                      var isValidNumber = /^[0-9]+$/.test(inputValue);
                      
                      if (!isValidNumber) {
                        $(this).css('border-color', 'red');
                        $(this).closest('.input-stepper-container').next('.numeric-error-msg').show();
                      } else {
                        $(this).css('border-color', '');
                        $(this).closest('.input-stepper-container').next('.numeric-error-msg').hide();
                      }
                      
                      updateCellHeightsField(currentFormContext);
                    });
                  })(formContext);
                  
                  stepperButtons.append(increaseButton);
                  stepperButtons.append(decreaseButton);
                  
                  var errorMsg = $('<div class="numeric-error-msg" style="color: red; display: none; font-size: 11px;">Per favore inserisci solo numeri interi positivi</div>');
                  
                  stepperContainer.append(input);
                  stepperContainer.append(stepperButtons);
                  
                  inputWrapper.append(stepperContainer);
                  inputWrapper.append(errorMsg);
                  inputCol.append(inputWrapper);
                  
                  newRow.append(labelCol);
                  newRow.append(inputCol);
                  
                  cellsRow.after(newRow);
                  cellsRow = newRow;
                }
                
                updateCellHeightsField(formContext);
              }
            }
            
            // Gestione evento copia form - MIGLIORATA per copiare i valori
            document.addEventListener('click', function (event) {
              // Controlla se è stato cliccato un pulsante con classe .js-form-copy
              if (!event.target.closest('.js-form-copy')) return;
            
              const clickedButton = event.target.closest('.js-form-copy');
              const sourceForm = clickedButton.closest('form');
            
              let sourceCellCount = 0;
              let sourceCellHeights = '';
            
              if (sourceForm) {
                const sourceCellsInput = sourceForm.querySelector('input[data-field-name="cells"]');
                const sourceCellHeightsInput = sourceForm.querySelector('input[name="cell_heights_edit"]');
            
                if (sourceCellsInput) {
                  sourceCellCount = parseInt(sourceCellsInput.value) || 0;
                }
            
                if (sourceCellHeightsInput) {
                  sourceCellHeights = sourceCellHeightsInput.value || '';
                }
            
                // Se cell_heights è vuoto, raccogli dai campi dinamici
                if (!sourceCellHeights && sourceCellCount > 0) {
                  const heights = [];
                  sourceForm.querySelectorAll('.cell-height-input').forEach(input => {
                    heights.push(input.value || '0');
                  });
                  sourceCellHeights = heights.join(',');
                }
            
                console.log("Copying form with cells:", sourceCellCount, "heights:", sourceCellHeights);
              }
            
              // Attendi un po' prima di reinizializzare i form duplicati
              setTimeout(() => {
                const allForms = document.querySelectorAll('.form-horizontal');
            
                allForms.forEach(form => {
                  const cellsInput = form.querySelector('input[data-field-name="cells"]');
                  if (cellsInput) {
                    const cellCount = parseInt(cellsInput.value) || 0;
                    const dynamicRows = form.querySelectorAll('.dynamic-cell-row');
            
                    if (cellCount > 0 && dynamicRows.length === 0) {
                      console.log("Reinitializing copied form with values:", sourceCellHeights);
                      // Usa i valori del form sorgente
                      generateDynamicCellRows(cellCount, sourceCellHeights, form);
                    }
                  }
                });
              }, 500);
            });
            </script>








            
            
             <style>
                    .special-insert-section-wrapper h6 {
                        text-align: left;
                        color: black;
                    }
                    
                    .special-insert-inline-row {
                        display: flex;
                        justify-content: flex-end;
                        gap: 13px;
                        margin-left: 150px;
                        align-items: baseline;
                        margin-bottom: 5px;
                    }
                    
                    .special-insert-inline-row label {
                        min-width: 60px;
                    }
                    
                    .hidden {
                display: none !important;
            }
            
            #spec_numero_col_custom.hidden,
            #spec_numero_row_custom.hidden {
                visibility: hidden;
                width: 0;
                padding: 0;
                margin: 0;
            }
                </style>
                
                
                <script>
                function injectSpecialInsertCustomFields(formContext) {
                console.log("=== INJECT SPECIAL INSERT FIELDS ===");
                
                var $form = formContext ? $(formContext) : $(document);
                
                // Genera un ID univoco per questo form
                var formId = $form.attr('id') || 'form_' + Date.now() + '_' + Math.random().toString(36).substr(2, 9);
                
                // Controlla se già iniettato IN QUESTO FORM
                if ($form.find('.special-insert-section-wrapper').length > 0) {
                    console.log("⚠️ Già iniettato in questo form");
                    return true;
                }
                
                var checkboxInput = $form.find('input[name*="check_special_insert_edit"], input[id*="check_special_insert_edit"]')[0];
                
                console.log("������ Checkbox trovato:", checkboxInput ? "SI" : "NO");
                
                if (checkboxInput) {
                    console.log("  - Name:", checkboxInput.name);
                    console.log("  - ID:", checkboxInput.id);
                    console.log("  - Form ID:", formId);
                    
                    var checkboxRow = checkboxInput.closest(".row");
                    console.log("������ Riga checkbox trovata:", checkboxRow ? "SI" : "NO");
                    
                    if (checkboxRow) {
                        var wrapper = document.createElement("div");
                        wrapper.className = "special-insert-section-wrapper";
                        wrapper.setAttribute('data-form-id', formId);
                        wrapper.innerHTML = `
                            <h6><i class="fa fa-cog"></i> Inserimento Speciale 3D</h6>
                            <div class="special-insert-checkbox-container"></div>
                            <div class="special-insert-custom-fields hidden">
                                <!-- COLONNA -->
                                <div class="special-insert-inline-row">
                                    <label>Inserisci</label>
                                    <select class="form-control spec-posizione-col" data-form-id="${formId}">
                                        <option value="">--</option>
                                        <option value="prima">prima</option>
                                        <option value="dopo">dopo</option>
                                        <option value="manuale">manuale</option>
                                    </select>
                                    <label>di colonna</label>
                                    <input type="number" class="form-control spec-numero-col" data-form-id="${formId}" min="1" placeholder="N°">
                                </div>
                                
                                <!-- RIGA -->
                                <div class="special-insert-inline-row" style="margin-bottom: 10px;">
                                    <label>Inserisci</label>
                                    <select class="form-control spec-posizione-row" data-form-id="${formId}">
                                        <option value="">--</option>
                                        <option value="prima">prima</option>
                                        <option value="dopo">dopo</option>
                                        <option value="manuale">manuale</option>
                                    </select>
                                    <label>di riga</label>
                                    <input type="number" class="form-control spec-numero-row" data-form-id="${formId}" min="1" placeholder="N°">
                                </div>
                            </div>
                        `;
                        
                        checkboxRow.parentNode.insertBefore(wrapper, checkboxRow);
                        wrapper.querySelector('.special-insert-checkbox-container').appendChild(checkboxRow);
                        
                        setupCustomFieldsListeners($form);
                        
                        console.log("✅ Campi custom iniettati per form:", formId);
                        return true;
                    }
                }
                
                console.log("⏳ Checkbox non trovato, riprovo...");
                return false;
            }
                
            function setupCustomFieldsListeners($form) {
                var posColField = $form.find('.spec-posizione-col')[0];
                var numColField = $form.find('.spec-numero-col')[0];
                var posRowField = $form.find('.spec-posizione-row')[0];
                var numRowField = $form.find('.spec-numero-row')[0];
                
                if (posColField && numColField && posRowField && numRowField) {
                    // Quando cambia la posizione colonna
                    $(posColField).on("change", function() {
                        handlePosizioneChange('colonna', posColField.value, $form);
                        composeSpecialInsertJSON($form);
                    });
                    
                    $(numColField).on("input", function() {
                        composeSpecialInsertJSON($form);
                    });
                    
                    // Quando cambia la posizione riga
                    $(posRowField).on("change", function() {
                        handlePosizioneChange('riga', posRowField.value, $form);
                        composeSpecialInsertJSON($form);
                    });
                    
                    $(numRowField).on("input", function() {
                        composeSpecialInsertJSON($form);
                    });
                    
                    console.log("✅ Event listeners aggiunti per form:", $form.attr('id'));
                }
            }
                
            function handlePosizioneChange(tipo, posizione, $form) {
                if (tipo === 'colonna') {
                    var numColField = $form.find('.spec-numero-col')[0];
                    var $columnInput = $form.find('input[data-field-name="column_no"]');
                    var $columnError = $columnInput.closest('.col-input').next('.error-message, .text-danger');
                    
                    if (posizione === 'manuale') {
                        // Disabilita campo numero custom, riabilita column_no principale
                        numColField.disabled = true;
                        numColField.value = '';
                        $(numColField).hide();
                        
                        // Riabilita campo principale
                        $columnInput.prop('disabled', false);
                        if ($columnError.length > 0) {
                            $columnError.hide();
                        }
                        
                        console.log("������ Modalità MANUALE colonna per form:", $form.attr('id'));
                    } else if (posizione === 'prima' || posizione === 'dopo') {
                        // Abilita campo numero custom, disabilita column_no principale
                        numColField.disabled = false;
                        $(numColField).show();
                        
                        // Disabilita campo principale
                        $columnInput.prop('disabled', true);
                        $columnInput.val('');
                        if ($columnError.length > 0) {
                            $columnError.show();
                        }
                    } else {
                        // Vuoto: riabilita column_no, disabilita custom
                        numColField.disabled = true;
                        numColField.value = '';
                        $(numColField).show();
                        
                        $columnInput.prop('disabled', false);
                        if ($columnError.length > 0) {
                            $columnError.hide();
                        }
                    }
                } else if (tipo === 'riga') {
                    var numRowField = $form.find('.spec-numero-row')[0];
                    var $rowInput = $form.find('input[data-field-name="row_no"]');
                    var $rowError = $rowInput.closest('.col-input').next('.error-message, .text-danger');
                    
                    if (posizione === 'manuale') {
                        // Disabilita campo numero custom, riabilita row_no principale
                        numRowField.disabled = true;
                        numRowField.value = '';
                        $(numRowField).hide();
                        
                        // Riabilita campo principale
                        $rowInput.prop('disabled', false);
                        if ($rowError.length > 0) {
                            $rowError.hide();
                        }
                        
                        console.log("������ Modalità MANUALE riga per form:", $form.attr('id'));
                    } else if (posizione === 'prima' || posizione === 'dopo') {
                        // Abilita campo numero custom, disabilita row_no principale
                        numRowField.disabled = false;
                        $(numRowField).show();
                        
                        // Disabilita campo principale
                        $rowInput.prop('disabled', true);
                        $rowInput.val('');
                        if ($rowError.length > 0) {
                            $rowError.show();
                        }
                    } else {
                        // Vuoto: riabilita row_no, disabilita custom
                        numRowField.disabled = true;
                        numRowField.value = '';
                        $(numRowField).show();
                        
                        $rowInput.prop('disabled', false);
                        if ($rowError.length > 0) {
                            $rowError.hide();
                        }
                    }
                }
            }
            
            function composeSpecialInsertJSON($form) {
                var posCol = $form.find('.spec-posizione-col').val();
                var numCol = $form.find('.spec-numero-col').val();
                var posRow = $form.find('.spec-posizione-row').val();
                var numRow = $form.find('.spec-numero-row').val();
                
                var hiddenField = $form.find('input[name*="special_insert_data_edit"]')[0];
                
                // Se tutti vuoti, reset
                if (!posCol && !numCol && !posRow && !numRow) {
                    if (hiddenField) hiddenField.value = '';
                    return;
                }
                
                // Validazione: tutti devono essere compilati (tranne numero se è manuale)
                var colValid = posCol && (posCol === 'manuale' || numCol);
                var rowValid = posRow && (posRow === 'manuale' || numRow);
                
                if (!colValid || !rowValid) {
                    console.warn("⚠️ Campi incompleti");
                    if (hiddenField) hiddenField.value = '';
                    return;
                }
                
                // Componi JSON
                var colData = {
                    posizione: posCol,
                    tipo: "colonna"
                };
                
                var rowData = {
                    posizione: posRow,
                    tipo: "riga"
                };
                
                // Aggiungi numero solo se NON è manuale
                if (posCol !== 'manuale') {
                    colData.numero = parseInt(numCol);
                }
                
                if (posRow !== 'manuale') {
                    rowData.numero = parseInt(numRow);
                }
                
                var jsonArray = [colData, rowData];
                
                if (hiddenField) {
                    hiddenField.value = JSON.stringify(jsonArray);
                    console.log("✅ JSON array salvato per form:", $form.attr('id'), JSON.stringify(jsonArray));
                }
            }
                
            function toggleSpecialInsertCustomFields(show, $form) {
                var container = $form.find('.special-insert-custom-fields')[0];
                
                if (container) {
                    if (show) {
                        $(container).removeClass("hidden");
                        console.log("������️ Campi custom MOSTRATI per form:", $form.attr('id'));
                    } else {
                        $(container).addClass("hidden");
                        console.log("������️ Campi custom NASCOSTI per form:", $form.attr('id'));
                        
                        // Reset valori
                        $form.find('.spec-posizione-col').val("");
                        $form.find('.spec-numero-col').val("");
                        $form.find('.spec-posizione-row').val("");
                        $form.find('.spec-numero-row').val("");
                    }
                } else {
                    console.log("⚠️ Container non trovato per toggle");
                    }
                }
                </script>
            EOD;
        }
        
        protected function doGetCustomTemplate($type, $part, $mode, &$result, &$params)
        {
            if ($part == PagePart::RecordCard && $mode == PageMode::View) {
            
                 $st_pk = GetApplication()->GetGETValue('pk0');
                  $sql = "SELECT 
                    id, 
                    auto_tag, 
                    workorder_ponum, 
                    ST_X(geolocation) AS latitude, 
                    ST_Y(geolocation) AS longitude 
                FROM 
                    scf.scaffolding 
                WHERE 
                    id = %d";
                  $this->GetConnection()->ExecQueryToArray(sprintf($sql, $st_pk), $resultarr);
                  $params['sc'] = $resultarr[0];
                  $result = 'map.tpl';
            }
            
            
            if ($part == PagePart::Grid && $mode == PageMode::PrintOneRecord){
                      $st_pk = GetApplication()->GetGETValue('pk0');
                      $sql = "SELECT s.*, c.contractor, c.logo_url, p.cognome || ' ' ||p.nome AS prep,
                      (SELECT EXISTS (
                                SELECT 1
                                FROM scf.scf_documents
                                WHERE project = TRUE
                                  AND s_id = %d
                            )) as project_exist
                      from scf.scaffolding s LEFT JOIN x.x_preposto p ON p.id = s.responsible_id  
                      left join x.contractor c on c.scaffolding_prefix = s.supplier_prefix
                      WHERE s.id = %d;";
                      $this->GetConnection()->ExecQueryToArray(sprintf($sql, $st_pk, $st_pk), $res);
                      $params['scaf'] = $res[0];
            
            
                      $sql = "SELECT scr.*, ms.description code FROM scf.scaffolding_state scr left join x.montsmont ms on ms.code = scr.montsmont 
                           WHERE scr.scaffolding_id = %d and scr.montsmont not in ('CTRL','PREP','BUDG') order by scr.dte_status, scr.id desc;";
                          
                            
                      $this->GetConnection()->ExecQueryToArray(sprintf($sql, $st_pk), $changes);
                      $params['states'] = $changes;
                      
                      
                      
                      if(empty($changes)){
                         echo "<script>
                            alert('Nessuno stato registrato, Pimus non disponibile.');
                            window.close();
                            </script>";
                            exit;        
                      }
                      $params['changes'] = $changes[count($changes) - 1];
                      
                      $sql = "SELECT s.is_usable, state.dte_usable FROM scf.scaffolding s
                            LEFT JOIN 
                            (SELECT ss.scaffolding_id ,ss.dte_usable FROM scf.scaffolding_state ss 
                            WHERE ss.scaffolding_id = %d and ss.is_usable = true
                            ORDER BY id DESC 
                            LIMIT 1) AS state ON state.scaffolding_id = s.id
                            WHERE id = %d;";
                      $this->GetConnection()->ExecQueryToArray(sprintf($sql, $st_pk,$st_pk), $usability);
                      $params['usability'] = $usability[0];
                      
                      
                      $sql = "select count(*) from scf.scaffolding_column sc where sc.scaffolding_state_id = %d;";
                      $this->GetConnection()->ExecQueryToArray(sprintf($sql, $changes[0]['id']), $num_col);
                      if($num_col[0]['count'] === '0'){
                                    echo "<script>
                                    alert('Nessuna colonna registrata nello stato più recente, Pimus non disponibile.');
                                    history.back();
                                    </script>";                      
                      }
                      
                      $query = "SELECT column_no, row_no, auto_total_height, cell_heights,width_mm, depth_mm 
                      FROM scf.scaffolding_column 
                      WHERE scaffolding_state_id = %d 
                      ORDER BY column_no, row_no";
                      $this->GetConnection()->ExecQueryToArray(sprintf($sql, $changes[0]['id']), $scaffolding_columns);
                      $params['scaffolding_columns'] = $scaffolding_columns; 
                      
                      $query = "select * from scf.max_xyz_scf_status where scaffolding_state_id = %d;";
                     $this->GetConnection()->ExecQueryToArray(sprintf($sql, $changes[0]['id']), $scaffolding_xyz);
                     $params['scaffolding_xyz'] = $scaffolding_xyz; 
              
                     $query = "select TO_CHAR(ss.dte_status, 'DD-Month-YYYY') AS formatted_date 
                        from scf.scaffolding s
                        left join scf.scaffolding_state ss on ss.scaffolding_id = s.id
                        where ss.scaffolding_id = 550 and ss.montsmont = 'MONT';";
                         
                     $this->GetConnection()->ExecQueryToArray(sprintf($query, $st_pk), $mont_date);
                     $params['mont_date'] = $mont_date[0]['formatted_date'];
            
            
                      //draw json
                      $query = "CALL scf.ss_column_to_json(".$changes[0]['id'].")";
                      $this->GetConnection()->ExecSQL($query);
                      
                      //wait 1 second
                      sleep(1);
                      
                      $query = "select draw_json
                      from scf.scaffolding_state 
                      where id = %d";
                         
                      $this->GetConnection()->ExecQueryToArray(sprintf($query, $changes[count($changes) - 1]['id']), $json);
                      $params['draw_json'] = $json[0]['draw_json'];
              
              
            
                      $result = 'pimus.tpl';
            }
            
            if ($part == PagePart::GridRow && $mode == PageMode::ViewAll) {
                 $result = 'single_row_scaff.tpl';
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
            $sql = "SELECT DISTINCT eq_section FROM scf.scaffolding;";
            $this->GetConnection()->ExecQueryToArray($sql, $plants);
            
            $sql = "SELECT DISTINCT eq_fun_loc FROM scf.scaffolding;";
            $this->GetConnection()->ExecQueryToArray($sql, $funlocs);
            
            // Transform the result into an associative array if not empty
            $options = [];
            if (!empty($plants)) {
                foreach ($plants as $plant) {
                    $eqSectionValue = $plant['eq_section'];
                    $options[$eqSectionValue] = FilterCondition::equals($eqSectionValue);
                }
            
                // Apply the filter
                $columnFilter->setOptionsFor('eq_section', $options, false);
            }
            
            // Do the same for funlocs
            $options = [];
            if (!empty($funlocs)) {
                foreach ($funlocs as $funloc) {
                    $funlocvalue = $funloc['eq_fun_loc'];
                    $options[$funlocvalue] = FilterCondition::equals($funlocvalue);
                }
            
                $columnFilter->setOptionsFor('eq_fun_loc', $options, false);
            }
        }
    
        protected function doPrepareFilterBuilder(FilterBuilder $filterBuilder, FixedKeysArray $columns)
        {
    
        }
    
        protected function doGetSelectionFilters(FixedKeysArray $columns, &$result)
        {
    
        }
    
        protected function doGetCustomFormLayout($mode, FixedKeysArray $columns, FormLayout $layout)
        {
            if ($mode=='insert') {                     
              $layout->setMode(FormLayoutMode::VERTICAL);          
              $layout->enableTabs(FormTabsStyle::TABS);       
              
              $equipInfoTab = $layout->addTab('Informazioni posizione');
              $equipInfoGrp = $equipInfoTab->addGroup('Attrezzatura');
                  $equipInfoGrp->addRow()->addCol($columns['eq_section']);  
                  $equipInfoGrp->addRow()->addCol($columns['eq_object_type']);  
                  $equipInfoGrp->addRow()->addCol($columns['eq_fun_loc']);  
                  $gridInfoGrp = $equipInfoTab->addGroup('Posizione da griglia');
                  $gridInfoGrp->addRow()->addCol($columns['geolocation']);
              $generalInfoTab = $layout->addTab('Informazioni generali');
            
                  $commonInfoGroup = $generalInfoTab->addGroup('Caratteristiche generali');
                  $commonInfoGroup->addRow()->addCol($columns['suffix']);
                  $commonInfoGroup->addRow()->addCol($columns['scf_label']); 
                  $commonInfoGroup->addRow()->addCol($columns['workorder_ponum']);
                  //$commonInfoGroup->addRow()->addCol($columns['pdl']);    
                  $commonInfoGroup->addRow()->addCol($columns['supplier_prefix']); 
                  $notesGroup = $generalInfoTab->addGroup('Informazioni a corredo');
                  $notesGroup->addRow()->addCol($columns['spazio_conf']);
                  $notesGroup->addRow()->addCol($columns['int_bacino']);
                  $notesGroup->addRow()->addCol($columns['responsible_id']);
                  $notesGroup->addRow()->addCol($columns['note']); 
              
            $templateTab = $layout->addTab('Inserimento Standard');
                  $tplUseGrp = $templateTab->addGroup('Genera da template');
                  $tplUseGrp->addRow()->addCol($columns['trg_template_id']); 
                  $tplUseGrp->addRow()->addCol($columns['is_fixed_price']); 
            }
            
            
            if ($mode=='edit') {                     
              $layout->setMode(FormLayoutMode::VERTICAL);          
              $layout->enableTabs(FormTabsStyle::TABS);       
              
                    
              $equipInfoTab = $layout->addTab('Informazioni posizione');
                $equipInfoGrp = $equipInfoTab->addGroup('Attrezzatura');
                  $equipInfoGrp->addRow()->addCol($columns['eq_section']);  
                  $equipInfoGrp->addRow()->addCol($columns['eq_object_type']);  
                  $equipInfoGrp->addRow()->addCol($columns['eq_fun_loc']);
                $gridInfoGrp = $equipInfoTab->addGroup('Posizione da griglia');
                  $gridInfoGrp->addRow()->addCol($columns['geolocation']);
              
              
              $generalInfoTab = $layout->addTab('Informazioni generali');
            
                  $commonInfoGroup = $generalInfoTab->addGroup('Caratteristiche generali');
                  $commonInfoGroup->addRow()->addCol($columns['id']);
                  $commonInfoGroup->addRow()->addCol($columns['maint_event']);
                  $commonInfoGroup->addRow()->addCol($columns['suffix']);
                  $commonInfoGroup->addRow()->addCol($columns['scf_label']);
                  $commonInfoGroup->addRow()->addCol($columns['workorder_ponum']);
                  //$commonInfoGroup->addRow()->addCol($columns['pdl']);     
                  $commonInfoGroup->addRow()->addCol($columns['supplier_prefix']); 
                  $notesGroup = $generalInfoTab->addGroup('Informazioni a corredo');
                  $notesGroup->addRow()->addCol($columns['spazio_conf']);
                  $notesGroup->addRow()->addCol($columns['int_bacino']);
                  $notesGroup->addRow()->addCol($columns['responsible_id']);
                  $notesGroup->addRow()->addCol($columns['note']); 
            
            
                  
            }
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
        $Page = new scf_scaffoldingPage("scf_scaffolding", "scaffolding_register.php", GetCurrentUserPermissionsForPage("scf.scaffolding"), 'UTF-8');
        $Page->SetRecordPermission(GetCurrentUserRecordPermissionsForDataSource("scf.scaffolding"));
        GetApplication()->SetMainPage($Page);
        GetApplication()->Run();
    }
    catch(Exception $e)
    {
        ShowErrorPage($e);
    }
	

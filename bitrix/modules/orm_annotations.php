<?php

/* ORMENTITYANNOTATION:Bitrix\Bizproc\Workflow\Template\Entity\WorkflowTemplateTable */
namespace Bitrix\Bizproc\Workflow\Template\Entity {
	/**
	 * Tpl
	 * @see \Bitrix\Bizproc\Workflow\Template\Entity\WorkflowTemplateTable
	 *
	 * Custom methods:
	 * ---------------
	 *
	 * @method \int getId()
	 * @method \Bitrix\Bizproc\Workflow\Template\Tpl setId(\int|\Bitrix\Main\DB\SqlExpression $id)
	 * @method bool hasId()
	 * @method bool isIdFilled()
	 * @method bool isIdChanged()
	 * @method \string getModuleId()
	 * @method \Bitrix\Bizproc\Workflow\Template\Tpl setModuleId(\string|\Bitrix\Main\DB\SqlExpression $moduleId)
	 * @method bool hasModuleId()
	 * @method bool isModuleIdFilled()
	 * @method bool isModuleIdChanged()
	 * @method \string remindActualModuleId()
	 * @method \string requireModuleId()
	 * @method \Bitrix\Bizproc\Workflow\Template\Tpl resetModuleId()
	 * @method \Bitrix\Bizproc\Workflow\Template\Tpl unsetModuleId()
	 * @method \string fillModuleId()
	 * @method \string getEntity()
	 * @method \Bitrix\Bizproc\Workflow\Template\Tpl setEntity(\string|\Bitrix\Main\DB\SqlExpression $entity)
	 * @method bool hasEntity()
	 * @method bool isEntityFilled()
	 * @method bool isEntityChanged()
	 * @method \string remindActualEntity()
	 * @method \string requireEntity()
	 * @method \Bitrix\Bizproc\Workflow\Template\Tpl resetEntity()
	 * @method \Bitrix\Bizproc\Workflow\Template\Tpl unsetEntity()
	 * @method \string fillEntity()
	 * @method \string getDocumentType()
	 * @method \Bitrix\Bizproc\Workflow\Template\Tpl setDocumentType(\string|\Bitrix\Main\DB\SqlExpression $documentType)
	 * @method bool hasDocumentType()
	 * @method bool isDocumentTypeFilled()
	 * @method bool isDocumentTypeChanged()
	 * @method \string remindActualDocumentType()
	 * @method \string requireDocumentType()
	 * @method \Bitrix\Bizproc\Workflow\Template\Tpl resetDocumentType()
	 * @method \Bitrix\Bizproc\Workflow\Template\Tpl unsetDocumentType()
	 * @method \string fillDocumentType()
	 * @method \string getDocumentStatus()
	 * @method \Bitrix\Bizproc\Workflow\Template\Tpl setDocumentStatus(\string|\Bitrix\Main\DB\SqlExpression $documentStatus)
	 * @method bool hasDocumentStatus()
	 * @method bool isDocumentStatusFilled()
	 * @method bool isDocumentStatusChanged()
	 * @method \string remindActualDocumentStatus()
	 * @method \string requireDocumentStatus()
	 * @method \Bitrix\Bizproc\Workflow\Template\Tpl resetDocumentStatus()
	 * @method \Bitrix\Bizproc\Workflow\Template\Tpl unsetDocumentStatus()
	 * @method \string fillDocumentStatus()
	 * @method \int getAutoExecute()
	 * @method \Bitrix\Bizproc\Workflow\Template\Tpl setAutoExecute(\int|\Bitrix\Main\DB\SqlExpression $autoExecute)
	 * @method bool hasAutoExecute()
	 * @method bool isAutoExecuteFilled()
	 * @method bool isAutoExecuteChanged()
	 * @method \int remindActualAutoExecute()
	 * @method \int requireAutoExecute()
	 * @method \Bitrix\Bizproc\Workflow\Template\Tpl resetAutoExecute()
	 * @method \Bitrix\Bizproc\Workflow\Template\Tpl unsetAutoExecute()
	 * @method \int fillAutoExecute()
	 * @method \string getName()
	 * @method \Bitrix\Bizproc\Workflow\Template\Tpl setName(\string|\Bitrix\Main\DB\SqlExpression $name)
	 * @method bool hasName()
	 * @method bool isNameFilled()
	 * @method bool isNameChanged()
	 * @method \string remindActualName()
	 * @method \string requireName()
	 * @method \Bitrix\Bizproc\Workflow\Template\Tpl resetName()
	 * @method \Bitrix\Bizproc\Workflow\Template\Tpl unsetName()
	 * @method \string fillName()
	 * @method \string getDescription()
	 * @method \Bitrix\Bizproc\Workflow\Template\Tpl setDescription(\string|\Bitrix\Main\DB\SqlExpression $description)
	 * @method bool hasDescription()
	 * @method bool isDescriptionFilled()
	 * @method bool isDescriptionChanged()
	 * @method \string remindActualDescription()
	 * @method \string requireDescription()
	 * @method \Bitrix\Bizproc\Workflow\Template\Tpl resetDescription()
	 * @method \Bitrix\Bizproc\Workflow\Template\Tpl unsetDescription()
	 * @method \string fillDescription()
	 * @method array getTemplate()
	 * @method \Bitrix\Bizproc\Workflow\Template\Tpl setTemplate(array|\Bitrix\Main\DB\SqlExpression $template)
	 * @method bool hasTemplate()
	 * @method bool isTemplateFilled()
	 * @method bool isTemplateChanged()
	 * @method array remindActualTemplate()
	 * @method array requireTemplate()
	 * @method \Bitrix\Bizproc\Workflow\Template\Tpl resetTemplate()
	 * @method \Bitrix\Bizproc\Workflow\Template\Tpl unsetTemplate()
	 * @method array fillTemplate()
	 * @method array getParameters()
	 * @method \Bitrix\Bizproc\Workflow\Template\Tpl setParameters(array|\Bitrix\Main\DB\SqlExpression $parameters)
	 * @method bool hasParameters()
	 * @method bool isParametersFilled()
	 * @method bool isParametersChanged()
	 * @method array remindActualParameters()
	 * @method array requireParameters()
	 * @method \Bitrix\Bizproc\Workflow\Template\Tpl resetParameters()
	 * @method \Bitrix\Bizproc\Workflow\Template\Tpl unsetParameters()
	 * @method array fillParameters()
	 * @method array getVariables()
	 * @method \Bitrix\Bizproc\Workflow\Template\Tpl setVariables(array|\Bitrix\Main\DB\SqlExpression $variables)
	 * @method bool hasVariables()
	 * @method bool isVariablesFilled()
	 * @method bool isVariablesChanged()
	 * @method array remindActualVariables()
	 * @method array requireVariables()
	 * @method \Bitrix\Bizproc\Workflow\Template\Tpl resetVariables()
	 * @method \Bitrix\Bizproc\Workflow\Template\Tpl unsetVariables()
	 * @method array fillVariables()
	 * @method array getConstants()
	 * @method \Bitrix\Bizproc\Workflow\Template\Tpl setConstants(array|\Bitrix\Main\DB\SqlExpression $constants)
	 * @method bool hasConstants()
	 * @method bool isConstantsFilled()
	 * @method bool isConstantsChanged()
	 * @method array remindActualConstants()
	 * @method array requireConstants()
	 * @method \Bitrix\Bizproc\Workflow\Template\Tpl resetConstants()
	 * @method \Bitrix\Bizproc\Workflow\Template\Tpl unsetConstants()
	 * @method array fillConstants()
	 * @method \Bitrix\Main\Type\DateTime getModified()
	 * @method \Bitrix\Bizproc\Workflow\Template\Tpl setModified(\Bitrix\Main\Type\DateTime|\Bitrix\Main\DB\SqlExpression $modified)
	 * @method bool hasModified()
	 * @method bool isModifiedFilled()
	 * @method bool isModifiedChanged()
	 * @method \Bitrix\Main\Type\DateTime remindActualModified()
	 * @method \Bitrix\Main\Type\DateTime requireModified()
	 * @method \Bitrix\Bizproc\Workflow\Template\Tpl resetModified()
	 * @method \Bitrix\Bizproc\Workflow\Template\Tpl unsetModified()
	 * @method \Bitrix\Main\Type\DateTime fillModified()
	 * @method \boolean getIsModified()
	 * @method \Bitrix\Bizproc\Workflow\Template\Tpl setIsModified(\boolean|\Bitrix\Main\DB\SqlExpression $isModified)
	 * @method bool hasIsModified()
	 * @method bool isIsModifiedFilled()
	 * @method bool isIsModifiedChanged()
	 * @method \boolean remindActualIsModified()
	 * @method \boolean requireIsModified()
	 * @method \Bitrix\Bizproc\Workflow\Template\Tpl resetIsModified()
	 * @method \Bitrix\Bizproc\Workflow\Template\Tpl unsetIsModified()
	 * @method \boolean fillIsModified()
	 * @method \int getUserId()
	 * @method \Bitrix\Bizproc\Workflow\Template\Tpl setUserId(\int|\Bitrix\Main\DB\SqlExpression $userId)
	 * @method bool hasUserId()
	 * @method bool isUserIdFilled()
	 * @method bool isUserIdChanged()
	 * @method \int remindActualUserId()
	 * @method \int requireUserId()
	 * @method \Bitrix\Bizproc\Workflow\Template\Tpl resetUserId()
	 * @method \Bitrix\Bizproc\Workflow\Template\Tpl unsetUserId()
	 * @method \int fillUserId()
	 * @method \string getSystemCode()
	 * @method \Bitrix\Bizproc\Workflow\Template\Tpl setSystemCode(\string|\Bitrix\Main\DB\SqlExpression $systemCode)
	 * @method bool hasSystemCode()
	 * @method bool isSystemCodeFilled()
	 * @method bool isSystemCodeChanged()
	 * @method \string remindActualSystemCode()
	 * @method \string requireSystemCode()
	 * @method \Bitrix\Bizproc\Workflow\Template\Tpl resetSystemCode()
	 * @method \Bitrix\Bizproc\Workflow\Template\Tpl unsetSystemCode()
	 * @method \string fillSystemCode()
	 * @method \boolean getActive()
	 * @method \Bitrix\Bizproc\Workflow\Template\Tpl setActive(\boolean|\Bitrix\Main\DB\SqlExpression $active)
	 * @method bool hasActive()
	 * @method bool isActiveFilled()
	 * @method bool isActiveChanged()
	 * @method \boolean remindActualActive()
	 * @method \boolean requireActive()
	 * @method \Bitrix\Bizproc\Workflow\Template\Tpl resetActive()
	 * @method \Bitrix\Bizproc\Workflow\Template\Tpl unsetActive()
	 * @method \boolean fillActive()
	 * @method \string getOriginatorId()
	 * @method \Bitrix\Bizproc\Workflow\Template\Tpl setOriginatorId(\string|\Bitrix\Main\DB\SqlExpression $originatorId)
	 * @method bool hasOriginatorId()
	 * @method bool isOriginatorIdFilled()
	 * @method bool isOriginatorIdChanged()
	 * @method \string remindActualOriginatorId()
	 * @method \string requireOriginatorId()
	 * @method \Bitrix\Bizproc\Workflow\Template\Tpl resetOriginatorId()
	 * @method \Bitrix\Bizproc\Workflow\Template\Tpl unsetOriginatorId()
	 * @method \string fillOriginatorId()
	 * @method \string getOriginId()
	 * @method \Bitrix\Bizproc\Workflow\Template\Tpl setOriginId(\string|\Bitrix\Main\DB\SqlExpression $originId)
	 * @method bool hasOriginId()
	 * @method bool isOriginIdFilled()
	 * @method bool isOriginIdChanged()
	 * @method \string remindActualOriginId()
	 * @method \string requireOriginId()
	 * @method \Bitrix\Bizproc\Workflow\Template\Tpl resetOriginId()
	 * @method \Bitrix\Bizproc\Workflow\Template\Tpl unsetOriginId()
	 * @method \string fillOriginId()
	 * @method \Bitrix\Main\EO_User getUser()
	 * @method \Bitrix\Main\EO_User remindActualUser()
	 * @method \Bitrix\Main\EO_User requireUser()
	 * @method \Bitrix\Bizproc\Workflow\Template\Tpl setUser(\Bitrix\Main\EO_User $object)
	 * @method \Bitrix\Bizproc\Workflow\Template\Tpl resetUser()
	 * @method \Bitrix\Bizproc\Workflow\Template\Tpl unsetUser()
	 * @method bool hasUser()
	 * @method bool isUserFilled()
	 * @method bool isUserChanged()
	 * @method \Bitrix\Main\EO_User fillUser()
	 * @method \boolean getIsSystem()
	 * @method \Bitrix\Bizproc\Workflow\Template\Tpl setIsSystem(\boolean|\Bitrix\Main\DB\SqlExpression $isSystem)
	 * @method bool hasIsSystem()
	 * @method bool isIsSystemFilled()
	 * @method bool isIsSystemChanged()
	 * @method \boolean remindActualIsSystem()
	 * @method \boolean requireIsSystem()
	 * @method \Bitrix\Bizproc\Workflow\Template\Tpl resetIsSystem()
	 * @method \Bitrix\Bizproc\Workflow\Template\Tpl unsetIsSystem()
	 * @method \boolean fillIsSystem()
	 * @method \int getSort()
	 * @method \Bitrix\Bizproc\Workflow\Template\Tpl setSort(\int|\Bitrix\Main\DB\SqlExpression $sort)
	 * @method bool hasSort()
	 * @method bool isSortFilled()
	 * @method bool isSortChanged()
	 * @method \int remindActualSort()
	 * @method \int requireSort()
	 * @method \Bitrix\Bizproc\Workflow\Template\Tpl resetSort()
	 * @method \Bitrix\Bizproc\Workflow\Template\Tpl unsetSort()
	 * @method \int fillSort()
	 * @method \string getType()
	 * @method \Bitrix\Bizproc\Workflow\Template\Tpl setType(\string|\Bitrix\Main\DB\SqlExpression $type)
	 * @method bool hasType()
	 * @method bool isTypeFilled()
	 * @method bool isTypeChanged()
	 * @method \string remindActualType()
	 * @method \string requireType()
	 * @method \Bitrix\Bizproc\Workflow\Template\Tpl resetType()
	 * @method \Bitrix\Bizproc\Workflow\Template\Tpl unsetType()
	 * @method \string fillType()
	 * @method \Bitrix\Bizproc\Workflow\Template\EO_WorkflowTemplateSettings_Collection getTemplateSettings()
	 * @method \Bitrix\Bizproc\Workflow\Template\EO_WorkflowTemplateSettings_Collection requireTemplateSettings()
	 * @method \Bitrix\Bizproc\Workflow\Template\EO_WorkflowTemplateSettings_Collection fillTemplateSettings()
	 * @method bool hasTemplateSettings()
	 * @method bool isTemplateSettingsFilled()
	 * @method bool isTemplateSettingsChanged()
	 * @method void addToTemplateSettings(\Bitrix\Bizproc\Workflow\Template\EO_WorkflowTemplateSettings $workflowTemplateSettings)
	 * @method void removeFromTemplateSettings(\Bitrix\Bizproc\Workflow\Template\EO_WorkflowTemplateSettings $workflowTemplateSettings)
	 * @method void removeAllTemplateSettings()
	 * @method \Bitrix\Bizproc\Workflow\Template\Tpl resetTemplateSettings()
	 * @method \Bitrix\Bizproc\Workflow\Template\Tpl unsetTemplateSettings()
	 *
	 * Common methods:
	 * ---------------
	 *
	 * @property-read \Bitrix\Main\ORM\Entity $entity
	 * @property-read array $primary
	 * @property-read int $state @see \Bitrix\Main\ORM\Objectify\State
	 * @property-read \Bitrix\Main\Type\Dictionary $customData
	 * @property \Bitrix\Main\Authentication\Context $authContext
	 * @method mixed get($fieldName)
	 * @method mixed remindActual($fieldName)
	 * @method mixed require($fieldName)
	 * @method bool has($fieldName)
	 * @method bool isFilled($fieldName)
	 * @method bool isChanged($fieldName)
	 * @method \Bitrix\Bizproc\Workflow\Template\Tpl set($fieldName, $value)
	 * @method \Bitrix\Bizproc\Workflow\Template\Tpl reset($fieldName)
	 * @method \Bitrix\Bizproc\Workflow\Template\Tpl unset($fieldName)
	 * @method void addTo($fieldName, $value)
	 * @method void removeFrom($fieldName, $value)
	 * @method void removeAll($fieldName)
	 * @method \Bitrix\Main\ORM\Data\Result delete()
	 * @method mixed fill($fields = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL) flag or array of field names
	 * @method mixed[] collectValues($valuesType = \Bitrix\Main\ORM\Objectify\Values::ALL, $fieldsMask = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL)
	 * @method \Bitrix\Main\ORM\Data\AddResult|\Bitrix\Main\ORM\Data\UpdateResult|\Bitrix\Main\ORM\Data\Result save()
	 * @method static \Bitrix\Bizproc\Workflow\Template\Tpl wakeUp($data)
	 */
	class EO_WorkflowTemplate {
		/* @var \Bitrix\Bizproc\Workflow\Template\Entity\WorkflowTemplateTable */
		static public $dataClass = '\Bitrix\Bizproc\Workflow\Template\Entity\WorkflowTemplateTable';
		/**
		 * @param bool|array $setDefaultValues
		 */
		public function __construct($setDefaultValues = true) {}
	}
}
namespace Bitrix\Bizproc\Workflow\Template\Entity {
	/**
	 * EO_WorkflowTemplate_Collection
	 *
	 * Custom methods:
	 * ---------------
	 *
	 * @method \int[] getIdList()
	 * @method \string[] getModuleIdList()
	 * @method \string[] fillModuleId()
	 * @method \string[] getEntityList()
	 * @method \string[] fillEntity()
	 * @method \string[] getDocumentTypeList()
	 * @method \string[] fillDocumentType()
	 * @method \string[] getDocumentStatusList()
	 * @method \string[] fillDocumentStatus()
	 * @method \int[] getAutoExecuteList()
	 * @method \int[] fillAutoExecute()
	 * @method \string[] getNameList()
	 * @method \string[] fillName()
	 * @method \string[] getDescriptionList()
	 * @method \string[] fillDescription()
	 * @method array[] getTemplateList()
	 * @method array[] fillTemplate()
	 * @method array[] getParametersList()
	 * @method array[] fillParameters()
	 * @method array[] getVariablesList()
	 * @method array[] fillVariables()
	 * @method array[] getConstantsList()
	 * @method array[] fillConstants()
	 * @method \Bitrix\Main\Type\DateTime[] getModifiedList()
	 * @method \Bitrix\Main\Type\DateTime[] fillModified()
	 * @method \boolean[] getIsModifiedList()
	 * @method \boolean[] fillIsModified()
	 * @method \int[] getUserIdList()
	 * @method \int[] fillUserId()
	 * @method \string[] getSystemCodeList()
	 * @method \string[] fillSystemCode()
	 * @method \boolean[] getActiveList()
	 * @method \boolean[] fillActive()
	 * @method \string[] getOriginatorIdList()
	 * @method \string[] fillOriginatorId()
	 * @method \string[] getOriginIdList()
	 * @method \string[] fillOriginId()
	 * @method \Bitrix\Main\EO_User[] getUserList()
	 * @method \Bitrix\Bizproc\Workflow\Template\Entity\EO_WorkflowTemplate_Collection getUserCollection()
	 * @method \Bitrix\Main\EO_User_Collection fillUser()
	 * @method \boolean[] getIsSystemList()
	 * @method \boolean[] fillIsSystem()
	 * @method \int[] getSortList()
	 * @method \int[] fillSort()
	 * @method \string[] getTypeList()
	 * @method \string[] fillType()
	 * @method \Bitrix\Bizproc\Workflow\Template\EO_WorkflowTemplateSettings_Collection[] getTemplateSettingsList()
	 * @method \Bitrix\Bizproc\Workflow\Template\EO_WorkflowTemplateSettings_Collection getTemplateSettingsCollection()
	 * @method \Bitrix\Bizproc\Workflow\Template\EO_WorkflowTemplateSettings_Collection fillTemplateSettings()
	 *
	 * Common methods:
	 * ---------------
	 *
	 * @property-read \Bitrix\Main\ORM\Entity $entity
	 * @method void add(\Bitrix\Bizproc\Workflow\Template\Tpl $object)
	 * @method bool has(\Bitrix\Bizproc\Workflow\Template\Tpl $object)
	 * @method bool hasByPrimary($primary)
	 * @method \Bitrix\Bizproc\Workflow\Template\Tpl getByPrimary($primary)
	 * @method \Bitrix\Bizproc\Workflow\Template\Tpl[] getAll()
	 * @method bool remove(\Bitrix\Bizproc\Workflow\Template\Tpl $object)
	 * @method void removeByPrimary($primary)
	 * @method array|\Bitrix\Main\ORM\Objectify\Collection|null fill($fields = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL) flag or array of field names
	 * @method static \Bitrix\Bizproc\Workflow\Template\Entity\EO_WorkflowTemplate_Collection wakeUp($data)
	 * @method \Bitrix\Main\ORM\Data\Result save($ignoreEvents = false)
	 * @method void offsetSet() ArrayAccess
	 * @method void offsetExists() ArrayAccess
	 * @method void offsetUnset() ArrayAccess
	 * @method void offsetGet() ArrayAccess
	 * @method void rewind() Iterator
	 * @method \Bitrix\Bizproc\Workflow\Template\Tpl current() Iterator
	 * @method mixed key() Iterator
	 * @method void next() Iterator
	 * @method bool valid() Iterator
	 * @method int count() Countable
	 * @method \Bitrix\Bizproc\Workflow\Template\Entity\EO_WorkflowTemplate_Collection merge(?\Bitrix\Bizproc\Workflow\Template\Entity\EO_WorkflowTemplate_Collection $collection)
	 * @method bool isEmpty()
	 * @method array collectValues(int $valuesType = \Bitrix\Main\ORM\Objectify\Values::ALL, int $fieldsMask = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL, bool $recursive = false)
	 */
	class EO_WorkflowTemplate_Collection implements \ArrayAccess, \Iterator, \Countable {
		/* @var \Bitrix\Bizproc\Workflow\Template\Entity\WorkflowTemplateTable */
		static public $dataClass = '\Bitrix\Bizproc\Workflow\Template\Entity\WorkflowTemplateTable';
	}
}
namespace Bitrix\Bizproc\Workflow\Template\Entity {
	/**
	 * @method static EO_WorkflowTemplate_Query query()
	 * @method static EO_WorkflowTemplate_Result getByPrimary($primary, array $parameters = [])
	 * @method static EO_WorkflowTemplate_Result getById($id)
	 * @method static EO_WorkflowTemplate_Result getList(array $parameters = [])
	 * @method static EO_WorkflowTemplate_Entity getEntity()
	 * @method static \Bitrix\Bizproc\Workflow\Template\Tpl createObject($setDefaultValues = true)
	 * @method static \Bitrix\Bizproc\Workflow\Template\Entity\EO_WorkflowTemplate_Collection createCollection()
	 * @method static \Bitrix\Bizproc\Workflow\Template\Tpl wakeUpObject($row)
	 * @method static \Bitrix\Bizproc\Workflow\Template\Entity\EO_WorkflowTemplate_Collection wakeUpCollection($rows)
	 */
	class WorkflowTemplateTable extends \Bitrix\Main\ORM\Data\DataManager {}
	/**
	 * Common methods:
	 * ---------------
	 *
	 * @method EO_WorkflowTemplate_Result exec()
	 * @method \Bitrix\Bizproc\Workflow\Template\Tpl fetchObject()
	 * @method \Bitrix\Bizproc\Workflow\Template\Entity\EO_WorkflowTemplate_Collection fetchCollection()
	 */
	class EO_WorkflowTemplate_Query extends \Bitrix\Main\ORM\Query\Query {}
	/**
	 * @method \Bitrix\Bizproc\Workflow\Template\Tpl fetchObject()
	 * @method \Bitrix\Bizproc\Workflow\Template\Entity\EO_WorkflowTemplate_Collection fetchCollection()
	 */
	class EO_WorkflowTemplate_Result extends \Bitrix\Main\ORM\Query\Result {}
	/**
	 * @method \Bitrix\Bizproc\Workflow\Template\Tpl createObject($setDefaultValues = true)
	 * @method \Bitrix\Bizproc\Workflow\Template\Entity\EO_WorkflowTemplate_Collection createCollection()
	 * @method \Bitrix\Bizproc\Workflow\Template\Tpl wakeUpObject($row)
	 * @method \Bitrix\Bizproc\Workflow\Template\Entity\EO_WorkflowTemplate_Collection wakeUpCollection($rows)
	 */
	class EO_WorkflowTemplate_Entity extends \Bitrix\Main\ORM\Entity {}
}
/* ORMENTITYANNOTATION:Bitrix\Bizproc\Workflow\Entity\WorkflowInstanceTable */
namespace Bitrix\Bizproc\Workflow\Entity {
	/**
	 * EO_WorkflowInstance
	 * @see \Bitrix\Bizproc\Workflow\Entity\WorkflowInstanceTable
	 *
	 * Custom methods:
	 * ---------------
	 *
	 * @method \string getId()
	 * @method \Bitrix\Bizproc\Workflow\Entity\EO_WorkflowInstance setId(\string|\Bitrix\Main\DB\SqlExpression $id)
	 * @method bool hasId()
	 * @method bool isIdFilled()
	 * @method bool isIdChanged()
	 * @method \string getModuleId()
	 * @method \Bitrix\Bizproc\Workflow\Entity\EO_WorkflowInstance setModuleId(\string|\Bitrix\Main\DB\SqlExpression $moduleId)
	 * @method bool hasModuleId()
	 * @method bool isModuleIdFilled()
	 * @method bool isModuleIdChanged()
	 * @method \string remindActualModuleId()
	 * @method \string requireModuleId()
	 * @method \Bitrix\Bizproc\Workflow\Entity\EO_WorkflowInstance resetModuleId()
	 * @method \Bitrix\Bizproc\Workflow\Entity\EO_WorkflowInstance unsetModuleId()
	 * @method \string fillModuleId()
	 * @method \string getEntity()
	 * @method \Bitrix\Bizproc\Workflow\Entity\EO_WorkflowInstance setEntity(\string|\Bitrix\Main\DB\SqlExpression $entity)
	 * @method bool hasEntity()
	 * @method bool isEntityFilled()
	 * @method bool isEntityChanged()
	 * @method \string remindActualEntity()
	 * @method \string requireEntity()
	 * @method \Bitrix\Bizproc\Workflow\Entity\EO_WorkflowInstance resetEntity()
	 * @method \Bitrix\Bizproc\Workflow\Entity\EO_WorkflowInstance unsetEntity()
	 * @method \string fillEntity()
	 * @method \string getDocumentId()
	 * @method \Bitrix\Bizproc\Workflow\Entity\EO_WorkflowInstance setDocumentId(\string|\Bitrix\Main\DB\SqlExpression $documentId)
	 * @method bool hasDocumentId()
	 * @method bool isDocumentIdFilled()
	 * @method bool isDocumentIdChanged()
	 * @method \string remindActualDocumentId()
	 * @method \string requireDocumentId()
	 * @method \Bitrix\Bizproc\Workflow\Entity\EO_WorkflowInstance resetDocumentId()
	 * @method \Bitrix\Bizproc\Workflow\Entity\EO_WorkflowInstance unsetDocumentId()
	 * @method \string fillDocumentId()
	 * @method \int getWorkflowTemplateId()
	 * @method \Bitrix\Bizproc\Workflow\Entity\EO_WorkflowInstance setWorkflowTemplateId(\int|\Bitrix\Main\DB\SqlExpression $workflowTemplateId)
	 * @method bool hasWorkflowTemplateId()
	 * @method bool isWorkflowTemplateIdFilled()
	 * @method bool isWorkflowTemplateIdChanged()
	 * @method \int remindActualWorkflowTemplateId()
	 * @method \int requireWorkflowTemplateId()
	 * @method \Bitrix\Bizproc\Workflow\Entity\EO_WorkflowInstance resetWorkflowTemplateId()
	 * @method \Bitrix\Bizproc\Workflow\Entity\EO_WorkflowInstance unsetWorkflowTemplateId()
	 * @method \int fillWorkflowTemplateId()
	 * @method \string getWorkflow()
	 * @method \Bitrix\Bizproc\Workflow\Entity\EO_WorkflowInstance setWorkflow(\string|\Bitrix\Main\DB\SqlExpression $workflow)
	 * @method bool hasWorkflow()
	 * @method bool isWorkflowFilled()
	 * @method bool isWorkflowChanged()
	 * @method \string remindActualWorkflow()
	 * @method \string requireWorkflow()
	 * @method \Bitrix\Bizproc\Workflow\Entity\EO_WorkflowInstance resetWorkflow()
	 * @method \Bitrix\Bizproc\Workflow\Entity\EO_WorkflowInstance unsetWorkflow()
	 * @method \string fillWorkflow()
	 * @method \string getWorkflowRo()
	 * @method \Bitrix\Bizproc\Workflow\Entity\EO_WorkflowInstance setWorkflowRo(\string|\Bitrix\Main\DB\SqlExpression $workflowRo)
	 * @method bool hasWorkflowRo()
	 * @method bool isWorkflowRoFilled()
	 * @method bool isWorkflowRoChanged()
	 * @method \string remindActualWorkflowRo()
	 * @method \string requireWorkflowRo()
	 * @method \Bitrix\Bizproc\Workflow\Entity\EO_WorkflowInstance resetWorkflowRo()
	 * @method \Bitrix\Bizproc\Workflow\Entity\EO_WorkflowInstance unsetWorkflowRo()
	 * @method \string fillWorkflowRo()
	 * @method \Bitrix\Main\Type\DateTime getStarted()
	 * @method \Bitrix\Bizproc\Workflow\Entity\EO_WorkflowInstance setStarted(\Bitrix\Main\Type\DateTime|\Bitrix\Main\DB\SqlExpression $started)
	 * @method bool hasStarted()
	 * @method bool isStartedFilled()
	 * @method bool isStartedChanged()
	 * @method \Bitrix\Main\Type\DateTime remindActualStarted()
	 * @method \Bitrix\Main\Type\DateTime requireStarted()
	 * @method \Bitrix\Bizproc\Workflow\Entity\EO_WorkflowInstance resetStarted()
	 * @method \Bitrix\Bizproc\Workflow\Entity\EO_WorkflowInstance unsetStarted()
	 * @method \Bitrix\Main\Type\DateTime fillStarted()
	 * @method \int getStartedBy()
	 * @method \Bitrix\Bizproc\Workflow\Entity\EO_WorkflowInstance setStartedBy(\int|\Bitrix\Main\DB\SqlExpression $startedBy)
	 * @method bool hasStartedBy()
	 * @method bool isStartedByFilled()
	 * @method bool isStartedByChanged()
	 * @method \int remindActualStartedBy()
	 * @method \int requireStartedBy()
	 * @method \Bitrix\Bizproc\Workflow\Entity\EO_WorkflowInstance resetStartedBy()
	 * @method \Bitrix\Bizproc\Workflow\Entity\EO_WorkflowInstance unsetStartedBy()
	 * @method \int fillStartedBy()
	 * @method \Bitrix\Main\EO_User getStartedUser()
	 * @method \Bitrix\Main\EO_User remindActualStartedUser()
	 * @method \Bitrix\Main\EO_User requireStartedUser()
	 * @method \Bitrix\Bizproc\Workflow\Entity\EO_WorkflowInstance setStartedUser(\Bitrix\Main\EO_User $object)
	 * @method \Bitrix\Bizproc\Workflow\Entity\EO_WorkflowInstance resetStartedUser()
	 * @method \Bitrix\Bizproc\Workflow\Entity\EO_WorkflowInstance unsetStartedUser()
	 * @method bool hasStartedUser()
	 * @method bool isStartedUserFilled()
	 * @method bool isStartedUserChanged()
	 * @method \Bitrix\Main\EO_User fillStartedUser()
	 * @method \int getStartedEventType()
	 * @method \Bitrix\Bizproc\Workflow\Entity\EO_WorkflowInstance setStartedEventType(\int|\Bitrix\Main\DB\SqlExpression $startedEventType)
	 * @method bool hasStartedEventType()
	 * @method bool isStartedEventTypeFilled()
	 * @method bool isStartedEventTypeChanged()
	 * @method \int remindActualStartedEventType()
	 * @method \int requireStartedEventType()
	 * @method \Bitrix\Bizproc\Workflow\Entity\EO_WorkflowInstance resetStartedEventType()
	 * @method \Bitrix\Bizproc\Workflow\Entity\EO_WorkflowInstance unsetStartedEventType()
	 * @method \int fillStartedEventType()
	 * @method \int getStatus()
	 * @method \Bitrix\Bizproc\Workflow\Entity\EO_WorkflowInstance setStatus(\int|\Bitrix\Main\DB\SqlExpression $status)
	 * @method bool hasStatus()
	 * @method bool isStatusFilled()
	 * @method bool isStatusChanged()
	 * @method \int remindActualStatus()
	 * @method \int requireStatus()
	 * @method \Bitrix\Bizproc\Workflow\Entity\EO_WorkflowInstance resetStatus()
	 * @method \Bitrix\Bizproc\Workflow\Entity\EO_WorkflowInstance unsetStatus()
	 * @method \int fillStatus()
	 * @method \Bitrix\Main\Type\DateTime getModified()
	 * @method \Bitrix\Bizproc\Workflow\Entity\EO_WorkflowInstance setModified(\Bitrix\Main\Type\DateTime|\Bitrix\Main\DB\SqlExpression $modified)
	 * @method bool hasModified()
	 * @method bool isModifiedFilled()
	 * @method bool isModifiedChanged()
	 * @method \Bitrix\Main\Type\DateTime remindActualModified()
	 * @method \Bitrix\Main\Type\DateTime requireModified()
	 * @method \Bitrix\Bizproc\Workflow\Entity\EO_WorkflowInstance resetModified()
	 * @method \Bitrix\Bizproc\Workflow\Entity\EO_WorkflowInstance unsetModified()
	 * @method \Bitrix\Main\Type\DateTime fillModified()
	 * @method \string getOwnerId()
	 * @method \Bitrix\Bizproc\Workflow\Entity\EO_WorkflowInstance setOwnerId(\string|\Bitrix\Main\DB\SqlExpression $ownerId)
	 * @method bool hasOwnerId()
	 * @method bool isOwnerIdFilled()
	 * @method bool isOwnerIdChanged()
	 * @method \string remindActualOwnerId()
	 * @method \string requireOwnerId()
	 * @method \Bitrix\Bizproc\Workflow\Entity\EO_WorkflowInstance resetOwnerId()
	 * @method \Bitrix\Bizproc\Workflow\Entity\EO_WorkflowInstance unsetOwnerId()
	 * @method \string fillOwnerId()
	 * @method \Bitrix\Main\Type\DateTime getOwnedUntil()
	 * @method \Bitrix\Bizproc\Workflow\Entity\EO_WorkflowInstance setOwnedUntil(\Bitrix\Main\Type\DateTime|\Bitrix\Main\DB\SqlExpression $ownedUntil)
	 * @method bool hasOwnedUntil()
	 * @method bool isOwnedUntilFilled()
	 * @method bool isOwnedUntilChanged()
	 * @method \Bitrix\Main\Type\DateTime remindActualOwnedUntil()
	 * @method \Bitrix\Main\Type\DateTime requireOwnedUntil()
	 * @method \Bitrix\Bizproc\Workflow\Entity\EO_WorkflowInstance resetOwnedUntil()
	 * @method \Bitrix\Bizproc\Workflow\Entity\EO_WorkflowInstance unsetOwnedUntil()
	 * @method \Bitrix\Main\Type\DateTime fillOwnedUntil()
	 * @method \Bitrix\Bizproc\Workflow\WorkflowState getState()
	 * @method \Bitrix\Bizproc\Workflow\WorkflowState remindActualState()
	 * @method \Bitrix\Bizproc\Workflow\WorkflowState requireState()
	 * @method \Bitrix\Bizproc\Workflow\Entity\EO_WorkflowInstance setState(\Bitrix\Bizproc\Workflow\WorkflowState $object)
	 * @method \Bitrix\Bizproc\Workflow\Entity\EO_WorkflowInstance resetState()
	 * @method \Bitrix\Bizproc\Workflow\Entity\EO_WorkflowInstance unsetState()
	 * @method bool hasState()
	 * @method bool isStateFilled()
	 * @method bool isStateChanged()
	 * @method \Bitrix\Bizproc\Workflow\WorkflowState fillState()
	 * @method \Bitrix\Bizproc\Workflow\Template\Tpl getTemplate()
	 * @method \Bitrix\Bizproc\Workflow\Template\Tpl remindActualTemplate()
	 * @method \Bitrix\Bizproc\Workflow\Template\Tpl requireTemplate()
	 * @method \Bitrix\Bizproc\Workflow\Entity\EO_WorkflowInstance setTemplate(\Bitrix\Bizproc\Workflow\Template\Tpl $object)
	 * @method \Bitrix\Bizproc\Workflow\Entity\EO_WorkflowInstance resetTemplate()
	 * @method \Bitrix\Bizproc\Workflow\Entity\EO_WorkflowInstance unsetTemplate()
	 * @method bool hasTemplate()
	 * @method bool isTemplateFilled()
	 * @method bool isTemplateChanged()
	 * @method \Bitrix\Bizproc\Workflow\Template\Tpl fillTemplate()
	 *
	 * Common methods:
	 * ---------------
	 *
	 * @property-read \Bitrix\Main\ORM\Entity $entity
	 * @property-read array $primary
	 * @property-read int $state @see \Bitrix\Main\ORM\Objectify\State
	 * @property-read \Bitrix\Main\Type\Dictionary $customData
	 * @property \Bitrix\Main\Authentication\Context $authContext
	 * @method mixed get($fieldName)
	 * @method mixed remindActual($fieldName)
	 * @method mixed require($fieldName)
	 * @method bool has($fieldName)
	 * @method bool isFilled($fieldName)
	 * @method bool isChanged($fieldName)
	 * @method \Bitrix\Bizproc\Workflow\Entity\EO_WorkflowInstance set($fieldName, $value)
	 * @method \Bitrix\Bizproc\Workflow\Entity\EO_WorkflowInstance reset($fieldName)
	 * @method \Bitrix\Bizproc\Workflow\Entity\EO_WorkflowInstance unset($fieldName)
	 * @method void addTo($fieldName, $value)
	 * @method void removeFrom($fieldName, $value)
	 * @method void removeAll($fieldName)
	 * @method \Bitrix\Main\ORM\Data\Result delete()
	 * @method mixed fill($fields = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL) flag or array of field names
	 * @method mixed[] collectValues($valuesType = \Bitrix\Main\ORM\Objectify\Values::ALL, $fieldsMask = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL)
	 * @method \Bitrix\Main\ORM\Data\AddResult|\Bitrix\Main\ORM\Data\UpdateResult|\Bitrix\Main\ORM\Data\Result save()
	 * @method static \Bitrix\Bizproc\Workflow\Entity\EO_WorkflowInstance wakeUp($data)
	 */
	class EO_WorkflowInstance {
		/* @var \Bitrix\Bizproc\Workflow\Entity\WorkflowInstanceTable */
		static public $dataClass = '\Bitrix\Bizproc\Workflow\Entity\WorkflowInstanceTable';
		/**
		 * @param bool|array $setDefaultValues
		 */
		public function __construct($setDefaultValues = true) {}
	}
}
namespace Bitrix\Bizproc\Workflow\Entity {
	/**
	 * EO_WorkflowInstance_Collection
	 *
	 * Custom methods:
	 * ---------------
	 *
	 * @method \string[] getIdList()
	 * @method \string[] getModuleIdList()
	 * @method \string[] fillModuleId()
	 * @method \string[] getEntityList()
	 * @method \string[] fillEntity()
	 * @method \string[] getDocumentIdList()
	 * @method \string[] fillDocumentId()
	 * @method \int[] getWorkflowTemplateIdList()
	 * @method \int[] fillWorkflowTemplateId()
	 * @method \string[] getWorkflowList()
	 * @method \string[] fillWorkflow()
	 * @method \string[] getWorkflowRoList()
	 * @method \string[] fillWorkflowRo()
	 * @method \Bitrix\Main\Type\DateTime[] getStartedList()
	 * @method \Bitrix\Main\Type\DateTime[] fillStarted()
	 * @method \int[] getStartedByList()
	 * @method \int[] fillStartedBy()
	 * @method \Bitrix\Main\EO_User[] getStartedUserList()
	 * @method \Bitrix\Bizproc\Workflow\Entity\EO_WorkflowInstance_Collection getStartedUserCollection()
	 * @method \Bitrix\Main\EO_User_Collection fillStartedUser()
	 * @method \int[] getStartedEventTypeList()
	 * @method \int[] fillStartedEventType()
	 * @method \int[] getStatusList()
	 * @method \int[] fillStatus()
	 * @method \Bitrix\Main\Type\DateTime[] getModifiedList()
	 * @method \Bitrix\Main\Type\DateTime[] fillModified()
	 * @method \string[] getOwnerIdList()
	 * @method \string[] fillOwnerId()
	 * @method \Bitrix\Main\Type\DateTime[] getOwnedUntilList()
	 * @method \Bitrix\Main\Type\DateTime[] fillOwnedUntil()
	 * @method \Bitrix\Bizproc\Workflow\WorkflowState[] getStateList()
	 * @method \Bitrix\Bizproc\Workflow\Entity\EO_WorkflowInstance_Collection getStateCollection()
	 * @method \Bitrix\Bizproc\Workflow\Entity\EO_WorkflowState_Collection fillState()
	 * @method \Bitrix\Bizproc\Workflow\Template\Tpl[] getTemplateList()
	 * @method \Bitrix\Bizproc\Workflow\Entity\EO_WorkflowInstance_Collection getTemplateCollection()
	 * @method \Bitrix\Bizproc\Workflow\Template\Entity\EO_WorkflowTemplate_Collection fillTemplate()
	 *
	 * Common methods:
	 * ---------------
	 *
	 * @property-read \Bitrix\Main\ORM\Entity $entity
	 * @method void add(\Bitrix\Bizproc\Workflow\Entity\EO_WorkflowInstance $object)
	 * @method bool has(\Bitrix\Bizproc\Workflow\Entity\EO_WorkflowInstance $object)
	 * @method bool hasByPrimary($primary)
	 * @method \Bitrix\Bizproc\Workflow\Entity\EO_WorkflowInstance getByPrimary($primary)
	 * @method \Bitrix\Bizproc\Workflow\Entity\EO_WorkflowInstance[] getAll()
	 * @method bool remove(\Bitrix\Bizproc\Workflow\Entity\EO_WorkflowInstance $object)
	 * @method void removeByPrimary($primary)
	 * @method array|\Bitrix\Main\ORM\Objectify\Collection|null fill($fields = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL) flag or array of field names
	 * @method static \Bitrix\Bizproc\Workflow\Entity\EO_WorkflowInstance_Collection wakeUp($data)
	 * @method \Bitrix\Main\ORM\Data\Result save($ignoreEvents = false)
	 * @method void offsetSet() ArrayAccess
	 * @method void offsetExists() ArrayAccess
	 * @method void offsetUnset() ArrayAccess
	 * @method void offsetGet() ArrayAccess
	 * @method void rewind() Iterator
	 * @method \Bitrix\Bizproc\Workflow\Entity\EO_WorkflowInstance current() Iterator
	 * @method mixed key() Iterator
	 * @method void next() Iterator
	 * @method bool valid() Iterator
	 * @method int count() Countable
	 * @method \Bitrix\Bizproc\Workflow\Entity\EO_WorkflowInstance_Collection merge(?\Bitrix\Bizproc\Workflow\Entity\EO_WorkflowInstance_Collection $collection)
	 * @method bool isEmpty()
	 * @method array collectValues(int $valuesType = \Bitrix\Main\ORM\Objectify\Values::ALL, int $fieldsMask = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL, bool $recursive = false)
	 */
	class EO_WorkflowInstance_Collection implements \ArrayAccess, \Iterator, \Countable {
		/* @var \Bitrix\Bizproc\Workflow\Entity\WorkflowInstanceTable */
		static public $dataClass = '\Bitrix\Bizproc\Workflow\Entity\WorkflowInstanceTable';
	}
}
namespace Bitrix\Bizproc\Workflow\Entity {
	/**
	 * @method static EO_WorkflowInstance_Query query()
	 * @method static EO_WorkflowInstance_Result getByPrimary($primary, array $parameters = [])
	 * @method static EO_WorkflowInstance_Result getById($id)
	 * @method static EO_WorkflowInstance_Result getList(array $parameters = [])
	 * @method static EO_WorkflowInstance_Entity getEntity()
	 * @method static \Bitrix\Bizproc\Workflow\Entity\EO_WorkflowInstance createObject($setDefaultValues = true)
	 * @method static \Bitrix\Bizproc\Workflow\Entity\EO_WorkflowInstance_Collection createCollection()
	 * @method static \Bitrix\Bizproc\Workflow\Entity\EO_WorkflowInstance wakeUpObject($row)
	 * @method static \Bitrix\Bizproc\Workflow\Entity\EO_WorkflowInstance_Collection wakeUpCollection($rows)
	 */
	class WorkflowInstanceTable extends \Bitrix\Main\ORM\Data\DataManager {}
	/**
	 * Common methods:
	 * ---------------
	 *
	 * @method EO_WorkflowInstance_Result exec()
	 * @method \Bitrix\Bizproc\Workflow\Entity\EO_WorkflowInstance fetchObject()
	 * @method \Bitrix\Bizproc\Workflow\Entity\EO_WorkflowInstance_Collection fetchCollection()
	 */
	class EO_WorkflowInstance_Query extends \Bitrix\Main\ORM\Query\Query {}
	/**
	 * @method \Bitrix\Bizproc\Workflow\Entity\EO_WorkflowInstance fetchObject()
	 * @method \Bitrix\Bizproc\Workflow\Entity\EO_WorkflowInstance_Collection fetchCollection()
	 */
	class EO_WorkflowInstance_Result extends \Bitrix\Main\ORM\Query\Result {}
	/**
	 * @method \Bitrix\Bizproc\Workflow\Entity\EO_WorkflowInstance createObject($setDefaultValues = true)
	 * @method \Bitrix\Bizproc\Workflow\Entity\EO_WorkflowInstance_Collection createCollection()
	 * @method \Bitrix\Bizproc\Workflow\Entity\EO_WorkflowInstance wakeUpObject($row)
	 * @method \Bitrix\Bizproc\Workflow\Entity\EO_WorkflowInstance_Collection wakeUpCollection($rows)
	 */
	class EO_WorkflowInstance_Entity extends \Bitrix\Main\ORM\Entity {}
}
/* ORMENTITYANNOTATION:Bitrix\Bizproc\Workflow\Entity\WorkflowStateTable */
namespace Bitrix\Bizproc\Workflow\Entity {
	/**
	 * WorkflowState
	 * @see \Bitrix\Bizproc\Workflow\Entity\WorkflowStateTable
	 *
	 * Custom methods:
	 * ---------------
	 *
	 * @method \string getId()
	 * @method \Bitrix\Bizproc\Workflow\WorkflowState setId(\string|\Bitrix\Main\DB\SqlExpression $id)
	 * @method bool hasId()
	 * @method bool isIdFilled()
	 * @method bool isIdChanged()
	 * @method \string getModuleId()
	 * @method \Bitrix\Bizproc\Workflow\WorkflowState setModuleId(\string|\Bitrix\Main\DB\SqlExpression $moduleId)
	 * @method bool hasModuleId()
	 * @method bool isModuleIdFilled()
	 * @method bool isModuleIdChanged()
	 * @method \string remindActualModuleId()
	 * @method \string requireModuleId()
	 * @method \Bitrix\Bizproc\Workflow\WorkflowState resetModuleId()
	 * @method \Bitrix\Bizproc\Workflow\WorkflowState unsetModuleId()
	 * @method \string fillModuleId()
	 * @method \string getEntity()
	 * @method \Bitrix\Bizproc\Workflow\WorkflowState setEntity(\string|\Bitrix\Main\DB\SqlExpression $entity)
	 * @method bool hasEntity()
	 * @method bool isEntityFilled()
	 * @method bool isEntityChanged()
	 * @method \string remindActualEntity()
	 * @method \string requireEntity()
	 * @method \Bitrix\Bizproc\Workflow\WorkflowState resetEntity()
	 * @method \Bitrix\Bizproc\Workflow\WorkflowState unsetEntity()
	 * @method \string fillEntity()
	 * @method \string getDocumentId()
	 * @method \Bitrix\Bizproc\Workflow\WorkflowState setDocumentId(\string|\Bitrix\Main\DB\SqlExpression $documentId)
	 * @method bool hasDocumentId()
	 * @method bool isDocumentIdFilled()
	 * @method bool isDocumentIdChanged()
	 * @method \string remindActualDocumentId()
	 * @method \string requireDocumentId()
	 * @method \Bitrix\Bizproc\Workflow\WorkflowState resetDocumentId()
	 * @method \Bitrix\Bizproc\Workflow\WorkflowState unsetDocumentId()
	 * @method \string fillDocumentId()
	 * @method \int getDocumentIdInt()
	 * @method \Bitrix\Bizproc\Workflow\WorkflowState setDocumentIdInt(\int|\Bitrix\Main\DB\SqlExpression $documentIdInt)
	 * @method bool hasDocumentIdInt()
	 * @method bool isDocumentIdIntFilled()
	 * @method bool isDocumentIdIntChanged()
	 * @method \int remindActualDocumentIdInt()
	 * @method \int requireDocumentIdInt()
	 * @method \Bitrix\Bizproc\Workflow\WorkflowState resetDocumentIdInt()
	 * @method \Bitrix\Bizproc\Workflow\WorkflowState unsetDocumentIdInt()
	 * @method \int fillDocumentIdInt()
	 * @method \int getWorkflowTemplateId()
	 * @method \Bitrix\Bizproc\Workflow\WorkflowState setWorkflowTemplateId(\int|\Bitrix\Main\DB\SqlExpression $workflowTemplateId)
	 * @method bool hasWorkflowTemplateId()
	 * @method bool isWorkflowTemplateIdFilled()
	 * @method bool isWorkflowTemplateIdChanged()
	 * @method \int remindActualWorkflowTemplateId()
	 * @method \int requireWorkflowTemplateId()
	 * @method \Bitrix\Bizproc\Workflow\WorkflowState resetWorkflowTemplateId()
	 * @method \Bitrix\Bizproc\Workflow\WorkflowState unsetWorkflowTemplateId()
	 * @method \int fillWorkflowTemplateId()
	 * @method \string getState()
	 * @method \Bitrix\Bizproc\Workflow\WorkflowState setState(\string|\Bitrix\Main\DB\SqlExpression $state)
	 * @method bool hasState()
	 * @method bool isStateFilled()
	 * @method bool isStateChanged()
	 * @method \string remindActualState()
	 * @method \string requireState()
	 * @method \Bitrix\Bizproc\Workflow\WorkflowState resetState()
	 * @method \Bitrix\Bizproc\Workflow\WorkflowState unsetState()
	 * @method \string fillState()
	 * @method \string getStateTitle()
	 * @method \Bitrix\Bizproc\Workflow\WorkflowState setStateTitle(\string|\Bitrix\Main\DB\SqlExpression $stateTitle)
	 * @method bool hasStateTitle()
	 * @method bool isStateTitleFilled()
	 * @method bool isStateTitleChanged()
	 * @method \string remindActualStateTitle()
	 * @method \string requireStateTitle()
	 * @method \Bitrix\Bizproc\Workflow\WorkflowState resetStateTitle()
	 * @method \Bitrix\Bizproc\Workflow\WorkflowState unsetStateTitle()
	 * @method \string fillStateTitle()
	 * @method \string getStateParameters()
	 * @method \Bitrix\Bizproc\Workflow\WorkflowState setStateParameters(\string|\Bitrix\Main\DB\SqlExpression $stateParameters)
	 * @method bool hasStateParameters()
	 * @method bool isStateParametersFilled()
	 * @method bool isStateParametersChanged()
	 * @method \string remindActualStateParameters()
	 * @method \string requireStateParameters()
	 * @method \Bitrix\Bizproc\Workflow\WorkflowState resetStateParameters()
	 * @method \Bitrix\Bizproc\Workflow\WorkflowState unsetStateParameters()
	 * @method \string fillStateParameters()
	 * @method \Bitrix\Main\Type\DateTime getModified()
	 * @method \Bitrix\Bizproc\Workflow\WorkflowState setModified(\Bitrix\Main\Type\DateTime|\Bitrix\Main\DB\SqlExpression $modified)
	 * @method bool hasModified()
	 * @method bool isModifiedFilled()
	 * @method bool isModifiedChanged()
	 * @method \Bitrix\Main\Type\DateTime remindActualModified()
	 * @method \Bitrix\Main\Type\DateTime requireModified()
	 * @method \Bitrix\Bizproc\Workflow\WorkflowState resetModified()
	 * @method \Bitrix\Bizproc\Workflow\WorkflowState unsetModified()
	 * @method \Bitrix\Main\Type\DateTime fillModified()
	 * @method \Bitrix\Main\Type\DateTime getStarted()
	 * @method \Bitrix\Bizproc\Workflow\WorkflowState setStarted(\Bitrix\Main\Type\DateTime|\Bitrix\Main\DB\SqlExpression $started)
	 * @method bool hasStarted()
	 * @method bool isStartedFilled()
	 * @method bool isStartedChanged()
	 * @method \Bitrix\Main\Type\DateTime remindActualStarted()
	 * @method \Bitrix\Main\Type\DateTime requireStarted()
	 * @method \Bitrix\Bizproc\Workflow\WorkflowState resetStarted()
	 * @method \Bitrix\Bizproc\Workflow\WorkflowState unsetStarted()
	 * @method \Bitrix\Main\Type\DateTime fillStarted()
	 * @method \int getStartedBy()
	 * @method \Bitrix\Bizproc\Workflow\WorkflowState setStartedBy(\int|\Bitrix\Main\DB\SqlExpression $startedBy)
	 * @method bool hasStartedBy()
	 * @method bool isStartedByFilled()
	 * @method bool isStartedByChanged()
	 * @method \int remindActualStartedBy()
	 * @method \int requireStartedBy()
	 * @method \Bitrix\Bizproc\Workflow\WorkflowState resetStartedBy()
	 * @method \Bitrix\Bizproc\Workflow\WorkflowState unsetStartedBy()
	 * @method \int fillStartedBy()
	 * @method \Bitrix\Main\EO_User getStartedUser()
	 * @method \Bitrix\Main\EO_User remindActualStartedUser()
	 * @method \Bitrix\Main\EO_User requireStartedUser()
	 * @method \Bitrix\Bizproc\Workflow\WorkflowState setStartedUser(\Bitrix\Main\EO_User $object)
	 * @method \Bitrix\Bizproc\Workflow\WorkflowState resetStartedUser()
	 * @method \Bitrix\Bizproc\Workflow\WorkflowState unsetStartedUser()
	 * @method bool hasStartedUser()
	 * @method bool isStartedUserFilled()
	 * @method bool isStartedUserChanged()
	 * @method \Bitrix\Main\EO_User fillStartedUser()
	 * @method \Bitrix\Bizproc\Workflow\Entity\EO_WorkflowInstance getInstance()
	 * @method \Bitrix\Bizproc\Workflow\Entity\EO_WorkflowInstance remindActualInstance()
	 * @method \Bitrix\Bizproc\Workflow\Entity\EO_WorkflowInstance requireInstance()
	 * @method \Bitrix\Bizproc\Workflow\WorkflowState setInstance(\Bitrix\Bizproc\Workflow\Entity\EO_WorkflowInstance $object)
	 * @method \Bitrix\Bizproc\Workflow\WorkflowState resetInstance()
	 * @method \Bitrix\Bizproc\Workflow\WorkflowState unsetInstance()
	 * @method bool hasInstance()
	 * @method bool isInstanceFilled()
	 * @method bool isInstanceChanged()
	 * @method \Bitrix\Bizproc\Workflow\Entity\EO_WorkflowInstance fillInstance()
	 * @method \Bitrix\Bizproc\Workflow\Template\Tpl getTemplate()
	 * @method \Bitrix\Bizproc\Workflow\Template\Tpl remindActualTemplate()
	 * @method \Bitrix\Bizproc\Workflow\Template\Tpl requireTemplate()
	 * @method \Bitrix\Bizproc\Workflow\WorkflowState setTemplate(\Bitrix\Bizproc\Workflow\Template\Tpl $object)
	 * @method \Bitrix\Bizproc\Workflow\WorkflowState resetTemplate()
	 * @method \Bitrix\Bizproc\Workflow\WorkflowState unsetTemplate()
	 * @method bool hasTemplate()
	 * @method bool isTemplateFilled()
	 * @method bool isTemplateChanged()
	 * @method \Bitrix\Bizproc\Workflow\Template\Tpl fillTemplate()
	 * @method \Bitrix\Bizproc\Workflow\Task\EO_Task_Collection getTasks()
	 * @method \Bitrix\Bizproc\Workflow\Task\EO_Task_Collection requireTasks()
	 * @method \Bitrix\Bizproc\Workflow\Task\EO_Task_Collection fillTasks()
	 * @method bool hasTasks()
	 * @method bool isTasksFilled()
	 * @method bool isTasksChanged()
	 * @method void addToTasks(\Bitrix\Bizproc\Workflow\Task $task)
	 * @method void removeFromTasks(\Bitrix\Bizproc\Workflow\Task $task)
	 * @method void removeAllTasks()
	 * @method \Bitrix\Bizproc\Workflow\WorkflowState resetTasks()
	 * @method \Bitrix\Bizproc\Workflow\WorkflowState unsetTasks()
	 * @method \Bitrix\Bizproc\Workflow\Entity\EO_WorkflowMetadata getMeta()
	 * @method \Bitrix\Bizproc\Workflow\Entity\EO_WorkflowMetadata remindActualMeta()
	 * @method \Bitrix\Bizproc\Workflow\Entity\EO_WorkflowMetadata requireMeta()
	 * @method \Bitrix\Bizproc\Workflow\WorkflowState setMeta(\Bitrix\Bizproc\Workflow\Entity\EO_WorkflowMetadata $object)
	 * @method \Bitrix\Bizproc\Workflow\WorkflowState resetMeta()
	 * @method \Bitrix\Bizproc\Workflow\WorkflowState unsetMeta()
	 * @method bool hasMeta()
	 * @method bool isMetaFilled()
	 * @method bool isMetaChanged()
	 * @method \Bitrix\Bizproc\Workflow\Entity\EO_WorkflowMetadata fillMeta()
	 *
	 * Common methods:
	 * ---------------
	 *
	 * @property-read \Bitrix\Main\ORM\Entity $entity
	 * @property-read array $primary
	 * @property-read int $state @see \Bitrix\Main\ORM\Objectify\State
	 * @property-read \Bitrix\Main\Type\Dictionary $customData
	 * @property \Bitrix\Main\Authentication\Context $authContext
	 * @method mixed get($fieldName)
	 * @method mixed remindActual($fieldName)
	 * @method mixed require($fieldName)
	 * @method bool has($fieldName)
	 * @method bool isFilled($fieldName)
	 * @method bool isChanged($fieldName)
	 * @method \Bitrix\Bizproc\Workflow\WorkflowState set($fieldName, $value)
	 * @method \Bitrix\Bizproc\Workflow\WorkflowState reset($fieldName)
	 * @method \Bitrix\Bizproc\Workflow\WorkflowState unset($fieldName)
	 * @method void addTo($fieldName, $value)
	 * @method void removeFrom($fieldName, $value)
	 * @method void removeAll($fieldName)
	 * @method \Bitrix\Main\ORM\Data\Result delete()
	 * @method mixed fill($fields = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL) flag or array of field names
	 * @method mixed[] collectValues($valuesType = \Bitrix\Main\ORM\Objectify\Values::ALL, $fieldsMask = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL)
	 * @method \Bitrix\Main\ORM\Data\AddResult|\Bitrix\Main\ORM\Data\UpdateResult|\Bitrix\Main\ORM\Data\Result save()
	 * @method static \Bitrix\Bizproc\Workflow\WorkflowState wakeUp($data)
	 */
	class EO_WorkflowState {
		/* @var \Bitrix\Bizproc\Workflow\Entity\WorkflowStateTable */
		static public $dataClass = '\Bitrix\Bizproc\Workflow\Entity\WorkflowStateTable';
		/**
		 * @param bool|array $setDefaultValues
		 */
		public function __construct($setDefaultValues = true) {}
	}
}
namespace Bitrix\Bizproc\Workflow\Entity {
	/**
	 * EO_WorkflowState_Collection
	 *
	 * Custom methods:
	 * ---------------
	 *
	 * @method \string[] getIdList()
	 * @method \string[] getModuleIdList()
	 * @method \string[] fillModuleId()
	 * @method \string[] getEntityList()
	 * @method \string[] fillEntity()
	 * @method \string[] getDocumentIdList()
	 * @method \string[] fillDocumentId()
	 * @method \int[] getDocumentIdIntList()
	 * @method \int[] fillDocumentIdInt()
	 * @method \int[] getWorkflowTemplateIdList()
	 * @method \int[] fillWorkflowTemplateId()
	 * @method \string[] getStateList()
	 * @method \string[] fillState()
	 * @method \string[] getStateTitleList()
	 * @method \string[] fillStateTitle()
	 * @method \string[] getStateParametersList()
	 * @method \string[] fillStateParameters()
	 * @method \Bitrix\Main\Type\DateTime[] getModifiedList()
	 * @method \Bitrix\Main\Type\DateTime[] fillModified()
	 * @method \Bitrix\Main\Type\DateTime[] getStartedList()
	 * @method \Bitrix\Main\Type\DateTime[] fillStarted()
	 * @method \int[] getStartedByList()
	 * @method \int[] fillStartedBy()
	 * @method \Bitrix\Main\EO_User[] getStartedUserList()
	 * @method \Bitrix\Bizproc\Workflow\Entity\EO_WorkflowState_Collection getStartedUserCollection()
	 * @method \Bitrix\Main\EO_User_Collection fillStartedUser()
	 * @method \Bitrix\Bizproc\Workflow\Entity\EO_WorkflowInstance[] getInstanceList()
	 * @method \Bitrix\Bizproc\Workflow\Entity\EO_WorkflowState_Collection getInstanceCollection()
	 * @method \Bitrix\Bizproc\Workflow\Entity\EO_WorkflowInstance_Collection fillInstance()
	 * @method \Bitrix\Bizproc\Workflow\Template\Tpl[] getTemplateList()
	 * @method \Bitrix\Bizproc\Workflow\Entity\EO_WorkflowState_Collection getTemplateCollection()
	 * @method \Bitrix\Bizproc\Workflow\Template\Entity\EO_WorkflowTemplate_Collection fillTemplate()
	 * @method \Bitrix\Bizproc\Workflow\Task\EO_Task_Collection[] getTasksList()
	 * @method \Bitrix\Bizproc\Workflow\Task\EO_Task_Collection getTasksCollection()
	 * @method \Bitrix\Bizproc\Workflow\Task\EO_Task_Collection fillTasks()
	 * @method \Bitrix\Bizproc\Workflow\Entity\EO_WorkflowMetadata[] getMetaList()
	 * @method \Bitrix\Bizproc\Workflow\Entity\EO_WorkflowState_Collection getMetaCollection()
	 * @method \Bitrix\Bizproc\Workflow\Entity\EO_WorkflowMetadata_Collection fillMeta()
	 *
	 * Common methods:
	 * ---------------
	 *
	 * @property-read \Bitrix\Main\ORM\Entity $entity
	 * @method void add(\Bitrix\Bizproc\Workflow\WorkflowState $object)
	 * @method bool has(\Bitrix\Bizproc\Workflow\WorkflowState $object)
	 * @method bool hasByPrimary($primary)
	 * @method \Bitrix\Bizproc\Workflow\WorkflowState getByPrimary($primary)
	 * @method \Bitrix\Bizproc\Workflow\WorkflowState[] getAll()
	 * @method bool remove(\Bitrix\Bizproc\Workflow\WorkflowState $object)
	 * @method void removeByPrimary($primary)
	 * @method array|\Bitrix\Main\ORM\Objectify\Collection|null fill($fields = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL) flag or array of field names
	 * @method static \Bitrix\Bizproc\Workflow\Entity\EO_WorkflowState_Collection wakeUp($data)
	 * @method \Bitrix\Main\ORM\Data\Result save($ignoreEvents = false)
	 * @method void offsetSet() ArrayAccess
	 * @method void offsetExists() ArrayAccess
	 * @method void offsetUnset() ArrayAccess
	 * @method void offsetGet() ArrayAccess
	 * @method void rewind() Iterator
	 * @method \Bitrix\Bizproc\Workflow\WorkflowState current() Iterator
	 * @method mixed key() Iterator
	 * @method void next() Iterator
	 * @method bool valid() Iterator
	 * @method int count() Countable
	 * @method \Bitrix\Bizproc\Workflow\Entity\EO_WorkflowState_Collection merge(?\Bitrix\Bizproc\Workflow\Entity\EO_WorkflowState_Collection $collection)
	 * @method bool isEmpty()
	 * @method array collectValues(int $valuesType = \Bitrix\Main\ORM\Objectify\Values::ALL, int $fieldsMask = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL, bool $recursive = false)
	 */
	class EO_WorkflowState_Collection implements \ArrayAccess, \Iterator, \Countable {
		/* @var \Bitrix\Bizproc\Workflow\Entity\WorkflowStateTable */
		static public $dataClass = '\Bitrix\Bizproc\Workflow\Entity\WorkflowStateTable';
	}
}
namespace Bitrix\Bizproc\Workflow\Entity {
	/**
	 * @method static EO_WorkflowState_Query query()
	 * @method static EO_WorkflowState_Result getByPrimary($primary, array $parameters = [])
	 * @method static EO_WorkflowState_Result getById($id)
	 * @method static EO_WorkflowState_Result getList(array $parameters = [])
	 * @method static EO_WorkflowState_Entity getEntity()
	 * @method static \Bitrix\Bizproc\Workflow\WorkflowState createObject($setDefaultValues = true)
	 * @method static \Bitrix\Bizproc\Workflow\Entity\EO_WorkflowState_Collection createCollection()
	 * @method static \Bitrix\Bizproc\Workflow\WorkflowState wakeUpObject($row)
	 * @method static \Bitrix\Bizproc\Workflow\Entity\EO_WorkflowState_Collection wakeUpCollection($rows)
	 */
	class WorkflowStateTable extends \Bitrix\Main\ORM\Data\DataManager {}
	/**
	 * Common methods:
	 * ---------------
	 *
	 * @method EO_WorkflowState_Result exec()
	 * @method \Bitrix\Bizproc\Workflow\WorkflowState fetchObject()
	 * @method \Bitrix\Bizproc\Workflow\Entity\EO_WorkflowState_Collection fetchCollection()
	 */
	class EO_WorkflowState_Query extends \Bitrix\Main\ORM\Query\Query {}
	/**
	 * @method \Bitrix\Bizproc\Workflow\WorkflowState fetchObject()
	 * @method \Bitrix\Bizproc\Workflow\Entity\EO_WorkflowState_Collection fetchCollection()
	 */
	class EO_WorkflowState_Result extends \Bitrix\Main\ORM\Query\Result {}
	/**
	 * @method \Bitrix\Bizproc\Workflow\WorkflowState createObject($setDefaultValues = true)
	 * @method \Bitrix\Bizproc\Workflow\Entity\EO_WorkflowState_Collection createCollection()
	 * @method \Bitrix\Bizproc\Workflow\WorkflowState wakeUpObject($row)
	 * @method \Bitrix\Bizproc\Workflow\Entity\EO_WorkflowState_Collection wakeUpCollection($rows)
	 */
	class EO_WorkflowState_Entity extends \Bitrix\Main\ORM\Entity {}
}
/* ORMENTITYANNOTATION:Bitrix\Iblock\IblockTable */
namespace Bitrix\Iblock {
	/**
	 * Iblock
	 * @see \Bitrix\Iblock\IblockTable
	 *
	 * Custom methods:
	 * ---------------
	 *
	 * @method \int getId()
	 * @method \Bitrix\Iblock\Iblock setId(\int|\Bitrix\Main\DB\SqlExpression $id)
	 * @method bool hasId()
	 * @method bool isIdFilled()
	 * @method bool isIdChanged()
	 * @method \Bitrix\Main\Type\DateTime getTimestampX()
	 * @method \Bitrix\Iblock\Iblock setTimestampX(\Bitrix\Main\Type\DateTime|\Bitrix\Main\DB\SqlExpression $timestampX)
	 * @method bool hasTimestampX()
	 * @method bool isTimestampXFilled()
	 * @method bool isTimestampXChanged()
	 * @method \Bitrix\Main\Type\DateTime remindActualTimestampX()
	 * @method \Bitrix\Main\Type\DateTime requireTimestampX()
	 * @method \Bitrix\Iblock\Iblock resetTimestampX()
	 * @method \Bitrix\Iblock\Iblock unsetTimestampX()
	 * @method \Bitrix\Main\Type\DateTime fillTimestampX()
	 * @method \string getIblockTypeId()
	 * @method \Bitrix\Iblock\Iblock setIblockTypeId(\string|\Bitrix\Main\DB\SqlExpression $iblockTypeId)
	 * @method bool hasIblockTypeId()
	 * @method bool isIblockTypeIdFilled()
	 * @method bool isIblockTypeIdChanged()
	 * @method \string remindActualIblockTypeId()
	 * @method \string requireIblockTypeId()
	 * @method \Bitrix\Iblock\Iblock resetIblockTypeId()
	 * @method \Bitrix\Iblock\Iblock unsetIblockTypeId()
	 * @method \string fillIblockTypeId()
	 * @method \string getLid()
	 * @method \Bitrix\Iblock\Iblock setLid(\string|\Bitrix\Main\DB\SqlExpression $lid)
	 * @method bool hasLid()
	 * @method bool isLidFilled()
	 * @method bool isLidChanged()
	 * @method \string remindActualLid()
	 * @method \string requireLid()
	 * @method \Bitrix\Iblock\Iblock resetLid()
	 * @method \Bitrix\Iblock\Iblock unsetLid()
	 * @method \string fillLid()
	 * @method \string getCode()
	 * @method \Bitrix\Iblock\Iblock setCode(\string|\Bitrix\Main\DB\SqlExpression $code)
	 * @method bool hasCode()
	 * @method bool isCodeFilled()
	 * @method bool isCodeChanged()
	 * @method \string remindActualCode()
	 * @method \string requireCode()
	 * @method \Bitrix\Iblock\Iblock resetCode()
	 * @method \Bitrix\Iblock\Iblock unsetCode()
	 * @method \string fillCode()
	 * @method \string getApiCode()
	 * @method \Bitrix\Iblock\Iblock setApiCode(\string|\Bitrix\Main\DB\SqlExpression $apiCode)
	 * @method bool hasApiCode()
	 * @method bool isApiCodeFilled()
	 * @method bool isApiCodeChanged()
	 * @method \string remindActualApiCode()
	 * @method \string requireApiCode()
	 * @method \Bitrix\Iblock\Iblock resetApiCode()
	 * @method \Bitrix\Iblock\Iblock unsetApiCode()
	 * @method \string fillApiCode()
	 * @method \boolean getRestOn()
	 * @method \Bitrix\Iblock\Iblock setRestOn(\boolean|\Bitrix\Main\DB\SqlExpression $restOn)
	 * @method bool hasRestOn()
	 * @method bool isRestOnFilled()
	 * @method bool isRestOnChanged()
	 * @method \boolean remindActualRestOn()
	 * @method \boolean requireRestOn()
	 * @method \Bitrix\Iblock\Iblock resetRestOn()
	 * @method \Bitrix\Iblock\Iblock unsetRestOn()
	 * @method \boolean fillRestOn()
	 * @method \string getName()
	 * @method \Bitrix\Iblock\Iblock setName(\string|\Bitrix\Main\DB\SqlExpression $name)
	 * @method bool hasName()
	 * @method bool isNameFilled()
	 * @method bool isNameChanged()
	 * @method \string remindActualName()
	 * @method \string requireName()
	 * @method \Bitrix\Iblock\Iblock resetName()
	 * @method \Bitrix\Iblock\Iblock unsetName()
	 * @method \string fillName()
	 * @method \boolean getActive()
	 * @method \Bitrix\Iblock\Iblock setActive(\boolean|\Bitrix\Main\DB\SqlExpression $active)
	 * @method bool hasActive()
	 * @method bool isActiveFilled()
	 * @method bool isActiveChanged()
	 * @method \boolean remindActualActive()
	 * @method \boolean requireActive()
	 * @method \Bitrix\Iblock\Iblock resetActive()
	 * @method \Bitrix\Iblock\Iblock unsetActive()
	 * @method \boolean fillActive()
	 * @method \int getSort()
	 * @method \Bitrix\Iblock\Iblock setSort(\int|\Bitrix\Main\DB\SqlExpression $sort)
	 * @method bool hasSort()
	 * @method bool isSortFilled()
	 * @method bool isSortChanged()
	 * @method \int remindActualSort()
	 * @method \int requireSort()
	 * @method \Bitrix\Iblock\Iblock resetSort()
	 * @method \Bitrix\Iblock\Iblock unsetSort()
	 * @method \int fillSort()
	 * @method \string getListPageUrl()
	 * @method \Bitrix\Iblock\Iblock setListPageUrl(\string|\Bitrix\Main\DB\SqlExpression $listPageUrl)
	 * @method bool hasListPageUrl()
	 * @method bool isListPageUrlFilled()
	 * @method bool isListPageUrlChanged()
	 * @method \string remindActualListPageUrl()
	 * @method \string requireListPageUrl()
	 * @method \Bitrix\Iblock\Iblock resetListPageUrl()
	 * @method \Bitrix\Iblock\Iblock unsetListPageUrl()
	 * @method \string fillListPageUrl()
	 * @method \string getDetailPageUrl()
	 * @method \Bitrix\Iblock\Iblock setDetailPageUrl(\string|\Bitrix\Main\DB\SqlExpression $detailPageUrl)
	 * @method bool hasDetailPageUrl()
	 * @method bool isDetailPageUrlFilled()
	 * @method bool isDetailPageUrlChanged()
	 * @method \string remindActualDetailPageUrl()
	 * @method \string requireDetailPageUrl()
	 * @method \Bitrix\Iblock\Iblock resetDetailPageUrl()
	 * @method \Bitrix\Iblock\Iblock unsetDetailPageUrl()
	 * @method \string fillDetailPageUrl()
	 * @method \string getSectionPageUrl()
	 * @method \Bitrix\Iblock\Iblock setSectionPageUrl(\string|\Bitrix\Main\DB\SqlExpression $sectionPageUrl)
	 * @method bool hasSectionPageUrl()
	 * @method bool isSectionPageUrlFilled()
	 * @method bool isSectionPageUrlChanged()
	 * @method \string remindActualSectionPageUrl()
	 * @method \string requireSectionPageUrl()
	 * @method \Bitrix\Iblock\Iblock resetSectionPageUrl()
	 * @method \Bitrix\Iblock\Iblock unsetSectionPageUrl()
	 * @method \string fillSectionPageUrl()
	 * @method \string getCanonicalPageUrl()
	 * @method \Bitrix\Iblock\Iblock setCanonicalPageUrl(\string|\Bitrix\Main\DB\SqlExpression $canonicalPageUrl)
	 * @method bool hasCanonicalPageUrl()
	 * @method bool isCanonicalPageUrlFilled()
	 * @method bool isCanonicalPageUrlChanged()
	 * @method \string remindActualCanonicalPageUrl()
	 * @method \string requireCanonicalPageUrl()
	 * @method \Bitrix\Iblock\Iblock resetCanonicalPageUrl()
	 * @method \Bitrix\Iblock\Iblock unsetCanonicalPageUrl()
	 * @method \string fillCanonicalPageUrl()
	 * @method \int getPicture()
	 * @method \Bitrix\Iblock\Iblock setPicture(\int|\Bitrix\Main\DB\SqlExpression $picture)
	 * @method bool hasPicture()
	 * @method bool isPictureFilled()
	 * @method bool isPictureChanged()
	 * @method \int remindActualPicture()
	 * @method \int requirePicture()
	 * @method \Bitrix\Iblock\Iblock resetPicture()
	 * @method \Bitrix\Iblock\Iblock unsetPicture()
	 * @method \int fillPicture()
	 * @method \string getDescription()
	 * @method \Bitrix\Iblock\Iblock setDescription(\string|\Bitrix\Main\DB\SqlExpression $description)
	 * @method bool hasDescription()
	 * @method bool isDescriptionFilled()
	 * @method bool isDescriptionChanged()
	 * @method \string remindActualDescription()
	 * @method \string requireDescription()
	 * @method \Bitrix\Iblock\Iblock resetDescription()
	 * @method \Bitrix\Iblock\Iblock unsetDescription()
	 * @method \string fillDescription()
	 * @method \string getDescriptionType()
	 * @method \Bitrix\Iblock\Iblock setDescriptionType(\string|\Bitrix\Main\DB\SqlExpression $descriptionType)
	 * @method bool hasDescriptionType()
	 * @method bool isDescriptionTypeFilled()
	 * @method bool isDescriptionTypeChanged()
	 * @method \string remindActualDescriptionType()
	 * @method \string requireDescriptionType()
	 * @method \Bitrix\Iblock\Iblock resetDescriptionType()
	 * @method \Bitrix\Iblock\Iblock unsetDescriptionType()
	 * @method \string fillDescriptionType()
	 * @method \string getXmlId()
	 * @method \Bitrix\Iblock\Iblock setXmlId(\string|\Bitrix\Main\DB\SqlExpression $xmlId)
	 * @method bool hasXmlId()
	 * @method bool isXmlIdFilled()
	 * @method bool isXmlIdChanged()
	 * @method \string remindActualXmlId()
	 * @method \string requireXmlId()
	 * @method \Bitrix\Iblock\Iblock resetXmlId()
	 * @method \Bitrix\Iblock\Iblock unsetXmlId()
	 * @method \string fillXmlId()
	 * @method \string getTmpId()
	 * @method \Bitrix\Iblock\Iblock setTmpId(\string|\Bitrix\Main\DB\SqlExpression $tmpId)
	 * @method bool hasTmpId()
	 * @method bool isTmpIdFilled()
	 * @method bool isTmpIdChanged()
	 * @method \string remindActualTmpId()
	 * @method \string requireTmpId()
	 * @method \Bitrix\Iblock\Iblock resetTmpId()
	 * @method \Bitrix\Iblock\Iblock unsetTmpId()
	 * @method \string fillTmpId()
	 * @method \boolean getIndexElement()
	 * @method \Bitrix\Iblock\Iblock setIndexElement(\boolean|\Bitrix\Main\DB\SqlExpression $indexElement)
	 * @method bool hasIndexElement()
	 * @method bool isIndexElementFilled()
	 * @method bool isIndexElementChanged()
	 * @method \boolean remindActualIndexElement()
	 * @method \boolean requireIndexElement()
	 * @method \Bitrix\Iblock\Iblock resetIndexElement()
	 * @method \Bitrix\Iblock\Iblock unsetIndexElement()
	 * @method \boolean fillIndexElement()
	 * @method \boolean getIndexSection()
	 * @method \Bitrix\Iblock\Iblock setIndexSection(\boolean|\Bitrix\Main\DB\SqlExpression $indexSection)
	 * @method bool hasIndexSection()
	 * @method bool isIndexSectionFilled()
	 * @method bool isIndexSectionChanged()
	 * @method \boolean remindActualIndexSection()
	 * @method \boolean requireIndexSection()
	 * @method \Bitrix\Iblock\Iblock resetIndexSection()
	 * @method \Bitrix\Iblock\Iblock unsetIndexSection()
	 * @method \boolean fillIndexSection()
	 * @method \boolean getWorkflow()
	 * @method \Bitrix\Iblock\Iblock setWorkflow(\boolean|\Bitrix\Main\DB\SqlExpression $workflow)
	 * @method bool hasWorkflow()
	 * @method bool isWorkflowFilled()
	 * @method bool isWorkflowChanged()
	 * @method \boolean remindActualWorkflow()
	 * @method \boolean requireWorkflow()
	 * @method \Bitrix\Iblock\Iblock resetWorkflow()
	 * @method \Bitrix\Iblock\Iblock unsetWorkflow()
	 * @method \boolean fillWorkflow()
	 * @method \boolean getBizproc()
	 * @method \Bitrix\Iblock\Iblock setBizproc(\boolean|\Bitrix\Main\DB\SqlExpression $bizproc)
	 * @method bool hasBizproc()
	 * @method bool isBizprocFilled()
	 * @method bool isBizprocChanged()
	 * @method \boolean remindActualBizproc()
	 * @method \boolean requireBizproc()
	 * @method \Bitrix\Iblock\Iblock resetBizproc()
	 * @method \Bitrix\Iblock\Iblock unsetBizproc()
	 * @method \boolean fillBizproc()
	 * @method \string getSectionChooser()
	 * @method \Bitrix\Iblock\Iblock setSectionChooser(\string|\Bitrix\Main\DB\SqlExpression $sectionChooser)
	 * @method bool hasSectionChooser()
	 * @method bool isSectionChooserFilled()
	 * @method bool isSectionChooserChanged()
	 * @method \string remindActualSectionChooser()
	 * @method \string requireSectionChooser()
	 * @method \Bitrix\Iblock\Iblock resetSectionChooser()
	 * @method \Bitrix\Iblock\Iblock unsetSectionChooser()
	 * @method \string fillSectionChooser()
	 * @method \string getListMode()
	 * @method \Bitrix\Iblock\Iblock setListMode(\string|\Bitrix\Main\DB\SqlExpression $listMode)
	 * @method bool hasListMode()
	 * @method bool isListModeFilled()
	 * @method bool isListModeChanged()
	 * @method \string remindActualListMode()
	 * @method \string requireListMode()
	 * @method \Bitrix\Iblock\Iblock resetListMode()
	 * @method \Bitrix\Iblock\Iblock unsetListMode()
	 * @method \string fillListMode()
	 * @method \string getRightsMode()
	 * @method \Bitrix\Iblock\Iblock setRightsMode(\string|\Bitrix\Main\DB\SqlExpression $rightsMode)
	 * @method bool hasRightsMode()
	 * @method bool isRightsModeFilled()
	 * @method bool isRightsModeChanged()
	 * @method \string remindActualRightsMode()
	 * @method \string requireRightsMode()
	 * @method \Bitrix\Iblock\Iblock resetRightsMode()
	 * @method \Bitrix\Iblock\Iblock unsetRightsMode()
	 * @method \string fillRightsMode()
	 * @method \boolean getSectionProperty()
	 * @method \Bitrix\Iblock\Iblock setSectionProperty(\boolean|\Bitrix\Main\DB\SqlExpression $sectionProperty)
	 * @method bool hasSectionProperty()
	 * @method bool isSectionPropertyFilled()
	 * @method bool isSectionPropertyChanged()
	 * @method \boolean remindActualSectionProperty()
	 * @method \boolean requireSectionProperty()
	 * @method \Bitrix\Iblock\Iblock resetSectionProperty()
	 * @method \Bitrix\Iblock\Iblock unsetSectionProperty()
	 * @method \boolean fillSectionProperty()
	 * @method \string getPropertyIndex()
	 * @method \Bitrix\Iblock\Iblock setPropertyIndex(\string|\Bitrix\Main\DB\SqlExpression $propertyIndex)
	 * @method bool hasPropertyIndex()
	 * @method bool isPropertyIndexFilled()
	 * @method bool isPropertyIndexChanged()
	 * @method \string remindActualPropertyIndex()
	 * @method \string requirePropertyIndex()
	 * @method \Bitrix\Iblock\Iblock resetPropertyIndex()
	 * @method \Bitrix\Iblock\Iblock unsetPropertyIndex()
	 * @method \string fillPropertyIndex()
	 * @method \string getVersion()
	 * @method \Bitrix\Iblock\Iblock setVersion(\string|\Bitrix\Main\DB\SqlExpression $version)
	 * @method bool hasVersion()
	 * @method bool isVersionFilled()
	 * @method bool isVersionChanged()
	 * @method \string remindActualVersion()
	 * @method \string requireVersion()
	 * @method \Bitrix\Iblock\Iblock resetVersion()
	 * @method \Bitrix\Iblock\Iblock unsetVersion()
	 * @method \string fillVersion()
	 * @method \int getLastConvElement()
	 * @method \Bitrix\Iblock\Iblock setLastConvElement(\int|\Bitrix\Main\DB\SqlExpression $lastConvElement)
	 * @method bool hasLastConvElement()
	 * @method bool isLastConvElementFilled()
	 * @method bool isLastConvElementChanged()
	 * @method \int remindActualLastConvElement()
	 * @method \int requireLastConvElement()
	 * @method \Bitrix\Iblock\Iblock resetLastConvElement()
	 * @method \Bitrix\Iblock\Iblock unsetLastConvElement()
	 * @method \int fillLastConvElement()
	 * @method \int getSocnetGroupId()
	 * @method \Bitrix\Iblock\Iblock setSocnetGroupId(\int|\Bitrix\Main\DB\SqlExpression $socnetGroupId)
	 * @method bool hasSocnetGroupId()
	 * @method bool isSocnetGroupIdFilled()
	 * @method bool isSocnetGroupIdChanged()
	 * @method \int remindActualSocnetGroupId()
	 * @method \int requireSocnetGroupId()
	 * @method \Bitrix\Iblock\Iblock resetSocnetGroupId()
	 * @method \Bitrix\Iblock\Iblock unsetSocnetGroupId()
	 * @method \int fillSocnetGroupId()
	 * @method \string getEditFileBefore()
	 * @method \Bitrix\Iblock\Iblock setEditFileBefore(\string|\Bitrix\Main\DB\SqlExpression $editFileBefore)
	 * @method bool hasEditFileBefore()
	 * @method bool isEditFileBeforeFilled()
	 * @method bool isEditFileBeforeChanged()
	 * @method \string remindActualEditFileBefore()
	 * @method \string requireEditFileBefore()
	 * @method \Bitrix\Iblock\Iblock resetEditFileBefore()
	 * @method \Bitrix\Iblock\Iblock unsetEditFileBefore()
	 * @method \string fillEditFileBefore()
	 * @method \string getEditFileAfter()
	 * @method \Bitrix\Iblock\Iblock setEditFileAfter(\string|\Bitrix\Main\DB\SqlExpression $editFileAfter)
	 * @method bool hasEditFileAfter()
	 * @method bool isEditFileAfterFilled()
	 * @method bool isEditFileAfterChanged()
	 * @method \string remindActualEditFileAfter()
	 * @method \string requireEditFileAfter()
	 * @method \Bitrix\Iblock\Iblock resetEditFileAfter()
	 * @method \Bitrix\Iblock\Iblock unsetEditFileAfter()
	 * @method \string fillEditFileAfter()
	 * @method \Bitrix\Iblock\EO_Type getType()
	 * @method \Bitrix\Iblock\EO_Type remindActualType()
	 * @method \Bitrix\Iblock\EO_Type requireType()
	 * @method \Bitrix\Iblock\Iblock setType(\Bitrix\Iblock\EO_Type $object)
	 * @method \Bitrix\Iblock\Iblock resetType()
	 * @method \Bitrix\Iblock\Iblock unsetType()
	 * @method bool hasType()
	 * @method bool isTypeFilled()
	 * @method bool isTypeChanged()
	 * @method \Bitrix\Iblock\EO_Type fillType()
	 * @method \boolean getFulltextIndex()
	 * @method \Bitrix\Iblock\Iblock setFulltextIndex(\boolean|\Bitrix\Main\DB\SqlExpression $fulltextIndex)
	 * @method bool hasFulltextIndex()
	 * @method bool isFulltextIndexFilled()
	 * @method bool isFulltextIndexChanged()
	 * @method \boolean remindActualFulltextIndex()
	 * @method \boolean requireFulltextIndex()
	 * @method \Bitrix\Iblock\Iblock resetFulltextIndex()
	 * @method \Bitrix\Iblock\Iblock unsetFulltextIndex()
	 * @method \boolean fillFulltextIndex()
	 * @method \Bitrix\Iblock\EO_Property_Collection getProperties()
	 * @method \Bitrix\Iblock\EO_Property_Collection requireProperties()
	 * @method \Bitrix\Iblock\EO_Property_Collection fillProperties()
	 * @method bool hasProperties()
	 * @method bool isPropertiesFilled()
	 * @method bool isPropertiesChanged()
	 * @method void addToProperties(\Bitrix\Iblock\Property $property)
	 * @method void removeFromProperties(\Bitrix\Iblock\Property $property)
	 * @method void removeAllProperties()
	 * @method \Bitrix\Iblock\Iblock resetProperties()
	 * @method \Bitrix\Iblock\Iblock unsetProperties()
	 *
	 * Common methods:
	 * ---------------
	 *
	 * @property-read \Bitrix\Main\ORM\Entity $entity
	 * @property-read array $primary
	 * @property-read int $state @see \Bitrix\Main\ORM\Objectify\State
	 * @property-read \Bitrix\Main\Type\Dictionary $customData
	 * @property \Bitrix\Main\Authentication\Context $authContext
	 * @method mixed get($fieldName)
	 * @method mixed remindActual($fieldName)
	 * @method mixed require($fieldName)
	 * @method bool has($fieldName)
	 * @method bool isFilled($fieldName)
	 * @method bool isChanged($fieldName)
	 * @method \Bitrix\Iblock\Iblock set($fieldName, $value)
	 * @method \Bitrix\Iblock\Iblock reset($fieldName)
	 * @method \Bitrix\Iblock\Iblock unset($fieldName)
	 * @method void addTo($fieldName, $value)
	 * @method void removeFrom($fieldName, $value)
	 * @method void removeAll($fieldName)
	 * @method \Bitrix\Main\ORM\Data\Result delete()
	 * @method mixed fill($fields = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL) flag or array of field names
	 * @method mixed[] collectValues($valuesType = \Bitrix\Main\ORM\Objectify\Values::ALL, $fieldsMask = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL)
	 * @method \Bitrix\Main\ORM\Data\AddResult|\Bitrix\Main\ORM\Data\UpdateResult|\Bitrix\Main\ORM\Data\Result save()
	 * @method static \Bitrix\Iblock\Iblock wakeUp($data)
	 */
	class EO_Iblock {
		/* @var \Bitrix\Iblock\IblockTable */
		static public $dataClass = '\Bitrix\Iblock\IblockTable';
		/**
		 * @param bool|array $setDefaultValues
		 */
		public function __construct($setDefaultValues = true) {}
	}
}
namespace Bitrix\Iblock {
	/**
	 * EO_Iblock_Collection
	 *
	 * Custom methods:
	 * ---------------
	 *
	 * @method \int[] getIdList()
	 * @method \Bitrix\Main\Type\DateTime[] getTimestampXList()
	 * @method \Bitrix\Main\Type\DateTime[] fillTimestampX()
	 * @method \string[] getIblockTypeIdList()
	 * @method \string[] fillIblockTypeId()
	 * @method \string[] getLidList()
	 * @method \string[] fillLid()
	 * @method \string[] getCodeList()
	 * @method \string[] fillCode()
	 * @method \string[] getApiCodeList()
	 * @method \string[] fillApiCode()
	 * @method \boolean[] getRestOnList()
	 * @method \boolean[] fillRestOn()
	 * @method \string[] getNameList()
	 * @method \string[] fillName()
	 * @method \boolean[] getActiveList()
	 * @method \boolean[] fillActive()
	 * @method \int[] getSortList()
	 * @method \int[] fillSort()
	 * @method \string[] getListPageUrlList()
	 * @method \string[] fillListPageUrl()
	 * @method \string[] getDetailPageUrlList()
	 * @method \string[] fillDetailPageUrl()
	 * @method \string[] getSectionPageUrlList()
	 * @method \string[] fillSectionPageUrl()
	 * @method \string[] getCanonicalPageUrlList()
	 * @method \string[] fillCanonicalPageUrl()
	 * @method \int[] getPictureList()
	 * @method \int[] fillPicture()
	 * @method \string[] getDescriptionList()
	 * @method \string[] fillDescription()
	 * @method \string[] getDescriptionTypeList()
	 * @method \string[] fillDescriptionType()
	 * @method \string[] getXmlIdList()
	 * @method \string[] fillXmlId()
	 * @method \string[] getTmpIdList()
	 * @method \string[] fillTmpId()
	 * @method \boolean[] getIndexElementList()
	 * @method \boolean[] fillIndexElement()
	 * @method \boolean[] getIndexSectionList()
	 * @method \boolean[] fillIndexSection()
	 * @method \boolean[] getWorkflowList()
	 * @method \boolean[] fillWorkflow()
	 * @method \boolean[] getBizprocList()
	 * @method \boolean[] fillBizproc()
	 * @method \string[] getSectionChooserList()
	 * @method \string[] fillSectionChooser()
	 * @method \string[] getListModeList()
	 * @method \string[] fillListMode()
	 * @method \string[] getRightsModeList()
	 * @method \string[] fillRightsMode()
	 * @method \boolean[] getSectionPropertyList()
	 * @method \boolean[] fillSectionProperty()
	 * @method \string[] getPropertyIndexList()
	 * @method \string[] fillPropertyIndex()
	 * @method \string[] getVersionList()
	 * @method \string[] fillVersion()
	 * @method \int[] getLastConvElementList()
	 * @method \int[] fillLastConvElement()
	 * @method \int[] getSocnetGroupIdList()
	 * @method \int[] fillSocnetGroupId()
	 * @method \string[] getEditFileBeforeList()
	 * @method \string[] fillEditFileBefore()
	 * @method \string[] getEditFileAfterList()
	 * @method \string[] fillEditFileAfter()
	 * @method \Bitrix\Iblock\EO_Type[] getTypeList()
	 * @method \Bitrix\Iblock\EO_Iblock_Collection getTypeCollection()
	 * @method \Bitrix\Iblock\EO_Type_Collection fillType()
	 * @method \boolean[] getFulltextIndexList()
	 * @method \boolean[] fillFulltextIndex()
	 * @method \Bitrix\Iblock\EO_Property_Collection[] getPropertiesList()
	 * @method \Bitrix\Iblock\EO_Property_Collection getPropertiesCollection()
	 * @method \Bitrix\Iblock\EO_Property_Collection fillProperties()
	 *
	 * Common methods:
	 * ---------------
	 *
	 * @property-read \Bitrix\Main\ORM\Entity $entity
	 * @method void add(\Bitrix\Iblock\Iblock $object)
	 * @method bool has(\Bitrix\Iblock\Iblock $object)
	 * @method bool hasByPrimary($primary)
	 * @method \Bitrix\Iblock\Iblock getByPrimary($primary)
	 * @method \Bitrix\Iblock\Iblock[] getAll()
	 * @method bool remove(\Bitrix\Iblock\Iblock $object)
	 * @method void removeByPrimary($primary)
	 * @method array|\Bitrix\Main\ORM\Objectify\Collection|null fill($fields = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL) flag or array of field names
	 * @method static \Bitrix\Iblock\EO_Iblock_Collection wakeUp($data)
	 * @method \Bitrix\Main\ORM\Data\Result save($ignoreEvents = false)
	 * @method void offsetSet() ArrayAccess
	 * @method void offsetExists() ArrayAccess
	 * @method void offsetUnset() ArrayAccess
	 * @method void offsetGet() ArrayAccess
	 * @method void rewind() Iterator
	 * @method \Bitrix\Iblock\Iblock current() Iterator
	 * @method mixed key() Iterator
	 * @method void next() Iterator
	 * @method bool valid() Iterator
	 * @method int count() Countable
	 * @method \Bitrix\Iblock\EO_Iblock_Collection merge(?\Bitrix\Iblock\EO_Iblock_Collection $collection)
	 * @method bool isEmpty()
	 * @method array collectValues(int $valuesType = \Bitrix\Main\ORM\Objectify\Values::ALL, int $fieldsMask = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL, bool $recursive = false)
	 */
	class EO_Iblock_Collection implements \ArrayAccess, \Iterator, \Countable {
		/* @var \Bitrix\Iblock\IblockTable */
		static public $dataClass = '\Bitrix\Iblock\IblockTable';
	}
}
namespace Bitrix\Iblock {
	/**
	 * @method static EO_Iblock_Query query()
	 * @method static EO_Iblock_Result getByPrimary($primary, array $parameters = [])
	 * @method static EO_Iblock_Result getById($id)
	 * @method static EO_Iblock_Result getList(array $parameters = [])
	 * @method static EO_Iblock_Entity getEntity()
	 * @method static \Bitrix\Iblock\Iblock createObject($setDefaultValues = true)
	 * @method static \Bitrix\Iblock\EO_Iblock_Collection createCollection()
	 * @method static \Bitrix\Iblock\Iblock wakeUpObject($row)
	 * @method static \Bitrix\Iblock\EO_Iblock_Collection wakeUpCollection($rows)
	 */
	class IblockTable extends \Bitrix\Main\ORM\Data\DataManager {}
	/**
	 * Common methods:
	 * ---------------
	 *
	 * @method EO_Iblock_Result exec()
	 * @method \Bitrix\Iblock\Iblock fetchObject()
	 * @method \Bitrix\Iblock\EO_Iblock_Collection fetchCollection()
	 */
	class EO_Iblock_Query extends \Bitrix\Main\ORM\Query\Query {}
	/**
	 * @method \Bitrix\Iblock\Iblock fetchObject()
	 * @method \Bitrix\Iblock\EO_Iblock_Collection fetchCollection()
	 */
	class EO_Iblock_Result extends \Bitrix\Main\ORM\Query\Result {}
	/**
	 * @method \Bitrix\Iblock\Iblock createObject($setDefaultValues = true)
	 * @method \Bitrix\Iblock\EO_Iblock_Collection createCollection()
	 * @method \Bitrix\Iblock\Iblock wakeUpObject($row)
	 * @method \Bitrix\Iblock\EO_Iblock_Collection wakeUpCollection($rows)
	 */
	class EO_Iblock_Entity extends \Bitrix\Main\ORM\Entity {}
}
/* ORMENTITYANNOTATION:Bitrix\Iblock\PropertyTable */
namespace Bitrix\Iblock {
	/**
	 * Property
	 * @see \Bitrix\Iblock\PropertyTable
	 *
	 * Custom methods:
	 * ---------------
	 *
	 * @method \int getId()
	 * @method \Bitrix\Iblock\Property setId(\int|\Bitrix\Main\DB\SqlExpression $id)
	 * @method bool hasId()
	 * @method bool isIdFilled()
	 * @method bool isIdChanged()
	 * @method \Bitrix\Main\Type\DateTime getTimestampX()
	 * @method \Bitrix\Iblock\Property setTimestampX(\Bitrix\Main\Type\DateTime|\Bitrix\Main\DB\SqlExpression $timestampX)
	 * @method bool hasTimestampX()
	 * @method bool isTimestampXFilled()
	 * @method bool isTimestampXChanged()
	 * @method \Bitrix\Main\Type\DateTime remindActualTimestampX()
	 * @method \Bitrix\Main\Type\DateTime requireTimestampX()
	 * @method \Bitrix\Iblock\Property resetTimestampX()
	 * @method \Bitrix\Iblock\Property unsetTimestampX()
	 * @method \Bitrix\Main\Type\DateTime fillTimestampX()
	 * @method \int getIblockId()
	 * @method \Bitrix\Iblock\Property setIblockId(\int|\Bitrix\Main\DB\SqlExpression $iblockId)
	 * @method bool hasIblockId()
	 * @method bool isIblockIdFilled()
	 * @method bool isIblockIdChanged()
	 * @method \int remindActualIblockId()
	 * @method \int requireIblockId()
	 * @method \Bitrix\Iblock\Property resetIblockId()
	 * @method \Bitrix\Iblock\Property unsetIblockId()
	 * @method \int fillIblockId()
	 * @method \string getName()
	 * @method \Bitrix\Iblock\Property setName(\string|\Bitrix\Main\DB\SqlExpression $name)
	 * @method bool hasName()
	 * @method bool isNameFilled()
	 * @method bool isNameChanged()
	 * @method \string remindActualName()
	 * @method \string requireName()
	 * @method \Bitrix\Iblock\Property resetName()
	 * @method \Bitrix\Iblock\Property unsetName()
	 * @method \string fillName()
	 * @method \boolean getActive()
	 * @method \Bitrix\Iblock\Property setActive(\boolean|\Bitrix\Main\DB\SqlExpression $active)
	 * @method bool hasActive()
	 * @method bool isActiveFilled()
	 * @method bool isActiveChanged()
	 * @method \boolean remindActualActive()
	 * @method \boolean requireActive()
	 * @method \Bitrix\Iblock\Property resetActive()
	 * @method \Bitrix\Iblock\Property unsetActive()
	 * @method \boolean fillActive()
	 * @method \int getSort()
	 * @method \Bitrix\Iblock\Property setSort(\int|\Bitrix\Main\DB\SqlExpression $sort)
	 * @method bool hasSort()
	 * @method bool isSortFilled()
	 * @method bool isSortChanged()
	 * @method \int remindActualSort()
	 * @method \int requireSort()
	 * @method \Bitrix\Iblock\Property resetSort()
	 * @method \Bitrix\Iblock\Property unsetSort()
	 * @method \int fillSort()
	 * @method null|\string getCode()
	 * @method \Bitrix\Iblock\Property setCode(null|\string|\Bitrix\Main\DB\SqlExpression $code)
	 * @method bool hasCode()
	 * @method bool isCodeFilled()
	 * @method bool isCodeChanged()
	 * @method null|\string remindActualCode()
	 * @method null|\string requireCode()
	 * @method \Bitrix\Iblock\Property resetCode()
	 * @method \Bitrix\Iblock\Property unsetCode()
	 * @method null|\string fillCode()
	 * @method null|\string getDefaultValue()
	 * @method \Bitrix\Iblock\Property setDefaultValue(null|\string|\Bitrix\Main\DB\SqlExpression $defaultValue)
	 * @method bool hasDefaultValue()
	 * @method bool isDefaultValueFilled()
	 * @method bool isDefaultValueChanged()
	 * @method null|\string remindActualDefaultValue()
	 * @method null|\string requireDefaultValue()
	 * @method \Bitrix\Iblock\Property resetDefaultValue()
	 * @method \Bitrix\Iblock\Property unsetDefaultValue()
	 * @method null|\string fillDefaultValue()
	 * @method \string getPropertyType()
	 * @method \Bitrix\Iblock\Property setPropertyType(\string|\Bitrix\Main\DB\SqlExpression $propertyType)
	 * @method bool hasPropertyType()
	 * @method bool isPropertyTypeFilled()
	 * @method bool isPropertyTypeChanged()
	 * @method \string remindActualPropertyType()
	 * @method \string requirePropertyType()
	 * @method \Bitrix\Iblock\Property resetPropertyType()
	 * @method \Bitrix\Iblock\Property unsetPropertyType()
	 * @method \string fillPropertyType()
	 * @method \int getRowCount()
	 * @method \Bitrix\Iblock\Property setRowCount(\int|\Bitrix\Main\DB\SqlExpression $rowCount)
	 * @method bool hasRowCount()
	 * @method bool isRowCountFilled()
	 * @method bool isRowCountChanged()
	 * @method \int remindActualRowCount()
	 * @method \int requireRowCount()
	 * @method \Bitrix\Iblock\Property resetRowCount()
	 * @method \Bitrix\Iblock\Property unsetRowCount()
	 * @method \int fillRowCount()
	 * @method \int getColCount()
	 * @method \Bitrix\Iblock\Property setColCount(\int|\Bitrix\Main\DB\SqlExpression $colCount)
	 * @method bool hasColCount()
	 * @method bool isColCountFilled()
	 * @method bool isColCountChanged()
	 * @method \int remindActualColCount()
	 * @method \int requireColCount()
	 * @method \Bitrix\Iblock\Property resetColCount()
	 * @method \Bitrix\Iblock\Property unsetColCount()
	 * @method \int fillColCount()
	 * @method \string getListType()
	 * @method \Bitrix\Iblock\Property setListType(\string|\Bitrix\Main\DB\SqlExpression $listType)
	 * @method bool hasListType()
	 * @method bool isListTypeFilled()
	 * @method bool isListTypeChanged()
	 * @method \string remindActualListType()
	 * @method \string requireListType()
	 * @method \Bitrix\Iblock\Property resetListType()
	 * @method \Bitrix\Iblock\Property unsetListType()
	 * @method \string fillListType()
	 * @method \boolean getMultiple()
	 * @method \Bitrix\Iblock\Property setMultiple(\boolean|\Bitrix\Main\DB\SqlExpression $multiple)
	 * @method bool hasMultiple()
	 * @method bool isMultipleFilled()
	 * @method bool isMultipleChanged()
	 * @method \boolean remindActualMultiple()
	 * @method \boolean requireMultiple()
	 * @method \Bitrix\Iblock\Property resetMultiple()
	 * @method \Bitrix\Iblock\Property unsetMultiple()
	 * @method \boolean fillMultiple()
	 * @method null|\string getXmlId()
	 * @method \Bitrix\Iblock\Property setXmlId(null|\string|\Bitrix\Main\DB\SqlExpression $xmlId)
	 * @method bool hasXmlId()
	 * @method bool isXmlIdFilled()
	 * @method bool isXmlIdChanged()
	 * @method null|\string remindActualXmlId()
	 * @method null|\string requireXmlId()
	 * @method \Bitrix\Iblock\Property resetXmlId()
	 * @method \Bitrix\Iblock\Property unsetXmlId()
	 * @method null|\string fillXmlId()
	 * @method null|\string getFileType()
	 * @method \Bitrix\Iblock\Property setFileType(null|\string|\Bitrix\Main\DB\SqlExpression $fileType)
	 * @method bool hasFileType()
	 * @method bool isFileTypeFilled()
	 * @method bool isFileTypeChanged()
	 * @method null|\string remindActualFileType()
	 * @method null|\string requireFileType()
	 * @method \Bitrix\Iblock\Property resetFileType()
	 * @method \Bitrix\Iblock\Property unsetFileType()
	 * @method null|\string fillFileType()
	 * @method null|\int getMultipleCnt()
	 * @method \Bitrix\Iblock\Property setMultipleCnt(null|\int|\Bitrix\Main\DB\SqlExpression $multipleCnt)
	 * @method bool hasMultipleCnt()
	 * @method bool isMultipleCntFilled()
	 * @method bool isMultipleCntChanged()
	 * @method null|\int remindActualMultipleCnt()
	 * @method null|\int requireMultipleCnt()
	 * @method \Bitrix\Iblock\Property resetMultipleCnt()
	 * @method \Bitrix\Iblock\Property unsetMultipleCnt()
	 * @method null|\int fillMultipleCnt()
	 * @method null|\string getTmpId()
	 * @method \Bitrix\Iblock\Property setTmpId(null|\string|\Bitrix\Main\DB\SqlExpression $tmpId)
	 * @method bool hasTmpId()
	 * @method bool isTmpIdFilled()
	 * @method bool isTmpIdChanged()
	 * @method null|\string remindActualTmpId()
	 * @method null|\string requireTmpId()
	 * @method \Bitrix\Iblock\Property resetTmpId()
	 * @method \Bitrix\Iblock\Property unsetTmpId()
	 * @method null|\string fillTmpId()
	 * @method null|\int getLinkIblockId()
	 * @method \Bitrix\Iblock\Property setLinkIblockId(null|\int|\Bitrix\Main\DB\SqlExpression $linkIblockId)
	 * @method bool hasLinkIblockId()
	 * @method bool isLinkIblockIdFilled()
	 * @method bool isLinkIblockIdChanged()
	 * @method null|\int remindActualLinkIblockId()
	 * @method null|\int requireLinkIblockId()
	 * @method \Bitrix\Iblock\Property resetLinkIblockId()
	 * @method \Bitrix\Iblock\Property unsetLinkIblockId()
	 * @method null|\int fillLinkIblockId()
	 * @method \boolean getWithDescription()
	 * @method \Bitrix\Iblock\Property setWithDescription(\boolean|\Bitrix\Main\DB\SqlExpression $withDescription)
	 * @method bool hasWithDescription()
	 * @method bool isWithDescriptionFilled()
	 * @method bool isWithDescriptionChanged()
	 * @method \boolean remindActualWithDescription()
	 * @method \boolean requireWithDescription()
	 * @method \Bitrix\Iblock\Property resetWithDescription()
	 * @method \Bitrix\Iblock\Property unsetWithDescription()
	 * @method \boolean fillWithDescription()
	 * @method \boolean getSearchable()
	 * @method \Bitrix\Iblock\Property setSearchable(\boolean|\Bitrix\Main\DB\SqlExpression $searchable)
	 * @method bool hasSearchable()
	 * @method bool isSearchableFilled()
	 * @method bool isSearchableChanged()
	 * @method \boolean remindActualSearchable()
	 * @method \boolean requireSearchable()
	 * @method \Bitrix\Iblock\Property resetSearchable()
	 * @method \Bitrix\Iblock\Property unsetSearchable()
	 * @method \boolean fillSearchable()
	 * @method \boolean getFiltrable()
	 * @method \Bitrix\Iblock\Property setFiltrable(\boolean|\Bitrix\Main\DB\SqlExpression $filtrable)
	 * @method bool hasFiltrable()
	 * @method bool isFiltrableFilled()
	 * @method bool isFiltrableChanged()
	 * @method \boolean remindActualFiltrable()
	 * @method \boolean requireFiltrable()
	 * @method \Bitrix\Iblock\Property resetFiltrable()
	 * @method \Bitrix\Iblock\Property unsetFiltrable()
	 * @method \boolean fillFiltrable()
	 * @method \boolean getIsRequired()
	 * @method \Bitrix\Iblock\Property setIsRequired(\boolean|\Bitrix\Main\DB\SqlExpression $isRequired)
	 * @method bool hasIsRequired()
	 * @method bool isIsRequiredFilled()
	 * @method bool isIsRequiredChanged()
	 * @method \boolean remindActualIsRequired()
	 * @method \boolean requireIsRequired()
	 * @method \Bitrix\Iblock\Property resetIsRequired()
	 * @method \Bitrix\Iblock\Property unsetIsRequired()
	 * @method \boolean fillIsRequired()
	 * @method \string getVersion()
	 * @method \Bitrix\Iblock\Property setVersion(\string|\Bitrix\Main\DB\SqlExpression $version)
	 * @method bool hasVersion()
	 * @method bool isVersionFilled()
	 * @method bool isVersionChanged()
	 * @method \string remindActualVersion()
	 * @method \string requireVersion()
	 * @method \Bitrix\Iblock\Property resetVersion()
	 * @method \Bitrix\Iblock\Property unsetVersion()
	 * @method \string fillVersion()
	 * @method null|\string getUserType()
	 * @method \Bitrix\Iblock\Property setUserType(null|\string|\Bitrix\Main\DB\SqlExpression $userType)
	 * @method bool hasUserType()
	 * @method bool isUserTypeFilled()
	 * @method bool isUserTypeChanged()
	 * @method null|\string remindActualUserType()
	 * @method null|\string requireUserType()
	 * @method \Bitrix\Iblock\Property resetUserType()
	 * @method \Bitrix\Iblock\Property unsetUserType()
	 * @method null|\string fillUserType()
	 * @method null|array getUserTypeSettingsList()
	 * @method \Bitrix\Iblock\Property setUserTypeSettingsList(null|array|\Bitrix\Main\DB\SqlExpression $userTypeSettingsList)
	 * @method bool hasUserTypeSettingsList()
	 * @method bool isUserTypeSettingsListFilled()
	 * @method bool isUserTypeSettingsListChanged()
	 * @method null|array remindActualUserTypeSettingsList()
	 * @method null|array requireUserTypeSettingsList()
	 * @method \Bitrix\Iblock\Property resetUserTypeSettingsList()
	 * @method \Bitrix\Iblock\Property unsetUserTypeSettingsList()
	 * @method null|array fillUserTypeSettingsList()
	 * @method null|\string getUserTypeSettings()
	 * @method \Bitrix\Iblock\Property setUserTypeSettings(null|\string|\Bitrix\Main\DB\SqlExpression $userTypeSettings)
	 * @method bool hasUserTypeSettings()
	 * @method bool isUserTypeSettingsFilled()
	 * @method bool isUserTypeSettingsChanged()
	 * @method null|\string remindActualUserTypeSettings()
	 * @method null|\string requireUserTypeSettings()
	 * @method \Bitrix\Iblock\Property resetUserTypeSettings()
	 * @method \Bitrix\Iblock\Property unsetUserTypeSettings()
	 * @method null|\string fillUserTypeSettings()
	 * @method null|\string getHint()
	 * @method \Bitrix\Iblock\Property setHint(null|\string|\Bitrix\Main\DB\SqlExpression $hint)
	 * @method bool hasHint()
	 * @method bool isHintFilled()
	 * @method bool isHintChanged()
	 * @method null|\string remindActualHint()
	 * @method null|\string requireHint()
	 * @method \Bitrix\Iblock\Property resetHint()
	 * @method \Bitrix\Iblock\Property unsetHint()
	 * @method null|\string fillHint()
	 * @method \Bitrix\Iblock\Iblock getLinkIblock()
	 * @method \Bitrix\Iblock\Iblock remindActualLinkIblock()
	 * @method \Bitrix\Iblock\Iblock requireLinkIblock()
	 * @method \Bitrix\Iblock\Property setLinkIblock(\Bitrix\Iblock\Iblock $object)
	 * @method \Bitrix\Iblock\Property resetLinkIblock()
	 * @method \Bitrix\Iblock\Property unsetLinkIblock()
	 * @method bool hasLinkIblock()
	 * @method bool isLinkIblockFilled()
	 * @method bool isLinkIblockChanged()
	 * @method \Bitrix\Iblock\Iblock fillLinkIblock()
	 * @method \Bitrix\Iblock\Iblock getIblock()
	 * @method \Bitrix\Iblock\Iblock remindActualIblock()
	 * @method \Bitrix\Iblock\Iblock requireIblock()
	 * @method \Bitrix\Iblock\Property setIblock(\Bitrix\Iblock\Iblock $object)
	 * @method \Bitrix\Iblock\Property resetIblock()
	 * @method \Bitrix\Iblock\Property unsetIblock()
	 * @method bool hasIblock()
	 * @method bool isIblockFilled()
	 * @method bool isIblockChanged()
	 * @method \Bitrix\Iblock\Iblock fillIblock()
	 *
	 * Common methods:
	 * ---------------
	 *
	 * @property-read \Bitrix\Main\ORM\Entity $entity
	 * @property-read array $primary
	 * @property-read int $state @see \Bitrix\Main\ORM\Objectify\State
	 * @property-read \Bitrix\Main\Type\Dictionary $customData
	 * @property \Bitrix\Main\Authentication\Context $authContext
	 * @method mixed get($fieldName)
	 * @method mixed remindActual($fieldName)
	 * @method mixed require($fieldName)
	 * @method bool has($fieldName)
	 * @method bool isFilled($fieldName)
	 * @method bool isChanged($fieldName)
	 * @method \Bitrix\Iblock\Property set($fieldName, $value)
	 * @method \Bitrix\Iblock\Property reset($fieldName)
	 * @method \Bitrix\Iblock\Property unset($fieldName)
	 * @method void addTo($fieldName, $value)
	 * @method void removeFrom($fieldName, $value)
	 * @method void removeAll($fieldName)
	 * @method \Bitrix\Main\ORM\Data\Result delete()
	 * @method mixed fill($fields = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL) flag or array of field names
	 * @method mixed[] collectValues($valuesType = \Bitrix\Main\ORM\Objectify\Values::ALL, $fieldsMask = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL)
	 * @method \Bitrix\Main\ORM\Data\AddResult|\Bitrix\Main\ORM\Data\UpdateResult|\Bitrix\Main\ORM\Data\Result save()
	 * @method static \Bitrix\Iblock\Property wakeUp($data)
	 */
	class EO_Property {
		/* @var \Bitrix\Iblock\PropertyTable */
		static public $dataClass = '\Bitrix\Iblock\PropertyTable';
		/**
		 * @param bool|array $setDefaultValues
		 */
		public function __construct($setDefaultValues = true) {}
	}
}
namespace Bitrix\Iblock {
	/**
	 * EO_Property_Collection
	 *
	 * Custom methods:
	 * ---------------
	 *
	 * @method \int[] getIdList()
	 * @method \Bitrix\Main\Type\DateTime[] getTimestampXList()
	 * @method \Bitrix\Main\Type\DateTime[] fillTimestampX()
	 * @method \int[] getIblockIdList()
	 * @method \int[] fillIblockId()
	 * @method \string[] getNameList()
	 * @method \string[] fillName()
	 * @method \boolean[] getActiveList()
	 * @method \boolean[] fillActive()
	 * @method \int[] getSortList()
	 * @method \int[] fillSort()
	 * @method null|\string[] getCodeList()
	 * @method null|\string[] fillCode()
	 * @method null|\string[] getDefaultValueList()
	 * @method null|\string[] fillDefaultValue()
	 * @method \string[] getPropertyTypeList()
	 * @method \string[] fillPropertyType()
	 * @method \int[] getRowCountList()
	 * @method \int[] fillRowCount()
	 * @method \int[] getColCountList()
	 * @method \int[] fillColCount()
	 * @method \string[] getListTypeList()
	 * @method \string[] fillListType()
	 * @method \boolean[] getMultipleList()
	 * @method \boolean[] fillMultiple()
	 * @method null|\string[] getXmlIdList()
	 * @method null|\string[] fillXmlId()
	 * @method null|\string[] getFileTypeList()
	 * @method null|\string[] fillFileType()
	 * @method null|\int[] getMultipleCntList()
	 * @method null|\int[] fillMultipleCnt()
	 * @method null|\string[] getTmpIdList()
	 * @method null|\string[] fillTmpId()
	 * @method null|\int[] getLinkIblockIdList()
	 * @method null|\int[] fillLinkIblockId()
	 * @method \boolean[] getWithDescriptionList()
	 * @method \boolean[] fillWithDescription()
	 * @method \boolean[] getSearchableList()
	 * @method \boolean[] fillSearchable()
	 * @method \boolean[] getFiltrableList()
	 * @method \boolean[] fillFiltrable()
	 * @method \boolean[] getIsRequiredList()
	 * @method \boolean[] fillIsRequired()
	 * @method \string[] getVersionList()
	 * @method \string[] fillVersion()
	 * @method null|\string[] getUserTypeList()
	 * @method null|\string[] fillUserType()
	 * @method null|array[] getUserTypeSettingsListList()
	 * @method null|array[] fillUserTypeSettingsList()
	 * @method null|\string[] getUserTypeSettingsList()
	 * @method null|\string[] fillUserTypeSettings()
	 * @method null|\string[] getHintList()
	 * @method null|\string[] fillHint()
	 * @method \Bitrix\Iblock\Iblock[] getLinkIblockList()
	 * @method \Bitrix\Iblock\EO_Property_Collection getLinkIblockCollection()
	 * @method \Bitrix\Iblock\EO_Iblock_Collection fillLinkIblock()
	 * @method \Bitrix\Iblock\Iblock[] getIblockList()
	 * @method \Bitrix\Iblock\EO_Property_Collection getIblockCollection()
	 * @method \Bitrix\Iblock\EO_Iblock_Collection fillIblock()
	 *
	 * Common methods:
	 * ---------------
	 *
	 * @property-read \Bitrix\Main\ORM\Entity $entity
	 * @method void add(\Bitrix\Iblock\Property $object)
	 * @method bool has(\Bitrix\Iblock\Property $object)
	 * @method bool hasByPrimary($primary)
	 * @method \Bitrix\Iblock\Property getByPrimary($primary)
	 * @method \Bitrix\Iblock\Property[] getAll()
	 * @method bool remove(\Bitrix\Iblock\Property $object)
	 * @method void removeByPrimary($primary)
	 * @method array|\Bitrix\Main\ORM\Objectify\Collection|null fill($fields = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL) flag or array of field names
	 * @method static \Bitrix\Iblock\EO_Property_Collection wakeUp($data)
	 * @method \Bitrix\Main\ORM\Data\Result save($ignoreEvents = false)
	 * @method void offsetSet() ArrayAccess
	 * @method void offsetExists() ArrayAccess
	 * @method void offsetUnset() ArrayAccess
	 * @method void offsetGet() ArrayAccess
	 * @method void rewind() Iterator
	 * @method \Bitrix\Iblock\Property current() Iterator
	 * @method mixed key() Iterator
	 * @method void next() Iterator
	 * @method bool valid() Iterator
	 * @method int count() Countable
	 * @method \Bitrix\Iblock\EO_Property_Collection merge(?\Bitrix\Iblock\EO_Property_Collection $collection)
	 * @method bool isEmpty()
	 * @method array collectValues(int $valuesType = \Bitrix\Main\ORM\Objectify\Values::ALL, int $fieldsMask = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL, bool $recursive = false)
	 */
	class EO_Property_Collection implements \ArrayAccess, \Iterator, \Countable {
		/* @var \Bitrix\Iblock\PropertyTable */
		static public $dataClass = '\Bitrix\Iblock\PropertyTable';
	}
}
namespace Bitrix\Iblock {
	/**
	 * @method static EO_Property_Query query()
	 * @method static EO_Property_Result getByPrimary($primary, array $parameters = [])
	 * @method static EO_Property_Result getById($id)
	 * @method static EO_Property_Result getList(array $parameters = [])
	 * @method static EO_Property_Entity getEntity()
	 * @method static \Bitrix\Iblock\Property createObject($setDefaultValues = true)
	 * @method static \Bitrix\Iblock\EO_Property_Collection createCollection()
	 * @method static \Bitrix\Iblock\Property wakeUpObject($row)
	 * @method static \Bitrix\Iblock\EO_Property_Collection wakeUpCollection($rows)
	 */
	class PropertyTable extends \Bitrix\Main\ORM\Data\DataManager {}
	/**
	 * Common methods:
	 * ---------------
	 *
	 * @method EO_Property_Result exec()
	 * @method \Bitrix\Iblock\Property fetchObject()
	 * @method \Bitrix\Iblock\EO_Property_Collection fetchCollection()
	 */
	class EO_Property_Query extends \Bitrix\Main\ORM\Query\Query {}
	/**
	 * @method \Bitrix\Iblock\Property fetchObject()
	 * @method \Bitrix\Iblock\EO_Property_Collection fetchCollection()
	 */
	class EO_Property_Result extends \Bitrix\Main\ORM\Query\Result {}
	/**
	 * @method \Bitrix\Iblock\Property createObject($setDefaultValues = true)
	 * @method \Bitrix\Iblock\EO_Property_Collection createCollection()
	 * @method \Bitrix\Iblock\Property wakeUpObject($row)
	 * @method \Bitrix\Iblock\EO_Property_Collection wakeUpCollection($rows)
	 */
	class EO_Property_Entity extends \Bitrix\Main\ORM\Entity {}
}
/* ORMENTITYANNOTATION:Bitrix\Iblock\Elements\ElementTradingPlatformsTable */
namespace Bitrix\Iblock\Elements {
	/**
	 * EO_ElementTradingPlatforms
	 * @see \Bitrix\Iblock\Elements\ElementTradingPlatformsTable
	 *
	 * Custom methods:
	 * ---------------
	 *
	 * @method \int getId()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTradingPlatforms setId(\int|\Bitrix\Main\DB\SqlExpression $id)
	 * @method bool hasId()
	 * @method bool isIdFilled()
	 * @method bool isIdChanged()
	 * @method \Bitrix\Main\Type\DateTime getTimestampX()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTradingPlatforms setTimestampX(\Bitrix\Main\Type\DateTime|\Bitrix\Main\DB\SqlExpression $timestampX)
	 * @method bool hasTimestampX()
	 * @method bool isTimestampXFilled()
	 * @method bool isTimestampXChanged()
	 * @method \Bitrix\Main\Type\DateTime remindActualTimestampX()
	 * @method \Bitrix\Main\Type\DateTime requireTimestampX()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTradingPlatforms resetTimestampX()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTradingPlatforms unsetTimestampX()
	 * @method \Bitrix\Main\Type\DateTime fillTimestampX()
	 * @method \int getModifiedBy()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTradingPlatforms setModifiedBy(\int|\Bitrix\Main\DB\SqlExpression $modifiedBy)
	 * @method bool hasModifiedBy()
	 * @method bool isModifiedByFilled()
	 * @method bool isModifiedByChanged()
	 * @method \int remindActualModifiedBy()
	 * @method \int requireModifiedBy()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTradingPlatforms resetModifiedBy()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTradingPlatforms unsetModifiedBy()
	 * @method \int fillModifiedBy()
	 * @method \Bitrix\Main\Type\DateTime getDateCreate()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTradingPlatforms setDateCreate(\Bitrix\Main\Type\DateTime|\Bitrix\Main\DB\SqlExpression $dateCreate)
	 * @method bool hasDateCreate()
	 * @method bool isDateCreateFilled()
	 * @method bool isDateCreateChanged()
	 * @method \Bitrix\Main\Type\DateTime remindActualDateCreate()
	 * @method \Bitrix\Main\Type\DateTime requireDateCreate()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTradingPlatforms resetDateCreate()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTradingPlatforms unsetDateCreate()
	 * @method \Bitrix\Main\Type\DateTime fillDateCreate()
	 * @method \int getCreatedBy()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTradingPlatforms setCreatedBy(\int|\Bitrix\Main\DB\SqlExpression $createdBy)
	 * @method bool hasCreatedBy()
	 * @method bool isCreatedByFilled()
	 * @method bool isCreatedByChanged()
	 * @method \int remindActualCreatedBy()
	 * @method \int requireCreatedBy()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTradingPlatforms resetCreatedBy()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTradingPlatforms unsetCreatedBy()
	 * @method \int fillCreatedBy()
	 * @method \int getIblockId()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTradingPlatforms setIblockId(\int|\Bitrix\Main\DB\SqlExpression $iblockId)
	 * @method bool hasIblockId()
	 * @method bool isIblockIdFilled()
	 * @method bool isIblockIdChanged()
	 * @method \int remindActualIblockId()
	 * @method \int requireIblockId()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTradingPlatforms resetIblockId()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTradingPlatforms unsetIblockId()
	 * @method \int fillIblockId()
	 * @method \int getIblockSectionId()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTradingPlatforms setIblockSectionId(\int|\Bitrix\Main\DB\SqlExpression $iblockSectionId)
	 * @method bool hasIblockSectionId()
	 * @method bool isIblockSectionIdFilled()
	 * @method bool isIblockSectionIdChanged()
	 * @method \int remindActualIblockSectionId()
	 * @method \int requireIblockSectionId()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTradingPlatforms resetIblockSectionId()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTradingPlatforms unsetIblockSectionId()
	 * @method \int fillIblockSectionId()
	 * @method \boolean getActive()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTradingPlatforms setActive(\boolean|\Bitrix\Main\DB\SqlExpression $active)
	 * @method bool hasActive()
	 * @method bool isActiveFilled()
	 * @method bool isActiveChanged()
	 * @method \boolean remindActualActive()
	 * @method \boolean requireActive()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTradingPlatforms resetActive()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTradingPlatforms unsetActive()
	 * @method \boolean fillActive()
	 * @method \Bitrix\Main\Type\DateTime getActiveFrom()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTradingPlatforms setActiveFrom(\Bitrix\Main\Type\DateTime|\Bitrix\Main\DB\SqlExpression $activeFrom)
	 * @method bool hasActiveFrom()
	 * @method bool isActiveFromFilled()
	 * @method bool isActiveFromChanged()
	 * @method \Bitrix\Main\Type\DateTime remindActualActiveFrom()
	 * @method \Bitrix\Main\Type\DateTime requireActiveFrom()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTradingPlatforms resetActiveFrom()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTradingPlatforms unsetActiveFrom()
	 * @method \Bitrix\Main\Type\DateTime fillActiveFrom()
	 * @method \Bitrix\Main\Type\DateTime getActiveTo()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTradingPlatforms setActiveTo(\Bitrix\Main\Type\DateTime|\Bitrix\Main\DB\SqlExpression $activeTo)
	 * @method bool hasActiveTo()
	 * @method bool isActiveToFilled()
	 * @method bool isActiveToChanged()
	 * @method \Bitrix\Main\Type\DateTime remindActualActiveTo()
	 * @method \Bitrix\Main\Type\DateTime requireActiveTo()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTradingPlatforms resetActiveTo()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTradingPlatforms unsetActiveTo()
	 * @method \Bitrix\Main\Type\DateTime fillActiveTo()
	 * @method \int getSort()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTradingPlatforms setSort(\int|\Bitrix\Main\DB\SqlExpression $sort)
	 * @method bool hasSort()
	 * @method bool isSortFilled()
	 * @method bool isSortChanged()
	 * @method \int remindActualSort()
	 * @method \int requireSort()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTradingPlatforms resetSort()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTradingPlatforms unsetSort()
	 * @method \int fillSort()
	 * @method \string getName()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTradingPlatforms setName(\string|\Bitrix\Main\DB\SqlExpression $name)
	 * @method bool hasName()
	 * @method bool isNameFilled()
	 * @method bool isNameChanged()
	 * @method \string remindActualName()
	 * @method \string requireName()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTradingPlatforms resetName()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTradingPlatforms unsetName()
	 * @method \string fillName()
	 * @method \int getPreviewPicture()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTradingPlatforms setPreviewPicture(\int|\Bitrix\Main\DB\SqlExpression $previewPicture)
	 * @method bool hasPreviewPicture()
	 * @method bool isPreviewPictureFilled()
	 * @method bool isPreviewPictureChanged()
	 * @method \int remindActualPreviewPicture()
	 * @method \int requirePreviewPicture()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTradingPlatforms resetPreviewPicture()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTradingPlatforms unsetPreviewPicture()
	 * @method \int fillPreviewPicture()
	 * @method \string getPreviewText()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTradingPlatforms setPreviewText(\string|\Bitrix\Main\DB\SqlExpression $previewText)
	 * @method bool hasPreviewText()
	 * @method bool isPreviewTextFilled()
	 * @method bool isPreviewTextChanged()
	 * @method \string remindActualPreviewText()
	 * @method \string requirePreviewText()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTradingPlatforms resetPreviewText()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTradingPlatforms unsetPreviewText()
	 * @method \string fillPreviewText()
	 * @method \string getPreviewTextType()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTradingPlatforms setPreviewTextType(\string|\Bitrix\Main\DB\SqlExpression $previewTextType)
	 * @method bool hasPreviewTextType()
	 * @method bool isPreviewTextTypeFilled()
	 * @method bool isPreviewTextTypeChanged()
	 * @method \string remindActualPreviewTextType()
	 * @method \string requirePreviewTextType()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTradingPlatforms resetPreviewTextType()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTradingPlatforms unsetPreviewTextType()
	 * @method \string fillPreviewTextType()
	 * @method \int getDetailPicture()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTradingPlatforms setDetailPicture(\int|\Bitrix\Main\DB\SqlExpression $detailPicture)
	 * @method bool hasDetailPicture()
	 * @method bool isDetailPictureFilled()
	 * @method bool isDetailPictureChanged()
	 * @method \int remindActualDetailPicture()
	 * @method \int requireDetailPicture()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTradingPlatforms resetDetailPicture()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTradingPlatforms unsetDetailPicture()
	 * @method \int fillDetailPicture()
	 * @method \string getDetailText()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTradingPlatforms setDetailText(\string|\Bitrix\Main\DB\SqlExpression $detailText)
	 * @method bool hasDetailText()
	 * @method bool isDetailTextFilled()
	 * @method bool isDetailTextChanged()
	 * @method \string remindActualDetailText()
	 * @method \string requireDetailText()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTradingPlatforms resetDetailText()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTradingPlatforms unsetDetailText()
	 * @method \string fillDetailText()
	 * @method \string getDetailTextType()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTradingPlatforms setDetailTextType(\string|\Bitrix\Main\DB\SqlExpression $detailTextType)
	 * @method bool hasDetailTextType()
	 * @method bool isDetailTextTypeFilled()
	 * @method bool isDetailTextTypeChanged()
	 * @method \string remindActualDetailTextType()
	 * @method \string requireDetailTextType()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTradingPlatforms resetDetailTextType()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTradingPlatforms unsetDetailTextType()
	 * @method \string fillDetailTextType()
	 * @method \string getSearchableContent()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTradingPlatforms setSearchableContent(\string|\Bitrix\Main\DB\SqlExpression $searchableContent)
	 * @method bool hasSearchableContent()
	 * @method bool isSearchableContentFilled()
	 * @method bool isSearchableContentChanged()
	 * @method \string remindActualSearchableContent()
	 * @method \string requireSearchableContent()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTradingPlatforms resetSearchableContent()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTradingPlatforms unsetSearchableContent()
	 * @method \string fillSearchableContent()
	 * @method \int getWfStatusId()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTradingPlatforms setWfStatusId(\int|\Bitrix\Main\DB\SqlExpression $wfStatusId)
	 * @method bool hasWfStatusId()
	 * @method bool isWfStatusIdFilled()
	 * @method bool isWfStatusIdChanged()
	 * @method \int remindActualWfStatusId()
	 * @method \int requireWfStatusId()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTradingPlatforms resetWfStatusId()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTradingPlatforms unsetWfStatusId()
	 * @method \int fillWfStatusId()
	 * @method \int getWfParentElementId()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTradingPlatforms setWfParentElementId(\int|\Bitrix\Main\DB\SqlExpression $wfParentElementId)
	 * @method bool hasWfParentElementId()
	 * @method bool isWfParentElementIdFilled()
	 * @method bool isWfParentElementIdChanged()
	 * @method \int remindActualWfParentElementId()
	 * @method \int requireWfParentElementId()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTradingPlatforms resetWfParentElementId()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTradingPlatforms unsetWfParentElementId()
	 * @method \int fillWfParentElementId()
	 * @method \string getWfNew()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTradingPlatforms setWfNew(\string|\Bitrix\Main\DB\SqlExpression $wfNew)
	 * @method bool hasWfNew()
	 * @method bool isWfNewFilled()
	 * @method bool isWfNewChanged()
	 * @method \string remindActualWfNew()
	 * @method \string requireWfNew()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTradingPlatforms resetWfNew()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTradingPlatforms unsetWfNew()
	 * @method \string fillWfNew()
	 * @method \int getWfLockedBy()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTradingPlatforms setWfLockedBy(\int|\Bitrix\Main\DB\SqlExpression $wfLockedBy)
	 * @method bool hasWfLockedBy()
	 * @method bool isWfLockedByFilled()
	 * @method bool isWfLockedByChanged()
	 * @method \int remindActualWfLockedBy()
	 * @method \int requireWfLockedBy()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTradingPlatforms resetWfLockedBy()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTradingPlatforms unsetWfLockedBy()
	 * @method \int fillWfLockedBy()
	 * @method \Bitrix\Main\Type\DateTime getWfDateLock()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTradingPlatforms setWfDateLock(\Bitrix\Main\Type\DateTime|\Bitrix\Main\DB\SqlExpression $wfDateLock)
	 * @method bool hasWfDateLock()
	 * @method bool isWfDateLockFilled()
	 * @method bool isWfDateLockChanged()
	 * @method \Bitrix\Main\Type\DateTime remindActualWfDateLock()
	 * @method \Bitrix\Main\Type\DateTime requireWfDateLock()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTradingPlatforms resetWfDateLock()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTradingPlatforms unsetWfDateLock()
	 * @method \Bitrix\Main\Type\DateTime fillWfDateLock()
	 * @method \string getWfComments()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTradingPlatforms setWfComments(\string|\Bitrix\Main\DB\SqlExpression $wfComments)
	 * @method bool hasWfComments()
	 * @method bool isWfCommentsFilled()
	 * @method bool isWfCommentsChanged()
	 * @method \string remindActualWfComments()
	 * @method \string requireWfComments()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTradingPlatforms resetWfComments()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTradingPlatforms unsetWfComments()
	 * @method \string fillWfComments()
	 * @method \boolean getInSections()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTradingPlatforms setInSections(\boolean|\Bitrix\Main\DB\SqlExpression $inSections)
	 * @method bool hasInSections()
	 * @method bool isInSectionsFilled()
	 * @method bool isInSectionsChanged()
	 * @method \boolean remindActualInSections()
	 * @method \boolean requireInSections()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTradingPlatforms resetInSections()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTradingPlatforms unsetInSections()
	 * @method \boolean fillInSections()
	 * @method \string getXmlId()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTradingPlatforms setXmlId(\string|\Bitrix\Main\DB\SqlExpression $xmlId)
	 * @method bool hasXmlId()
	 * @method bool isXmlIdFilled()
	 * @method bool isXmlIdChanged()
	 * @method \string remindActualXmlId()
	 * @method \string requireXmlId()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTradingPlatforms resetXmlId()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTradingPlatforms unsetXmlId()
	 * @method \string fillXmlId()
	 * @method \string getCode()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTradingPlatforms setCode(\string|\Bitrix\Main\DB\SqlExpression $code)
	 * @method bool hasCode()
	 * @method bool isCodeFilled()
	 * @method bool isCodeChanged()
	 * @method \string remindActualCode()
	 * @method \string requireCode()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTradingPlatforms resetCode()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTradingPlatforms unsetCode()
	 * @method \string fillCode()
	 * @method \string getTags()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTradingPlatforms setTags(\string|\Bitrix\Main\DB\SqlExpression $tags)
	 * @method bool hasTags()
	 * @method bool isTagsFilled()
	 * @method bool isTagsChanged()
	 * @method \string remindActualTags()
	 * @method \string requireTags()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTradingPlatforms resetTags()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTradingPlatforms unsetTags()
	 * @method \string fillTags()
	 * @method \string getTmpId()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTradingPlatforms setTmpId(\string|\Bitrix\Main\DB\SqlExpression $tmpId)
	 * @method bool hasTmpId()
	 * @method bool isTmpIdFilled()
	 * @method bool isTmpIdChanged()
	 * @method \string remindActualTmpId()
	 * @method \string requireTmpId()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTradingPlatforms resetTmpId()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTradingPlatforms unsetTmpId()
	 * @method \string fillTmpId()
	 * @method \int getShowCounter()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTradingPlatforms setShowCounter(\int|\Bitrix\Main\DB\SqlExpression $showCounter)
	 * @method bool hasShowCounter()
	 * @method bool isShowCounterFilled()
	 * @method bool isShowCounterChanged()
	 * @method \int remindActualShowCounter()
	 * @method \int requireShowCounter()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTradingPlatforms resetShowCounter()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTradingPlatforms unsetShowCounter()
	 * @method \int fillShowCounter()
	 * @method \Bitrix\Main\Type\DateTime getShowCounterStart()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTradingPlatforms setShowCounterStart(\Bitrix\Main\Type\DateTime|\Bitrix\Main\DB\SqlExpression $showCounterStart)
	 * @method bool hasShowCounterStart()
	 * @method bool isShowCounterStartFilled()
	 * @method bool isShowCounterStartChanged()
	 * @method \Bitrix\Main\Type\DateTime remindActualShowCounterStart()
	 * @method \Bitrix\Main\Type\DateTime requireShowCounterStart()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTradingPlatforms resetShowCounterStart()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTradingPlatforms unsetShowCounterStart()
	 * @method \Bitrix\Main\Type\DateTime fillShowCounterStart()
	 * @method \Bitrix\Iblock\Iblock getIblock()
	 * @method \Bitrix\Iblock\Iblock remindActualIblock()
	 * @method \Bitrix\Iblock\Iblock requireIblock()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTradingPlatforms setIblock(\Bitrix\Iblock\Iblock $object)
	 * @method \Bitrix\Iblock\Elements\EO_ElementTradingPlatforms resetIblock()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTradingPlatforms unsetIblock()
	 * @method bool hasIblock()
	 * @method bool isIblockFilled()
	 * @method bool isIblockChanged()
	 * @method \Bitrix\Iblock\Iblock fillIblock()
	 * @method \Bitrix\Iblock\EO_Element getWfParentElement()
	 * @method \Bitrix\Iblock\EO_Element remindActualWfParentElement()
	 * @method \Bitrix\Iblock\EO_Element requireWfParentElement()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTradingPlatforms setWfParentElement(\Bitrix\Iblock\EO_Element $object)
	 * @method \Bitrix\Iblock\Elements\EO_ElementTradingPlatforms resetWfParentElement()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTradingPlatforms unsetWfParentElement()
	 * @method bool hasWfParentElement()
	 * @method bool isWfParentElementFilled()
	 * @method bool isWfParentElementChanged()
	 * @method \Bitrix\Iblock\EO_Element fillWfParentElement()
	 * @method \Bitrix\Iblock\EO_Section getIblockSection()
	 * @method \Bitrix\Iblock\EO_Section remindActualIblockSection()
	 * @method \Bitrix\Iblock\EO_Section requireIblockSection()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTradingPlatforms setIblockSection(\Bitrix\Iblock\EO_Section $object)
	 * @method \Bitrix\Iblock\Elements\EO_ElementTradingPlatforms resetIblockSection()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTradingPlatforms unsetIblockSection()
	 * @method bool hasIblockSection()
	 * @method bool isIblockSectionFilled()
	 * @method bool isIblockSectionChanged()
	 * @method \Bitrix\Iblock\EO_Section fillIblockSection()
	 * @method \Bitrix\Main\EO_User getModifiedByUser()
	 * @method \Bitrix\Main\EO_User remindActualModifiedByUser()
	 * @method \Bitrix\Main\EO_User requireModifiedByUser()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTradingPlatforms setModifiedByUser(\Bitrix\Main\EO_User $object)
	 * @method \Bitrix\Iblock\Elements\EO_ElementTradingPlatforms resetModifiedByUser()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTradingPlatforms unsetModifiedByUser()
	 * @method bool hasModifiedByUser()
	 * @method bool isModifiedByUserFilled()
	 * @method bool isModifiedByUserChanged()
	 * @method \Bitrix\Main\EO_User fillModifiedByUser()
	 * @method \Bitrix\Main\EO_User getCreatedByUser()
	 * @method \Bitrix\Main\EO_User remindActualCreatedByUser()
	 * @method \Bitrix\Main\EO_User requireCreatedByUser()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTradingPlatforms setCreatedByUser(\Bitrix\Main\EO_User $object)
	 * @method \Bitrix\Iblock\Elements\EO_ElementTradingPlatforms resetCreatedByUser()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTradingPlatforms unsetCreatedByUser()
	 * @method bool hasCreatedByUser()
	 * @method bool isCreatedByUserFilled()
	 * @method bool isCreatedByUserChanged()
	 * @method \Bitrix\Main\EO_User fillCreatedByUser()
	 * @method \Bitrix\Main\EO_User getWfLockedByUser()
	 * @method \Bitrix\Main\EO_User remindActualWfLockedByUser()
	 * @method \Bitrix\Main\EO_User requireWfLockedByUser()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTradingPlatforms setWfLockedByUser(\Bitrix\Main\EO_User $object)
	 * @method \Bitrix\Iblock\Elements\EO_ElementTradingPlatforms resetWfLockedByUser()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTradingPlatforms unsetWfLockedByUser()
	 * @method bool hasWfLockedByUser()
	 * @method bool isWfLockedByUserFilled()
	 * @method bool isWfLockedByUserChanged()
	 * @method \Bitrix\Main\EO_User fillWfLockedByUser()
	 * @method \Bitrix\Iblock\EO_Section_Collection getSections()
	 * @method \Bitrix\Iblock\EO_Section_Collection requireSections()
	 * @method \Bitrix\Iblock\EO_Section_Collection fillSections()
	 * @method bool hasSections()
	 * @method bool isSectionsFilled()
	 * @method bool isSectionsChanged()
	 * @method void addToSections(\Bitrix\Iblock\EO_Section $section)
	 * @method void removeFromSections(\Bitrix\Iblock\EO_Section $section)
	 * @method void removeAllSections()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTradingPlatforms resetSections()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTradingPlatforms unsetSections()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty1 getPublicKey()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty1 remindActualPublicKey()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty1 requirePublicKey()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTradingPlatforms setPublicKey(\Bitrix\Iblock\Elements\EO_IblockProperty1|\Bitrix\Iblock\ORM\PropertyValue|\string $object)
	 * @method \Bitrix\Iblock\Elements\EO_ElementTradingPlatforms resetPublicKey()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTradingPlatforms unsetPublicKey()
	 * @method bool hasPublicKey()
	 * @method bool isPublicKeyFilled()
	 * @method bool isPublicKeyChanged()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty1 fillPublicKey()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty2 getSecretKey()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty2 remindActualSecretKey()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty2 requireSecretKey()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTradingPlatforms setSecretKey(\Bitrix\Iblock\Elements\EO_IblockProperty2|\Bitrix\Iblock\ORM\PropertyValue|\string $object)
	 * @method \Bitrix\Iblock\Elements\EO_ElementTradingPlatforms resetSecretKey()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTradingPlatforms unsetSecretKey()
	 * @method bool hasSecretKey()
	 * @method bool isSecretKeyFilled()
	 * @method bool isSecretKeyChanged()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty2 fillSecretKey()
	 *
	 * Common methods:
	 * ---------------
	 *
	 * @property-read \Bitrix\Main\ORM\Entity $entity
	 * @property-read array $primary
	 * @property-read int $state @see \Bitrix\Main\ORM\Objectify\State
	 * @property-read \Bitrix\Main\Type\Dictionary $customData
	 * @property \Bitrix\Main\Authentication\Context $authContext
	 * @method mixed get($fieldName)
	 * @method mixed remindActual($fieldName)
	 * @method mixed require($fieldName)
	 * @method bool has($fieldName)
	 * @method bool isFilled($fieldName)
	 * @method bool isChanged($fieldName)
	 * @method \Bitrix\Iblock\Elements\EO_ElementTradingPlatforms set($fieldName, $value)
	 * @method \Bitrix\Iblock\Elements\EO_ElementTradingPlatforms reset($fieldName)
	 * @method \Bitrix\Iblock\Elements\EO_ElementTradingPlatforms unset($fieldName)
	 * @method void addTo($fieldName, $value)
	 * @method void removeFrom($fieldName, $value)
	 * @method void removeAll($fieldName)
	 * @method \Bitrix\Main\ORM\Data\Result delete()
	 * @method mixed fill($fields = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL) flag or array of field names
	 * @method mixed[] collectValues($valuesType = \Bitrix\Main\ORM\Objectify\Values::ALL, $fieldsMask = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL)
	 * @method \Bitrix\Main\ORM\Data\AddResult|\Bitrix\Main\ORM\Data\UpdateResult|\Bitrix\Main\ORM\Data\Result save()
	 * @method static \Bitrix\Iblock\Elements\EO_ElementTradingPlatforms wakeUp($data)
	 */
	class EO_ElementTradingPlatforms {
		/* @var \Bitrix\Iblock\Elements\ElementTradingPlatformsTable */
		static public $dataClass = '\Bitrix\Iblock\Elements\ElementTradingPlatformsTable';
		/**
		 * @param bool|array $setDefaultValues
		 */
		public function __construct($setDefaultValues = true) {}
	}
}
namespace Bitrix\Iblock\Elements {
	/**
	 * EO_ElementTradingPlatforms_Collection
	 *
	 * Custom methods:
	 * ---------------
	 *
	 * @method \int[] getIdList()
	 * @method \Bitrix\Main\Type\DateTime[] getTimestampXList()
	 * @method \Bitrix\Main\Type\DateTime[] fillTimestampX()
	 * @method \int[] getModifiedByList()
	 * @method \int[] fillModifiedBy()
	 * @method \Bitrix\Main\Type\DateTime[] getDateCreateList()
	 * @method \Bitrix\Main\Type\DateTime[] fillDateCreate()
	 * @method \int[] getCreatedByList()
	 * @method \int[] fillCreatedBy()
	 * @method \int[] getIblockIdList()
	 * @method \int[] fillIblockId()
	 * @method \int[] getIblockSectionIdList()
	 * @method \int[] fillIblockSectionId()
	 * @method \boolean[] getActiveList()
	 * @method \boolean[] fillActive()
	 * @method \Bitrix\Main\Type\DateTime[] getActiveFromList()
	 * @method \Bitrix\Main\Type\DateTime[] fillActiveFrom()
	 * @method \Bitrix\Main\Type\DateTime[] getActiveToList()
	 * @method \Bitrix\Main\Type\DateTime[] fillActiveTo()
	 * @method \int[] getSortList()
	 * @method \int[] fillSort()
	 * @method \string[] getNameList()
	 * @method \string[] fillName()
	 * @method \int[] getPreviewPictureList()
	 * @method \int[] fillPreviewPicture()
	 * @method \string[] getPreviewTextList()
	 * @method \string[] fillPreviewText()
	 * @method \string[] getPreviewTextTypeList()
	 * @method \string[] fillPreviewTextType()
	 * @method \int[] getDetailPictureList()
	 * @method \int[] fillDetailPicture()
	 * @method \string[] getDetailTextList()
	 * @method \string[] fillDetailText()
	 * @method \string[] getDetailTextTypeList()
	 * @method \string[] fillDetailTextType()
	 * @method \string[] getSearchableContentList()
	 * @method \string[] fillSearchableContent()
	 * @method \int[] getWfStatusIdList()
	 * @method \int[] fillWfStatusId()
	 * @method \int[] getWfParentElementIdList()
	 * @method \int[] fillWfParentElementId()
	 * @method \string[] getWfNewList()
	 * @method \string[] fillWfNew()
	 * @method \int[] getWfLockedByList()
	 * @method \int[] fillWfLockedBy()
	 * @method \Bitrix\Main\Type\DateTime[] getWfDateLockList()
	 * @method \Bitrix\Main\Type\DateTime[] fillWfDateLock()
	 * @method \string[] getWfCommentsList()
	 * @method \string[] fillWfComments()
	 * @method \boolean[] getInSectionsList()
	 * @method \boolean[] fillInSections()
	 * @method \string[] getXmlIdList()
	 * @method \string[] fillXmlId()
	 * @method \string[] getCodeList()
	 * @method \string[] fillCode()
	 * @method \string[] getTagsList()
	 * @method \string[] fillTags()
	 * @method \string[] getTmpIdList()
	 * @method \string[] fillTmpId()
	 * @method \int[] getShowCounterList()
	 * @method \int[] fillShowCounter()
	 * @method \Bitrix\Main\Type\DateTime[] getShowCounterStartList()
	 * @method \Bitrix\Main\Type\DateTime[] fillShowCounterStart()
	 * @method \Bitrix\Iblock\Iblock[] getIblockList()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTradingPlatforms_Collection getIblockCollection()
	 * @method \Bitrix\Iblock\EO_Iblock_Collection fillIblock()
	 * @method \Bitrix\Iblock\EO_Element[] getWfParentElementList()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTradingPlatforms_Collection getWfParentElementCollection()
	 * @method \Bitrix\Iblock\EO_Element_Collection fillWfParentElement()
	 * @method \Bitrix\Iblock\EO_Section[] getIblockSectionList()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTradingPlatforms_Collection getIblockSectionCollection()
	 * @method \Bitrix\Iblock\EO_Section_Collection fillIblockSection()
	 * @method \Bitrix\Main\EO_User[] getModifiedByUserList()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTradingPlatforms_Collection getModifiedByUserCollection()
	 * @method \Bitrix\Main\EO_User_Collection fillModifiedByUser()
	 * @method \Bitrix\Main\EO_User[] getCreatedByUserList()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTradingPlatforms_Collection getCreatedByUserCollection()
	 * @method \Bitrix\Main\EO_User_Collection fillCreatedByUser()
	 * @method \Bitrix\Main\EO_User[] getWfLockedByUserList()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTradingPlatforms_Collection getWfLockedByUserCollection()
	 * @method \Bitrix\Main\EO_User_Collection fillWfLockedByUser()
	 * @method \Bitrix\Iblock\EO_Section_Collection[] getSectionsList()
	 * @method \Bitrix\Iblock\EO_Section_Collection getSectionsCollection()
	 * @method \Bitrix\Iblock\EO_Section_Collection fillSections()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty1[] getPublicKeyList()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTradingPlatforms_Collection getPublicKeyCollection()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty1_Collection fillPublicKey()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty2[] getSecretKeyList()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTradingPlatforms_Collection getSecretKeyCollection()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty2_Collection fillSecretKey()
	 *
	 * Common methods:
	 * ---------------
	 *
	 * @property-read \Bitrix\Main\ORM\Entity $entity
	 * @method void add(\Bitrix\Iblock\Elements\EO_ElementTradingPlatforms $object)
	 * @method bool has(\Bitrix\Iblock\Elements\EO_ElementTradingPlatforms $object)
	 * @method bool hasByPrimary($primary)
	 * @method \Bitrix\Iblock\Elements\EO_ElementTradingPlatforms getByPrimary($primary)
	 * @method \Bitrix\Iblock\Elements\EO_ElementTradingPlatforms[] getAll()
	 * @method bool remove(\Bitrix\Iblock\Elements\EO_ElementTradingPlatforms $object)
	 * @method void removeByPrimary($primary)
	 * @method array|\Bitrix\Main\ORM\Objectify\Collection|null fill($fields = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL) flag or array of field names
	 * @method static \Bitrix\Iblock\Elements\EO_ElementTradingPlatforms_Collection wakeUp($data)
	 * @method \Bitrix\Main\ORM\Data\Result save($ignoreEvents = false)
	 * @method void offsetSet() ArrayAccess
	 * @method void offsetExists() ArrayAccess
	 * @method void offsetUnset() ArrayAccess
	 * @method void offsetGet() ArrayAccess
	 * @method void rewind() Iterator
	 * @method \Bitrix\Iblock\Elements\EO_ElementTradingPlatforms current() Iterator
	 * @method mixed key() Iterator
	 * @method void next() Iterator
	 * @method bool valid() Iterator
	 * @method int count() Countable
	 * @method \Bitrix\Iblock\Elements\EO_ElementTradingPlatforms_Collection merge(?\Bitrix\Iblock\Elements\EO_ElementTradingPlatforms_Collection $collection)
	 * @method bool isEmpty()
	 * @method array collectValues(int $valuesType = \Bitrix\Main\ORM\Objectify\Values::ALL, int $fieldsMask = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL, bool $recursive = false)
	 */
	class EO_ElementTradingPlatforms_Collection implements \ArrayAccess, \Iterator, \Countable {
		/* @var \Bitrix\Iblock\Elements\ElementTradingPlatformsTable */
		static public $dataClass = '\Bitrix\Iblock\Elements\ElementTradingPlatformsTable';
	}
}
namespace Bitrix\Iblock\Elements {
	/**
	 * @method static \Bitrix\Iblock\ORM\Query query()
	 * @method static EO_ElementTradingPlatforms_Result getByPrimary($primary, array $parameters = [])
	 * @method static EO_ElementTradingPlatforms_Result getById($id)
	 * @method static EO_ElementTradingPlatforms_Result getList(array $parameters = [])
	 * @method static EO_ElementTradingPlatforms_Entity getEntity()
	 * @method static \Bitrix\Iblock\Elements\EO_ElementTradingPlatforms createObject($setDefaultValues = true)
	 * @method static \Bitrix\Iblock\Elements\EO_ElementTradingPlatforms_Collection createCollection()
	 * @method static \Bitrix\Iblock\Elements\EO_ElementTradingPlatforms wakeUpObject($row)
	 * @method static \Bitrix\Iblock\Elements\EO_ElementTradingPlatforms_Collection wakeUpCollection($rows)
	 */
	class ElementTradingPlatformsTable extends \Bitrix\Main\ORM\Data\DataManager {}
	/**
	 * Common methods:
	 * ---------------
	 *
	 * @method EO_ElementTradingPlatforms_Result exec()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTradingPlatforms fetchObject()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTradingPlatforms_Collection fetchCollection()
	 */
	class EO_ElementTradingPlatforms_Query extends \Bitrix\Main\ORM\Query\Query {}
	/**
	 * @method \Bitrix\Iblock\Elements\EO_ElementTradingPlatforms fetchObject()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTradingPlatforms_Collection fetchCollection()
	 */
	class EO_ElementTradingPlatforms_Result extends \Bitrix\Main\ORM\Query\Result {}
	/**
	 * @method \Bitrix\Iblock\Elements\EO_ElementTradingPlatforms createObject($setDefaultValues = true)
	 * @method \Bitrix\Iblock\Elements\EO_ElementTradingPlatforms_Collection createCollection()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTradingPlatforms wakeUpObject($row)
	 * @method \Bitrix\Iblock\Elements\EO_ElementTradingPlatforms_Collection wakeUpCollection($rows)
	 */
	class EO_ElementTradingPlatforms_Entity extends \Bitrix\Main\ORM\Entity {}
}
/* ORMENTITYANNOTATION:Bitrix\Iblock\ORM\ElementV2Table */
namespace Bitrix\Iblock\ORM {
	/**
	 * EO_ElementV2
	 * @see \Bitrix\Iblock\ORM\ElementV2Table
	 *
	 * Custom methods:
	 * ---------------
	 *
	 * @method \int getId()
	 * @method \Bitrix\Iblock\ORM\EO_ElementV2 setId(\int|\Bitrix\Main\DB\SqlExpression $id)
	 * @method bool hasId()
	 * @method bool isIdFilled()
	 * @method bool isIdChanged()
	 * @method \Bitrix\Main\Type\DateTime getTimestampX()
	 * @method \Bitrix\Iblock\ORM\EO_ElementV2 setTimestampX(\Bitrix\Main\Type\DateTime|\Bitrix\Main\DB\SqlExpression $timestampX)
	 * @method bool hasTimestampX()
	 * @method bool isTimestampXFilled()
	 * @method bool isTimestampXChanged()
	 * @method \Bitrix\Main\Type\DateTime remindActualTimestampX()
	 * @method \Bitrix\Main\Type\DateTime requireTimestampX()
	 * @method \Bitrix\Iblock\ORM\EO_ElementV2 resetTimestampX()
	 * @method \Bitrix\Iblock\ORM\EO_ElementV2 unsetTimestampX()
	 * @method \Bitrix\Main\Type\DateTime fillTimestampX()
	 * @method \int getModifiedBy()
	 * @method \Bitrix\Iblock\ORM\EO_ElementV2 setModifiedBy(\int|\Bitrix\Main\DB\SqlExpression $modifiedBy)
	 * @method bool hasModifiedBy()
	 * @method bool isModifiedByFilled()
	 * @method bool isModifiedByChanged()
	 * @method \int remindActualModifiedBy()
	 * @method \int requireModifiedBy()
	 * @method \Bitrix\Iblock\ORM\EO_ElementV2 resetModifiedBy()
	 * @method \Bitrix\Iblock\ORM\EO_ElementV2 unsetModifiedBy()
	 * @method \int fillModifiedBy()
	 * @method \Bitrix\Main\Type\DateTime getDateCreate()
	 * @method \Bitrix\Iblock\ORM\EO_ElementV2 setDateCreate(\Bitrix\Main\Type\DateTime|\Bitrix\Main\DB\SqlExpression $dateCreate)
	 * @method bool hasDateCreate()
	 * @method bool isDateCreateFilled()
	 * @method bool isDateCreateChanged()
	 * @method \Bitrix\Main\Type\DateTime remindActualDateCreate()
	 * @method \Bitrix\Main\Type\DateTime requireDateCreate()
	 * @method \Bitrix\Iblock\ORM\EO_ElementV2 resetDateCreate()
	 * @method \Bitrix\Iblock\ORM\EO_ElementV2 unsetDateCreate()
	 * @method \Bitrix\Main\Type\DateTime fillDateCreate()
	 * @method \int getCreatedBy()
	 * @method \Bitrix\Iblock\ORM\EO_ElementV2 setCreatedBy(\int|\Bitrix\Main\DB\SqlExpression $createdBy)
	 * @method bool hasCreatedBy()
	 * @method bool isCreatedByFilled()
	 * @method bool isCreatedByChanged()
	 * @method \int remindActualCreatedBy()
	 * @method \int requireCreatedBy()
	 * @method \Bitrix\Iblock\ORM\EO_ElementV2 resetCreatedBy()
	 * @method \Bitrix\Iblock\ORM\EO_ElementV2 unsetCreatedBy()
	 * @method \int fillCreatedBy()
	 * @method \int getIblockId()
	 * @method \Bitrix\Iblock\ORM\EO_ElementV2 setIblockId(\int|\Bitrix\Main\DB\SqlExpression $iblockId)
	 * @method bool hasIblockId()
	 * @method bool isIblockIdFilled()
	 * @method bool isIblockIdChanged()
	 * @method \int remindActualIblockId()
	 * @method \int requireIblockId()
	 * @method \Bitrix\Iblock\ORM\EO_ElementV2 resetIblockId()
	 * @method \Bitrix\Iblock\ORM\EO_ElementV2 unsetIblockId()
	 * @method \int fillIblockId()
	 * @method \int getIblockSectionId()
	 * @method \Bitrix\Iblock\ORM\EO_ElementV2 setIblockSectionId(\int|\Bitrix\Main\DB\SqlExpression $iblockSectionId)
	 * @method bool hasIblockSectionId()
	 * @method bool isIblockSectionIdFilled()
	 * @method bool isIblockSectionIdChanged()
	 * @method \int remindActualIblockSectionId()
	 * @method \int requireIblockSectionId()
	 * @method \Bitrix\Iblock\ORM\EO_ElementV2 resetIblockSectionId()
	 * @method \Bitrix\Iblock\ORM\EO_ElementV2 unsetIblockSectionId()
	 * @method \int fillIblockSectionId()
	 * @method \boolean getActive()
	 * @method \Bitrix\Iblock\ORM\EO_ElementV2 setActive(\boolean|\Bitrix\Main\DB\SqlExpression $active)
	 * @method bool hasActive()
	 * @method bool isActiveFilled()
	 * @method bool isActiveChanged()
	 * @method \boolean remindActualActive()
	 * @method \boolean requireActive()
	 * @method \Bitrix\Iblock\ORM\EO_ElementV2 resetActive()
	 * @method \Bitrix\Iblock\ORM\EO_ElementV2 unsetActive()
	 * @method \boolean fillActive()
	 * @method \Bitrix\Main\Type\DateTime getActiveFrom()
	 * @method \Bitrix\Iblock\ORM\EO_ElementV2 setActiveFrom(\Bitrix\Main\Type\DateTime|\Bitrix\Main\DB\SqlExpression $activeFrom)
	 * @method bool hasActiveFrom()
	 * @method bool isActiveFromFilled()
	 * @method bool isActiveFromChanged()
	 * @method \Bitrix\Main\Type\DateTime remindActualActiveFrom()
	 * @method \Bitrix\Main\Type\DateTime requireActiveFrom()
	 * @method \Bitrix\Iblock\ORM\EO_ElementV2 resetActiveFrom()
	 * @method \Bitrix\Iblock\ORM\EO_ElementV2 unsetActiveFrom()
	 * @method \Bitrix\Main\Type\DateTime fillActiveFrom()
	 * @method \Bitrix\Main\Type\DateTime getActiveTo()
	 * @method \Bitrix\Iblock\ORM\EO_ElementV2 setActiveTo(\Bitrix\Main\Type\DateTime|\Bitrix\Main\DB\SqlExpression $activeTo)
	 * @method bool hasActiveTo()
	 * @method bool isActiveToFilled()
	 * @method bool isActiveToChanged()
	 * @method \Bitrix\Main\Type\DateTime remindActualActiveTo()
	 * @method \Bitrix\Main\Type\DateTime requireActiveTo()
	 * @method \Bitrix\Iblock\ORM\EO_ElementV2 resetActiveTo()
	 * @method \Bitrix\Iblock\ORM\EO_ElementV2 unsetActiveTo()
	 * @method \Bitrix\Main\Type\DateTime fillActiveTo()
	 * @method \int getSort()
	 * @method \Bitrix\Iblock\ORM\EO_ElementV2 setSort(\int|\Bitrix\Main\DB\SqlExpression $sort)
	 * @method bool hasSort()
	 * @method bool isSortFilled()
	 * @method bool isSortChanged()
	 * @method \int remindActualSort()
	 * @method \int requireSort()
	 * @method \Bitrix\Iblock\ORM\EO_ElementV2 resetSort()
	 * @method \Bitrix\Iblock\ORM\EO_ElementV2 unsetSort()
	 * @method \int fillSort()
	 * @method \string getName()
	 * @method \Bitrix\Iblock\ORM\EO_ElementV2 setName(\string|\Bitrix\Main\DB\SqlExpression $name)
	 * @method bool hasName()
	 * @method bool isNameFilled()
	 * @method bool isNameChanged()
	 * @method \string remindActualName()
	 * @method \string requireName()
	 * @method \Bitrix\Iblock\ORM\EO_ElementV2 resetName()
	 * @method \Bitrix\Iblock\ORM\EO_ElementV2 unsetName()
	 * @method \string fillName()
	 * @method \int getPreviewPicture()
	 * @method \Bitrix\Iblock\ORM\EO_ElementV2 setPreviewPicture(\int|\Bitrix\Main\DB\SqlExpression $previewPicture)
	 * @method bool hasPreviewPicture()
	 * @method bool isPreviewPictureFilled()
	 * @method bool isPreviewPictureChanged()
	 * @method \int remindActualPreviewPicture()
	 * @method \int requirePreviewPicture()
	 * @method \Bitrix\Iblock\ORM\EO_ElementV2 resetPreviewPicture()
	 * @method \Bitrix\Iblock\ORM\EO_ElementV2 unsetPreviewPicture()
	 * @method \int fillPreviewPicture()
	 * @method \string getPreviewText()
	 * @method \Bitrix\Iblock\ORM\EO_ElementV2 setPreviewText(\string|\Bitrix\Main\DB\SqlExpression $previewText)
	 * @method bool hasPreviewText()
	 * @method bool isPreviewTextFilled()
	 * @method bool isPreviewTextChanged()
	 * @method \string remindActualPreviewText()
	 * @method \string requirePreviewText()
	 * @method \Bitrix\Iblock\ORM\EO_ElementV2 resetPreviewText()
	 * @method \Bitrix\Iblock\ORM\EO_ElementV2 unsetPreviewText()
	 * @method \string fillPreviewText()
	 * @method \string getPreviewTextType()
	 * @method \Bitrix\Iblock\ORM\EO_ElementV2 setPreviewTextType(\string|\Bitrix\Main\DB\SqlExpression $previewTextType)
	 * @method bool hasPreviewTextType()
	 * @method bool isPreviewTextTypeFilled()
	 * @method bool isPreviewTextTypeChanged()
	 * @method \string remindActualPreviewTextType()
	 * @method \string requirePreviewTextType()
	 * @method \Bitrix\Iblock\ORM\EO_ElementV2 resetPreviewTextType()
	 * @method \Bitrix\Iblock\ORM\EO_ElementV2 unsetPreviewTextType()
	 * @method \string fillPreviewTextType()
	 * @method \int getDetailPicture()
	 * @method \Bitrix\Iblock\ORM\EO_ElementV2 setDetailPicture(\int|\Bitrix\Main\DB\SqlExpression $detailPicture)
	 * @method bool hasDetailPicture()
	 * @method bool isDetailPictureFilled()
	 * @method bool isDetailPictureChanged()
	 * @method \int remindActualDetailPicture()
	 * @method \int requireDetailPicture()
	 * @method \Bitrix\Iblock\ORM\EO_ElementV2 resetDetailPicture()
	 * @method \Bitrix\Iblock\ORM\EO_ElementV2 unsetDetailPicture()
	 * @method \int fillDetailPicture()
	 * @method \string getDetailText()
	 * @method \Bitrix\Iblock\ORM\EO_ElementV2 setDetailText(\string|\Bitrix\Main\DB\SqlExpression $detailText)
	 * @method bool hasDetailText()
	 * @method bool isDetailTextFilled()
	 * @method bool isDetailTextChanged()
	 * @method \string remindActualDetailText()
	 * @method \string requireDetailText()
	 * @method \Bitrix\Iblock\ORM\EO_ElementV2 resetDetailText()
	 * @method \Bitrix\Iblock\ORM\EO_ElementV2 unsetDetailText()
	 * @method \string fillDetailText()
	 * @method \string getDetailTextType()
	 * @method \Bitrix\Iblock\ORM\EO_ElementV2 setDetailTextType(\string|\Bitrix\Main\DB\SqlExpression $detailTextType)
	 * @method bool hasDetailTextType()
	 * @method bool isDetailTextTypeFilled()
	 * @method bool isDetailTextTypeChanged()
	 * @method \string remindActualDetailTextType()
	 * @method \string requireDetailTextType()
	 * @method \Bitrix\Iblock\ORM\EO_ElementV2 resetDetailTextType()
	 * @method \Bitrix\Iblock\ORM\EO_ElementV2 unsetDetailTextType()
	 * @method \string fillDetailTextType()
	 * @method \string getSearchableContent()
	 * @method \Bitrix\Iblock\ORM\EO_ElementV2 setSearchableContent(\string|\Bitrix\Main\DB\SqlExpression $searchableContent)
	 * @method bool hasSearchableContent()
	 * @method bool isSearchableContentFilled()
	 * @method bool isSearchableContentChanged()
	 * @method \string remindActualSearchableContent()
	 * @method \string requireSearchableContent()
	 * @method \Bitrix\Iblock\ORM\EO_ElementV2 resetSearchableContent()
	 * @method \Bitrix\Iblock\ORM\EO_ElementV2 unsetSearchableContent()
	 * @method \string fillSearchableContent()
	 * @method \int getWfStatusId()
	 * @method \Bitrix\Iblock\ORM\EO_ElementV2 setWfStatusId(\int|\Bitrix\Main\DB\SqlExpression $wfStatusId)
	 * @method bool hasWfStatusId()
	 * @method bool isWfStatusIdFilled()
	 * @method bool isWfStatusIdChanged()
	 * @method \int remindActualWfStatusId()
	 * @method \int requireWfStatusId()
	 * @method \Bitrix\Iblock\ORM\EO_ElementV2 resetWfStatusId()
	 * @method \Bitrix\Iblock\ORM\EO_ElementV2 unsetWfStatusId()
	 * @method \int fillWfStatusId()
	 * @method \int getWfParentElementId()
	 * @method \Bitrix\Iblock\ORM\EO_ElementV2 setWfParentElementId(\int|\Bitrix\Main\DB\SqlExpression $wfParentElementId)
	 * @method bool hasWfParentElementId()
	 * @method bool isWfParentElementIdFilled()
	 * @method bool isWfParentElementIdChanged()
	 * @method \int remindActualWfParentElementId()
	 * @method \int requireWfParentElementId()
	 * @method \Bitrix\Iblock\ORM\EO_ElementV2 resetWfParentElementId()
	 * @method \Bitrix\Iblock\ORM\EO_ElementV2 unsetWfParentElementId()
	 * @method \int fillWfParentElementId()
	 * @method \string getWfNew()
	 * @method \Bitrix\Iblock\ORM\EO_ElementV2 setWfNew(\string|\Bitrix\Main\DB\SqlExpression $wfNew)
	 * @method bool hasWfNew()
	 * @method bool isWfNewFilled()
	 * @method bool isWfNewChanged()
	 * @method \string remindActualWfNew()
	 * @method \string requireWfNew()
	 * @method \Bitrix\Iblock\ORM\EO_ElementV2 resetWfNew()
	 * @method \Bitrix\Iblock\ORM\EO_ElementV2 unsetWfNew()
	 * @method \string fillWfNew()
	 * @method \int getWfLockedBy()
	 * @method \Bitrix\Iblock\ORM\EO_ElementV2 setWfLockedBy(\int|\Bitrix\Main\DB\SqlExpression $wfLockedBy)
	 * @method bool hasWfLockedBy()
	 * @method bool isWfLockedByFilled()
	 * @method bool isWfLockedByChanged()
	 * @method \int remindActualWfLockedBy()
	 * @method \int requireWfLockedBy()
	 * @method \Bitrix\Iblock\ORM\EO_ElementV2 resetWfLockedBy()
	 * @method \Bitrix\Iblock\ORM\EO_ElementV2 unsetWfLockedBy()
	 * @method \int fillWfLockedBy()
	 * @method \Bitrix\Main\Type\DateTime getWfDateLock()
	 * @method \Bitrix\Iblock\ORM\EO_ElementV2 setWfDateLock(\Bitrix\Main\Type\DateTime|\Bitrix\Main\DB\SqlExpression $wfDateLock)
	 * @method bool hasWfDateLock()
	 * @method bool isWfDateLockFilled()
	 * @method bool isWfDateLockChanged()
	 * @method \Bitrix\Main\Type\DateTime remindActualWfDateLock()
	 * @method \Bitrix\Main\Type\DateTime requireWfDateLock()
	 * @method \Bitrix\Iblock\ORM\EO_ElementV2 resetWfDateLock()
	 * @method \Bitrix\Iblock\ORM\EO_ElementV2 unsetWfDateLock()
	 * @method \Bitrix\Main\Type\DateTime fillWfDateLock()
	 * @method \string getWfComments()
	 * @method \Bitrix\Iblock\ORM\EO_ElementV2 setWfComments(\string|\Bitrix\Main\DB\SqlExpression $wfComments)
	 * @method bool hasWfComments()
	 * @method bool isWfCommentsFilled()
	 * @method bool isWfCommentsChanged()
	 * @method \string remindActualWfComments()
	 * @method \string requireWfComments()
	 * @method \Bitrix\Iblock\ORM\EO_ElementV2 resetWfComments()
	 * @method \Bitrix\Iblock\ORM\EO_ElementV2 unsetWfComments()
	 * @method \string fillWfComments()
	 * @method \boolean getInSections()
	 * @method \Bitrix\Iblock\ORM\EO_ElementV2 setInSections(\boolean|\Bitrix\Main\DB\SqlExpression $inSections)
	 * @method bool hasInSections()
	 * @method bool isInSectionsFilled()
	 * @method bool isInSectionsChanged()
	 * @method \boolean remindActualInSections()
	 * @method \boolean requireInSections()
	 * @method \Bitrix\Iblock\ORM\EO_ElementV2 resetInSections()
	 * @method \Bitrix\Iblock\ORM\EO_ElementV2 unsetInSections()
	 * @method \boolean fillInSections()
	 * @method \string getXmlId()
	 * @method \Bitrix\Iblock\ORM\EO_ElementV2 setXmlId(\string|\Bitrix\Main\DB\SqlExpression $xmlId)
	 * @method bool hasXmlId()
	 * @method bool isXmlIdFilled()
	 * @method bool isXmlIdChanged()
	 * @method \string remindActualXmlId()
	 * @method \string requireXmlId()
	 * @method \Bitrix\Iblock\ORM\EO_ElementV2 resetXmlId()
	 * @method \Bitrix\Iblock\ORM\EO_ElementV2 unsetXmlId()
	 * @method \string fillXmlId()
	 * @method \string getCode()
	 * @method \Bitrix\Iblock\ORM\EO_ElementV2 setCode(\string|\Bitrix\Main\DB\SqlExpression $code)
	 * @method bool hasCode()
	 * @method bool isCodeFilled()
	 * @method bool isCodeChanged()
	 * @method \string remindActualCode()
	 * @method \string requireCode()
	 * @method \Bitrix\Iblock\ORM\EO_ElementV2 resetCode()
	 * @method \Bitrix\Iblock\ORM\EO_ElementV2 unsetCode()
	 * @method \string fillCode()
	 * @method \string getTags()
	 * @method \Bitrix\Iblock\ORM\EO_ElementV2 setTags(\string|\Bitrix\Main\DB\SqlExpression $tags)
	 * @method bool hasTags()
	 * @method bool isTagsFilled()
	 * @method bool isTagsChanged()
	 * @method \string remindActualTags()
	 * @method \string requireTags()
	 * @method \Bitrix\Iblock\ORM\EO_ElementV2 resetTags()
	 * @method \Bitrix\Iblock\ORM\EO_ElementV2 unsetTags()
	 * @method \string fillTags()
	 * @method \string getTmpId()
	 * @method \Bitrix\Iblock\ORM\EO_ElementV2 setTmpId(\string|\Bitrix\Main\DB\SqlExpression $tmpId)
	 * @method bool hasTmpId()
	 * @method bool isTmpIdFilled()
	 * @method bool isTmpIdChanged()
	 * @method \string remindActualTmpId()
	 * @method \string requireTmpId()
	 * @method \Bitrix\Iblock\ORM\EO_ElementV2 resetTmpId()
	 * @method \Bitrix\Iblock\ORM\EO_ElementV2 unsetTmpId()
	 * @method \string fillTmpId()
	 * @method \int getShowCounter()
	 * @method \Bitrix\Iblock\ORM\EO_ElementV2 setShowCounter(\int|\Bitrix\Main\DB\SqlExpression $showCounter)
	 * @method bool hasShowCounter()
	 * @method bool isShowCounterFilled()
	 * @method bool isShowCounterChanged()
	 * @method \int remindActualShowCounter()
	 * @method \int requireShowCounter()
	 * @method \Bitrix\Iblock\ORM\EO_ElementV2 resetShowCounter()
	 * @method \Bitrix\Iblock\ORM\EO_ElementV2 unsetShowCounter()
	 * @method \int fillShowCounter()
	 * @method \Bitrix\Main\Type\DateTime getShowCounterStart()
	 * @method \Bitrix\Iblock\ORM\EO_ElementV2 setShowCounterStart(\Bitrix\Main\Type\DateTime|\Bitrix\Main\DB\SqlExpression $showCounterStart)
	 * @method bool hasShowCounterStart()
	 * @method bool isShowCounterStartFilled()
	 * @method bool isShowCounterStartChanged()
	 * @method \Bitrix\Main\Type\DateTime remindActualShowCounterStart()
	 * @method \Bitrix\Main\Type\DateTime requireShowCounterStart()
	 * @method \Bitrix\Iblock\ORM\EO_ElementV2 resetShowCounterStart()
	 * @method \Bitrix\Iblock\ORM\EO_ElementV2 unsetShowCounterStart()
	 * @method \Bitrix\Main\Type\DateTime fillShowCounterStart()
	 * @method \Bitrix\Iblock\Iblock getIblock()
	 * @method \Bitrix\Iblock\Iblock remindActualIblock()
	 * @method \Bitrix\Iblock\Iblock requireIblock()
	 * @method \Bitrix\Iblock\ORM\EO_ElementV2 setIblock(\Bitrix\Iblock\Iblock $object)
	 * @method \Bitrix\Iblock\ORM\EO_ElementV2 resetIblock()
	 * @method \Bitrix\Iblock\ORM\EO_ElementV2 unsetIblock()
	 * @method bool hasIblock()
	 * @method bool isIblockFilled()
	 * @method bool isIblockChanged()
	 * @method \Bitrix\Iblock\Iblock fillIblock()
	 * @method \Bitrix\Iblock\EO_Element getWfParentElement()
	 * @method \Bitrix\Iblock\EO_Element remindActualWfParentElement()
	 * @method \Bitrix\Iblock\EO_Element requireWfParentElement()
	 * @method \Bitrix\Iblock\ORM\EO_ElementV2 setWfParentElement(\Bitrix\Iblock\EO_Element $object)
	 * @method \Bitrix\Iblock\ORM\EO_ElementV2 resetWfParentElement()
	 * @method \Bitrix\Iblock\ORM\EO_ElementV2 unsetWfParentElement()
	 * @method bool hasWfParentElement()
	 * @method bool isWfParentElementFilled()
	 * @method bool isWfParentElementChanged()
	 * @method \Bitrix\Iblock\EO_Element fillWfParentElement()
	 * @method \Bitrix\Iblock\EO_Section getIblockSection()
	 * @method \Bitrix\Iblock\EO_Section remindActualIblockSection()
	 * @method \Bitrix\Iblock\EO_Section requireIblockSection()
	 * @method \Bitrix\Iblock\ORM\EO_ElementV2 setIblockSection(\Bitrix\Iblock\EO_Section $object)
	 * @method \Bitrix\Iblock\ORM\EO_ElementV2 resetIblockSection()
	 * @method \Bitrix\Iblock\ORM\EO_ElementV2 unsetIblockSection()
	 * @method bool hasIblockSection()
	 * @method bool isIblockSectionFilled()
	 * @method bool isIblockSectionChanged()
	 * @method \Bitrix\Iblock\EO_Section fillIblockSection()
	 * @method \Bitrix\Main\EO_User getModifiedByUser()
	 * @method \Bitrix\Main\EO_User remindActualModifiedByUser()
	 * @method \Bitrix\Main\EO_User requireModifiedByUser()
	 * @method \Bitrix\Iblock\ORM\EO_ElementV2 setModifiedByUser(\Bitrix\Main\EO_User $object)
	 * @method \Bitrix\Iblock\ORM\EO_ElementV2 resetModifiedByUser()
	 * @method \Bitrix\Iblock\ORM\EO_ElementV2 unsetModifiedByUser()
	 * @method bool hasModifiedByUser()
	 * @method bool isModifiedByUserFilled()
	 * @method bool isModifiedByUserChanged()
	 * @method \Bitrix\Main\EO_User fillModifiedByUser()
	 * @method \Bitrix\Main\EO_User getCreatedByUser()
	 * @method \Bitrix\Main\EO_User remindActualCreatedByUser()
	 * @method \Bitrix\Main\EO_User requireCreatedByUser()
	 * @method \Bitrix\Iblock\ORM\EO_ElementV2 setCreatedByUser(\Bitrix\Main\EO_User $object)
	 * @method \Bitrix\Iblock\ORM\EO_ElementV2 resetCreatedByUser()
	 * @method \Bitrix\Iblock\ORM\EO_ElementV2 unsetCreatedByUser()
	 * @method bool hasCreatedByUser()
	 * @method bool isCreatedByUserFilled()
	 * @method bool isCreatedByUserChanged()
	 * @method \Bitrix\Main\EO_User fillCreatedByUser()
	 * @method \Bitrix\Main\EO_User getWfLockedByUser()
	 * @method \Bitrix\Main\EO_User remindActualWfLockedByUser()
	 * @method \Bitrix\Main\EO_User requireWfLockedByUser()
	 * @method \Bitrix\Iblock\ORM\EO_ElementV2 setWfLockedByUser(\Bitrix\Main\EO_User $object)
	 * @method \Bitrix\Iblock\ORM\EO_ElementV2 resetWfLockedByUser()
	 * @method \Bitrix\Iblock\ORM\EO_ElementV2 unsetWfLockedByUser()
	 * @method bool hasWfLockedByUser()
	 * @method bool isWfLockedByUserFilled()
	 * @method bool isWfLockedByUserChanged()
	 * @method \Bitrix\Main\EO_User fillWfLockedByUser()
	 *
	 * Common methods:
	 * ---------------
	 *
	 * @property-read \Bitrix\Main\ORM\Entity $entity
	 * @property-read array $primary
	 * @property-read int $state @see \Bitrix\Main\ORM\Objectify\State
	 * @property-read \Bitrix\Main\Type\Dictionary $customData
	 * @property \Bitrix\Main\Authentication\Context $authContext
	 * @method mixed get($fieldName)
	 * @method mixed remindActual($fieldName)
	 * @method mixed require($fieldName)
	 * @method bool has($fieldName)
	 * @method bool isFilled($fieldName)
	 * @method bool isChanged($fieldName)
	 * @method \Bitrix\Iblock\ORM\EO_ElementV2 set($fieldName, $value)
	 * @method \Bitrix\Iblock\ORM\EO_ElementV2 reset($fieldName)
	 * @method \Bitrix\Iblock\ORM\EO_ElementV2 unset($fieldName)
	 * @method void addTo($fieldName, $value)
	 * @method void removeFrom($fieldName, $value)
	 * @method void removeAll($fieldName)
	 * @method \Bitrix\Main\ORM\Data\Result delete()
	 * @method mixed fill($fields = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL) flag or array of field names
	 * @method mixed[] collectValues($valuesType = \Bitrix\Main\ORM\Objectify\Values::ALL, $fieldsMask = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL)
	 * @method \Bitrix\Main\ORM\Data\AddResult|\Bitrix\Main\ORM\Data\UpdateResult|\Bitrix\Main\ORM\Data\Result save()
	 * @method static \Bitrix\Iblock\ORM\EO_ElementV2 wakeUp($data)
	 */
	class EO_ElementV2 {
		/* @var \Bitrix\Iblock\ORM\ElementV2Table */
		static public $dataClass = '\Bitrix\Iblock\ORM\ElementV2Table';
		/**
		 * @param bool|array $setDefaultValues
		 */
		public function __construct($setDefaultValues = true) {}
	}
}
namespace Bitrix\Iblock\ORM {
	/**
	 * EO_ElementV2_Collection
	 *
	 * Custom methods:
	 * ---------------
	 *
	 * @method \int[] getIdList()
	 * @method \Bitrix\Main\Type\DateTime[] getTimestampXList()
	 * @method \Bitrix\Main\Type\DateTime[] fillTimestampX()
	 * @method \int[] getModifiedByList()
	 * @method \int[] fillModifiedBy()
	 * @method \Bitrix\Main\Type\DateTime[] getDateCreateList()
	 * @method \Bitrix\Main\Type\DateTime[] fillDateCreate()
	 * @method \int[] getCreatedByList()
	 * @method \int[] fillCreatedBy()
	 * @method \int[] getIblockIdList()
	 * @method \int[] fillIblockId()
	 * @method \int[] getIblockSectionIdList()
	 * @method \int[] fillIblockSectionId()
	 * @method \boolean[] getActiveList()
	 * @method \boolean[] fillActive()
	 * @method \Bitrix\Main\Type\DateTime[] getActiveFromList()
	 * @method \Bitrix\Main\Type\DateTime[] fillActiveFrom()
	 * @method \Bitrix\Main\Type\DateTime[] getActiveToList()
	 * @method \Bitrix\Main\Type\DateTime[] fillActiveTo()
	 * @method \int[] getSortList()
	 * @method \int[] fillSort()
	 * @method \string[] getNameList()
	 * @method \string[] fillName()
	 * @method \int[] getPreviewPictureList()
	 * @method \int[] fillPreviewPicture()
	 * @method \string[] getPreviewTextList()
	 * @method \string[] fillPreviewText()
	 * @method \string[] getPreviewTextTypeList()
	 * @method \string[] fillPreviewTextType()
	 * @method \int[] getDetailPictureList()
	 * @method \int[] fillDetailPicture()
	 * @method \string[] getDetailTextList()
	 * @method \string[] fillDetailText()
	 * @method \string[] getDetailTextTypeList()
	 * @method \string[] fillDetailTextType()
	 * @method \string[] getSearchableContentList()
	 * @method \string[] fillSearchableContent()
	 * @method \int[] getWfStatusIdList()
	 * @method \int[] fillWfStatusId()
	 * @method \int[] getWfParentElementIdList()
	 * @method \int[] fillWfParentElementId()
	 * @method \string[] getWfNewList()
	 * @method \string[] fillWfNew()
	 * @method \int[] getWfLockedByList()
	 * @method \int[] fillWfLockedBy()
	 * @method \Bitrix\Main\Type\DateTime[] getWfDateLockList()
	 * @method \Bitrix\Main\Type\DateTime[] fillWfDateLock()
	 * @method \string[] getWfCommentsList()
	 * @method \string[] fillWfComments()
	 * @method \boolean[] getInSectionsList()
	 * @method \boolean[] fillInSections()
	 * @method \string[] getXmlIdList()
	 * @method \string[] fillXmlId()
	 * @method \string[] getCodeList()
	 * @method \string[] fillCode()
	 * @method \string[] getTagsList()
	 * @method \string[] fillTags()
	 * @method \string[] getTmpIdList()
	 * @method \string[] fillTmpId()
	 * @method \int[] getShowCounterList()
	 * @method \int[] fillShowCounter()
	 * @method \Bitrix\Main\Type\DateTime[] getShowCounterStartList()
	 * @method \Bitrix\Main\Type\DateTime[] fillShowCounterStart()
	 * @method \Bitrix\Iblock\Iblock[] getIblockList()
	 * @method \Bitrix\Iblock\ORM\EO_ElementV2_Collection getIblockCollection()
	 * @method \Bitrix\Iblock\EO_Iblock_Collection fillIblock()
	 * @method \Bitrix\Iblock\EO_Element[] getWfParentElementList()
	 * @method \Bitrix\Iblock\ORM\EO_ElementV2_Collection getWfParentElementCollection()
	 * @method \Bitrix\Iblock\EO_Element_Collection fillWfParentElement()
	 * @method \Bitrix\Iblock\EO_Section[] getIblockSectionList()
	 * @method \Bitrix\Iblock\ORM\EO_ElementV2_Collection getIblockSectionCollection()
	 * @method \Bitrix\Iblock\EO_Section_Collection fillIblockSection()
	 * @method \Bitrix\Main\EO_User[] getModifiedByUserList()
	 * @method \Bitrix\Iblock\ORM\EO_ElementV2_Collection getModifiedByUserCollection()
	 * @method \Bitrix\Main\EO_User_Collection fillModifiedByUser()
	 * @method \Bitrix\Main\EO_User[] getCreatedByUserList()
	 * @method \Bitrix\Iblock\ORM\EO_ElementV2_Collection getCreatedByUserCollection()
	 * @method \Bitrix\Main\EO_User_Collection fillCreatedByUser()
	 * @method \Bitrix\Main\EO_User[] getWfLockedByUserList()
	 * @method \Bitrix\Iblock\ORM\EO_ElementV2_Collection getWfLockedByUserCollection()
	 * @method \Bitrix\Main\EO_User_Collection fillWfLockedByUser()
	 *
	 * Common methods:
	 * ---------------
	 *
	 * @property-read \Bitrix\Main\ORM\Entity $entity
	 * @method void add(\Bitrix\Iblock\ORM\EO_ElementV2 $object)
	 * @method bool has(\Bitrix\Iblock\ORM\EO_ElementV2 $object)
	 * @method bool hasByPrimary($primary)
	 * @method \Bitrix\Iblock\ORM\EO_ElementV2 getByPrimary($primary)
	 * @method \Bitrix\Iblock\ORM\EO_ElementV2[] getAll()
	 * @method bool remove(\Bitrix\Iblock\ORM\EO_ElementV2 $object)
	 * @method void removeByPrimary($primary)
	 * @method array|\Bitrix\Main\ORM\Objectify\Collection|null fill($fields = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL) flag or array of field names
	 * @method static \Bitrix\Iblock\ORM\EO_ElementV2_Collection wakeUp($data)
	 * @method \Bitrix\Main\ORM\Data\Result save($ignoreEvents = false)
	 * @method void offsetSet() ArrayAccess
	 * @method void offsetExists() ArrayAccess
	 * @method void offsetUnset() ArrayAccess
	 * @method void offsetGet() ArrayAccess
	 * @method void rewind() Iterator
	 * @method \Bitrix\Iblock\ORM\EO_ElementV2 current() Iterator
	 * @method mixed key() Iterator
	 * @method void next() Iterator
	 * @method bool valid() Iterator
	 * @method int count() Countable
	 * @method \Bitrix\Iblock\ORM\EO_ElementV2_Collection merge(?\Bitrix\Iblock\ORM\EO_ElementV2_Collection $collection)
	 * @method bool isEmpty()
	 * @method array collectValues(int $valuesType = \Bitrix\Main\ORM\Objectify\Values::ALL, int $fieldsMask = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL, bool $recursive = false)
	 */
	class EO_ElementV2_Collection implements \ArrayAccess, \Iterator, \Countable {
		/* @var \Bitrix\Iblock\ORM\ElementV2Table */
		static public $dataClass = '\Bitrix\Iblock\ORM\ElementV2Table';
	}
}
namespace Bitrix\Iblock\ORM {
	/**
	 * @method static Query query()
	 * @method static EO_ElementV2_Result getByPrimary($primary, array $parameters = [])
	 * @method static EO_ElementV2_Result getById($id)
	 * @method static EO_ElementV2_Result getList(array $parameters = [])
	 * @method static EO_ElementV2_Entity getEntity()
	 * @method static \Bitrix\Iblock\ORM\EO_ElementV2 createObject($setDefaultValues = true)
	 * @method static \Bitrix\Iblock\ORM\EO_ElementV2_Collection createCollection()
	 * @method static \Bitrix\Iblock\ORM\EO_ElementV2 wakeUpObject($row)
	 * @method static \Bitrix\Iblock\ORM\EO_ElementV2_Collection wakeUpCollection($rows)
	 */
	class ElementV2Table extends \Bitrix\Main\ORM\Data\DataManager {}
	/**
	 * Common methods:
	 * ---------------
	 *
	 * @method EO_ElementV2_Result exec()
	 * @method \Bitrix\Iblock\ORM\EO_ElementV2 fetchObject()
	 * @method \Bitrix\Iblock\ORM\EO_ElementV2_Collection fetchCollection()
	 */
	class EO_ElementV2_Query extends \Bitrix\Main\ORM\Query\Query {}
	/**
	 * @method \Bitrix\Iblock\ORM\EO_ElementV2 fetchObject()
	 * @method \Bitrix\Iblock\ORM\EO_ElementV2_Collection fetchCollection()
	 */
	class EO_ElementV2_Result extends \Bitrix\Main\ORM\Query\Result {}
	/**
	 * @method \Bitrix\Iblock\ORM\EO_ElementV2 createObject($setDefaultValues = true)
	 * @method \Bitrix\Iblock\ORM\EO_ElementV2_Collection createCollection()
	 * @method \Bitrix\Iblock\ORM\EO_ElementV2 wakeUpObject($row)
	 * @method \Bitrix\Iblock\ORM\EO_ElementV2_Collection wakeUpCollection($rows)
	 */
	class EO_ElementV2_Entity extends \Bitrix\Main\ORM\Entity {}
}
/* ORMENTITYANNOTATION:Bitrix\Iblock\ElementTable */
namespace Bitrix\Iblock {
	/**
	 * EO_Element
	 * @see \Bitrix\Iblock\ElementTable
	 *
	 * Custom methods:
	 * ---------------
	 *
	 * @method \int getId()
	 * @method \Bitrix\Iblock\EO_Element setId(\int|\Bitrix\Main\DB\SqlExpression $id)
	 * @method bool hasId()
	 * @method bool isIdFilled()
	 * @method bool isIdChanged()
	 * @method \Bitrix\Main\Type\DateTime getTimestampX()
	 * @method \Bitrix\Iblock\EO_Element setTimestampX(\Bitrix\Main\Type\DateTime|\Bitrix\Main\DB\SqlExpression $timestampX)
	 * @method bool hasTimestampX()
	 * @method bool isTimestampXFilled()
	 * @method bool isTimestampXChanged()
	 * @method \Bitrix\Main\Type\DateTime remindActualTimestampX()
	 * @method \Bitrix\Main\Type\DateTime requireTimestampX()
	 * @method \Bitrix\Iblock\EO_Element resetTimestampX()
	 * @method \Bitrix\Iblock\EO_Element unsetTimestampX()
	 * @method \Bitrix\Main\Type\DateTime fillTimestampX()
	 * @method \int getModifiedBy()
	 * @method \Bitrix\Iblock\EO_Element setModifiedBy(\int|\Bitrix\Main\DB\SqlExpression $modifiedBy)
	 * @method bool hasModifiedBy()
	 * @method bool isModifiedByFilled()
	 * @method bool isModifiedByChanged()
	 * @method \int remindActualModifiedBy()
	 * @method \int requireModifiedBy()
	 * @method \Bitrix\Iblock\EO_Element resetModifiedBy()
	 * @method \Bitrix\Iblock\EO_Element unsetModifiedBy()
	 * @method \int fillModifiedBy()
	 * @method \Bitrix\Main\Type\DateTime getDateCreate()
	 * @method \Bitrix\Iblock\EO_Element setDateCreate(\Bitrix\Main\Type\DateTime|\Bitrix\Main\DB\SqlExpression $dateCreate)
	 * @method bool hasDateCreate()
	 * @method bool isDateCreateFilled()
	 * @method bool isDateCreateChanged()
	 * @method \Bitrix\Main\Type\DateTime remindActualDateCreate()
	 * @method \Bitrix\Main\Type\DateTime requireDateCreate()
	 * @method \Bitrix\Iblock\EO_Element resetDateCreate()
	 * @method \Bitrix\Iblock\EO_Element unsetDateCreate()
	 * @method \Bitrix\Main\Type\DateTime fillDateCreate()
	 * @method \int getCreatedBy()
	 * @method \Bitrix\Iblock\EO_Element setCreatedBy(\int|\Bitrix\Main\DB\SqlExpression $createdBy)
	 * @method bool hasCreatedBy()
	 * @method bool isCreatedByFilled()
	 * @method bool isCreatedByChanged()
	 * @method \int remindActualCreatedBy()
	 * @method \int requireCreatedBy()
	 * @method \Bitrix\Iblock\EO_Element resetCreatedBy()
	 * @method \Bitrix\Iblock\EO_Element unsetCreatedBy()
	 * @method \int fillCreatedBy()
	 * @method \int getIblockId()
	 * @method \Bitrix\Iblock\EO_Element setIblockId(\int|\Bitrix\Main\DB\SqlExpression $iblockId)
	 * @method bool hasIblockId()
	 * @method bool isIblockIdFilled()
	 * @method bool isIblockIdChanged()
	 * @method \int remindActualIblockId()
	 * @method \int requireIblockId()
	 * @method \Bitrix\Iblock\EO_Element resetIblockId()
	 * @method \Bitrix\Iblock\EO_Element unsetIblockId()
	 * @method \int fillIblockId()
	 * @method \int getIblockSectionId()
	 * @method \Bitrix\Iblock\EO_Element setIblockSectionId(\int|\Bitrix\Main\DB\SqlExpression $iblockSectionId)
	 * @method bool hasIblockSectionId()
	 * @method bool isIblockSectionIdFilled()
	 * @method bool isIblockSectionIdChanged()
	 * @method \int remindActualIblockSectionId()
	 * @method \int requireIblockSectionId()
	 * @method \Bitrix\Iblock\EO_Element resetIblockSectionId()
	 * @method \Bitrix\Iblock\EO_Element unsetIblockSectionId()
	 * @method \int fillIblockSectionId()
	 * @method \boolean getActive()
	 * @method \Bitrix\Iblock\EO_Element setActive(\boolean|\Bitrix\Main\DB\SqlExpression $active)
	 * @method bool hasActive()
	 * @method bool isActiveFilled()
	 * @method bool isActiveChanged()
	 * @method \boolean remindActualActive()
	 * @method \boolean requireActive()
	 * @method \Bitrix\Iblock\EO_Element resetActive()
	 * @method \Bitrix\Iblock\EO_Element unsetActive()
	 * @method \boolean fillActive()
	 * @method \Bitrix\Main\Type\DateTime getActiveFrom()
	 * @method \Bitrix\Iblock\EO_Element setActiveFrom(\Bitrix\Main\Type\DateTime|\Bitrix\Main\DB\SqlExpression $activeFrom)
	 * @method bool hasActiveFrom()
	 * @method bool isActiveFromFilled()
	 * @method bool isActiveFromChanged()
	 * @method \Bitrix\Main\Type\DateTime remindActualActiveFrom()
	 * @method \Bitrix\Main\Type\DateTime requireActiveFrom()
	 * @method \Bitrix\Iblock\EO_Element resetActiveFrom()
	 * @method \Bitrix\Iblock\EO_Element unsetActiveFrom()
	 * @method \Bitrix\Main\Type\DateTime fillActiveFrom()
	 * @method \Bitrix\Main\Type\DateTime getActiveTo()
	 * @method \Bitrix\Iblock\EO_Element setActiveTo(\Bitrix\Main\Type\DateTime|\Bitrix\Main\DB\SqlExpression $activeTo)
	 * @method bool hasActiveTo()
	 * @method bool isActiveToFilled()
	 * @method bool isActiveToChanged()
	 * @method \Bitrix\Main\Type\DateTime remindActualActiveTo()
	 * @method \Bitrix\Main\Type\DateTime requireActiveTo()
	 * @method \Bitrix\Iblock\EO_Element resetActiveTo()
	 * @method \Bitrix\Iblock\EO_Element unsetActiveTo()
	 * @method \Bitrix\Main\Type\DateTime fillActiveTo()
	 * @method \int getSort()
	 * @method \Bitrix\Iblock\EO_Element setSort(\int|\Bitrix\Main\DB\SqlExpression $sort)
	 * @method bool hasSort()
	 * @method bool isSortFilled()
	 * @method bool isSortChanged()
	 * @method \int remindActualSort()
	 * @method \int requireSort()
	 * @method \Bitrix\Iblock\EO_Element resetSort()
	 * @method \Bitrix\Iblock\EO_Element unsetSort()
	 * @method \int fillSort()
	 * @method \string getName()
	 * @method \Bitrix\Iblock\EO_Element setName(\string|\Bitrix\Main\DB\SqlExpression $name)
	 * @method bool hasName()
	 * @method bool isNameFilled()
	 * @method bool isNameChanged()
	 * @method \string remindActualName()
	 * @method \string requireName()
	 * @method \Bitrix\Iblock\EO_Element resetName()
	 * @method \Bitrix\Iblock\EO_Element unsetName()
	 * @method \string fillName()
	 * @method \int getPreviewPicture()
	 * @method \Bitrix\Iblock\EO_Element setPreviewPicture(\int|\Bitrix\Main\DB\SqlExpression $previewPicture)
	 * @method bool hasPreviewPicture()
	 * @method bool isPreviewPictureFilled()
	 * @method bool isPreviewPictureChanged()
	 * @method \int remindActualPreviewPicture()
	 * @method \int requirePreviewPicture()
	 * @method \Bitrix\Iblock\EO_Element resetPreviewPicture()
	 * @method \Bitrix\Iblock\EO_Element unsetPreviewPicture()
	 * @method \int fillPreviewPicture()
	 * @method \string getPreviewText()
	 * @method \Bitrix\Iblock\EO_Element setPreviewText(\string|\Bitrix\Main\DB\SqlExpression $previewText)
	 * @method bool hasPreviewText()
	 * @method bool isPreviewTextFilled()
	 * @method bool isPreviewTextChanged()
	 * @method \string remindActualPreviewText()
	 * @method \string requirePreviewText()
	 * @method \Bitrix\Iblock\EO_Element resetPreviewText()
	 * @method \Bitrix\Iblock\EO_Element unsetPreviewText()
	 * @method \string fillPreviewText()
	 * @method \string getPreviewTextType()
	 * @method \Bitrix\Iblock\EO_Element setPreviewTextType(\string|\Bitrix\Main\DB\SqlExpression $previewTextType)
	 * @method bool hasPreviewTextType()
	 * @method bool isPreviewTextTypeFilled()
	 * @method bool isPreviewTextTypeChanged()
	 * @method \string remindActualPreviewTextType()
	 * @method \string requirePreviewTextType()
	 * @method \Bitrix\Iblock\EO_Element resetPreviewTextType()
	 * @method \Bitrix\Iblock\EO_Element unsetPreviewTextType()
	 * @method \string fillPreviewTextType()
	 * @method \int getDetailPicture()
	 * @method \Bitrix\Iblock\EO_Element setDetailPicture(\int|\Bitrix\Main\DB\SqlExpression $detailPicture)
	 * @method bool hasDetailPicture()
	 * @method bool isDetailPictureFilled()
	 * @method bool isDetailPictureChanged()
	 * @method \int remindActualDetailPicture()
	 * @method \int requireDetailPicture()
	 * @method \Bitrix\Iblock\EO_Element resetDetailPicture()
	 * @method \Bitrix\Iblock\EO_Element unsetDetailPicture()
	 * @method \int fillDetailPicture()
	 * @method \string getDetailText()
	 * @method \Bitrix\Iblock\EO_Element setDetailText(\string|\Bitrix\Main\DB\SqlExpression $detailText)
	 * @method bool hasDetailText()
	 * @method bool isDetailTextFilled()
	 * @method bool isDetailTextChanged()
	 * @method \string remindActualDetailText()
	 * @method \string requireDetailText()
	 * @method \Bitrix\Iblock\EO_Element resetDetailText()
	 * @method \Bitrix\Iblock\EO_Element unsetDetailText()
	 * @method \string fillDetailText()
	 * @method \string getDetailTextType()
	 * @method \Bitrix\Iblock\EO_Element setDetailTextType(\string|\Bitrix\Main\DB\SqlExpression $detailTextType)
	 * @method bool hasDetailTextType()
	 * @method bool isDetailTextTypeFilled()
	 * @method bool isDetailTextTypeChanged()
	 * @method \string remindActualDetailTextType()
	 * @method \string requireDetailTextType()
	 * @method \Bitrix\Iblock\EO_Element resetDetailTextType()
	 * @method \Bitrix\Iblock\EO_Element unsetDetailTextType()
	 * @method \string fillDetailTextType()
	 * @method \string getSearchableContent()
	 * @method \Bitrix\Iblock\EO_Element setSearchableContent(\string|\Bitrix\Main\DB\SqlExpression $searchableContent)
	 * @method bool hasSearchableContent()
	 * @method bool isSearchableContentFilled()
	 * @method bool isSearchableContentChanged()
	 * @method \string remindActualSearchableContent()
	 * @method \string requireSearchableContent()
	 * @method \Bitrix\Iblock\EO_Element resetSearchableContent()
	 * @method \Bitrix\Iblock\EO_Element unsetSearchableContent()
	 * @method \string fillSearchableContent()
	 * @method \int getWfStatusId()
	 * @method \Bitrix\Iblock\EO_Element setWfStatusId(\int|\Bitrix\Main\DB\SqlExpression $wfStatusId)
	 * @method bool hasWfStatusId()
	 * @method bool isWfStatusIdFilled()
	 * @method bool isWfStatusIdChanged()
	 * @method \int remindActualWfStatusId()
	 * @method \int requireWfStatusId()
	 * @method \Bitrix\Iblock\EO_Element resetWfStatusId()
	 * @method \Bitrix\Iblock\EO_Element unsetWfStatusId()
	 * @method \int fillWfStatusId()
	 * @method \int getWfParentElementId()
	 * @method \Bitrix\Iblock\EO_Element setWfParentElementId(\int|\Bitrix\Main\DB\SqlExpression $wfParentElementId)
	 * @method bool hasWfParentElementId()
	 * @method bool isWfParentElementIdFilled()
	 * @method bool isWfParentElementIdChanged()
	 * @method \int remindActualWfParentElementId()
	 * @method \int requireWfParentElementId()
	 * @method \Bitrix\Iblock\EO_Element resetWfParentElementId()
	 * @method \Bitrix\Iblock\EO_Element unsetWfParentElementId()
	 * @method \int fillWfParentElementId()
	 * @method \string getWfNew()
	 * @method \Bitrix\Iblock\EO_Element setWfNew(\string|\Bitrix\Main\DB\SqlExpression $wfNew)
	 * @method bool hasWfNew()
	 * @method bool isWfNewFilled()
	 * @method bool isWfNewChanged()
	 * @method \string remindActualWfNew()
	 * @method \string requireWfNew()
	 * @method \Bitrix\Iblock\EO_Element resetWfNew()
	 * @method \Bitrix\Iblock\EO_Element unsetWfNew()
	 * @method \string fillWfNew()
	 * @method \int getWfLockedBy()
	 * @method \Bitrix\Iblock\EO_Element setWfLockedBy(\int|\Bitrix\Main\DB\SqlExpression $wfLockedBy)
	 * @method bool hasWfLockedBy()
	 * @method bool isWfLockedByFilled()
	 * @method bool isWfLockedByChanged()
	 * @method \int remindActualWfLockedBy()
	 * @method \int requireWfLockedBy()
	 * @method \Bitrix\Iblock\EO_Element resetWfLockedBy()
	 * @method \Bitrix\Iblock\EO_Element unsetWfLockedBy()
	 * @method \int fillWfLockedBy()
	 * @method \Bitrix\Main\Type\DateTime getWfDateLock()
	 * @method \Bitrix\Iblock\EO_Element setWfDateLock(\Bitrix\Main\Type\DateTime|\Bitrix\Main\DB\SqlExpression $wfDateLock)
	 * @method bool hasWfDateLock()
	 * @method bool isWfDateLockFilled()
	 * @method bool isWfDateLockChanged()
	 * @method \Bitrix\Main\Type\DateTime remindActualWfDateLock()
	 * @method \Bitrix\Main\Type\DateTime requireWfDateLock()
	 * @method \Bitrix\Iblock\EO_Element resetWfDateLock()
	 * @method \Bitrix\Iblock\EO_Element unsetWfDateLock()
	 * @method \Bitrix\Main\Type\DateTime fillWfDateLock()
	 * @method \string getWfComments()
	 * @method \Bitrix\Iblock\EO_Element setWfComments(\string|\Bitrix\Main\DB\SqlExpression $wfComments)
	 * @method bool hasWfComments()
	 * @method bool isWfCommentsFilled()
	 * @method bool isWfCommentsChanged()
	 * @method \string remindActualWfComments()
	 * @method \string requireWfComments()
	 * @method \Bitrix\Iblock\EO_Element resetWfComments()
	 * @method \Bitrix\Iblock\EO_Element unsetWfComments()
	 * @method \string fillWfComments()
	 * @method \boolean getInSections()
	 * @method \Bitrix\Iblock\EO_Element setInSections(\boolean|\Bitrix\Main\DB\SqlExpression $inSections)
	 * @method bool hasInSections()
	 * @method bool isInSectionsFilled()
	 * @method bool isInSectionsChanged()
	 * @method \boolean remindActualInSections()
	 * @method \boolean requireInSections()
	 * @method \Bitrix\Iblock\EO_Element resetInSections()
	 * @method \Bitrix\Iblock\EO_Element unsetInSections()
	 * @method \boolean fillInSections()
	 * @method \string getXmlId()
	 * @method \Bitrix\Iblock\EO_Element setXmlId(\string|\Bitrix\Main\DB\SqlExpression $xmlId)
	 * @method bool hasXmlId()
	 * @method bool isXmlIdFilled()
	 * @method bool isXmlIdChanged()
	 * @method \string remindActualXmlId()
	 * @method \string requireXmlId()
	 * @method \Bitrix\Iblock\EO_Element resetXmlId()
	 * @method \Bitrix\Iblock\EO_Element unsetXmlId()
	 * @method \string fillXmlId()
	 * @method \string getCode()
	 * @method \Bitrix\Iblock\EO_Element setCode(\string|\Bitrix\Main\DB\SqlExpression $code)
	 * @method bool hasCode()
	 * @method bool isCodeFilled()
	 * @method bool isCodeChanged()
	 * @method \string remindActualCode()
	 * @method \string requireCode()
	 * @method \Bitrix\Iblock\EO_Element resetCode()
	 * @method \Bitrix\Iblock\EO_Element unsetCode()
	 * @method \string fillCode()
	 * @method \string getTags()
	 * @method \Bitrix\Iblock\EO_Element setTags(\string|\Bitrix\Main\DB\SqlExpression $tags)
	 * @method bool hasTags()
	 * @method bool isTagsFilled()
	 * @method bool isTagsChanged()
	 * @method \string remindActualTags()
	 * @method \string requireTags()
	 * @method \Bitrix\Iblock\EO_Element resetTags()
	 * @method \Bitrix\Iblock\EO_Element unsetTags()
	 * @method \string fillTags()
	 * @method \string getTmpId()
	 * @method \Bitrix\Iblock\EO_Element setTmpId(\string|\Bitrix\Main\DB\SqlExpression $tmpId)
	 * @method bool hasTmpId()
	 * @method bool isTmpIdFilled()
	 * @method bool isTmpIdChanged()
	 * @method \string remindActualTmpId()
	 * @method \string requireTmpId()
	 * @method \Bitrix\Iblock\EO_Element resetTmpId()
	 * @method \Bitrix\Iblock\EO_Element unsetTmpId()
	 * @method \string fillTmpId()
	 * @method \int getShowCounter()
	 * @method \Bitrix\Iblock\EO_Element setShowCounter(\int|\Bitrix\Main\DB\SqlExpression $showCounter)
	 * @method bool hasShowCounter()
	 * @method bool isShowCounterFilled()
	 * @method bool isShowCounterChanged()
	 * @method \int remindActualShowCounter()
	 * @method \int requireShowCounter()
	 * @method \Bitrix\Iblock\EO_Element resetShowCounter()
	 * @method \Bitrix\Iblock\EO_Element unsetShowCounter()
	 * @method \int fillShowCounter()
	 * @method \Bitrix\Main\Type\DateTime getShowCounterStart()
	 * @method \Bitrix\Iblock\EO_Element setShowCounterStart(\Bitrix\Main\Type\DateTime|\Bitrix\Main\DB\SqlExpression $showCounterStart)
	 * @method bool hasShowCounterStart()
	 * @method bool isShowCounterStartFilled()
	 * @method bool isShowCounterStartChanged()
	 * @method \Bitrix\Main\Type\DateTime remindActualShowCounterStart()
	 * @method \Bitrix\Main\Type\DateTime requireShowCounterStart()
	 * @method \Bitrix\Iblock\EO_Element resetShowCounterStart()
	 * @method \Bitrix\Iblock\EO_Element unsetShowCounterStart()
	 * @method \Bitrix\Main\Type\DateTime fillShowCounterStart()
	 * @method \Bitrix\Iblock\Iblock getIblock()
	 * @method \Bitrix\Iblock\Iblock remindActualIblock()
	 * @method \Bitrix\Iblock\Iblock requireIblock()
	 * @method \Bitrix\Iblock\EO_Element setIblock(\Bitrix\Iblock\Iblock $object)
	 * @method \Bitrix\Iblock\EO_Element resetIblock()
	 * @method \Bitrix\Iblock\EO_Element unsetIblock()
	 * @method bool hasIblock()
	 * @method bool isIblockFilled()
	 * @method bool isIblockChanged()
	 * @method \Bitrix\Iblock\Iblock fillIblock()
	 * @method \Bitrix\Iblock\EO_Element getWfParentElement()
	 * @method \Bitrix\Iblock\EO_Element remindActualWfParentElement()
	 * @method \Bitrix\Iblock\EO_Element requireWfParentElement()
	 * @method \Bitrix\Iblock\EO_Element setWfParentElement(\Bitrix\Iblock\EO_Element $object)
	 * @method \Bitrix\Iblock\EO_Element resetWfParentElement()
	 * @method \Bitrix\Iblock\EO_Element unsetWfParentElement()
	 * @method bool hasWfParentElement()
	 * @method bool isWfParentElementFilled()
	 * @method bool isWfParentElementChanged()
	 * @method \Bitrix\Iblock\EO_Element fillWfParentElement()
	 * @method \Bitrix\Iblock\EO_Section getIblockSection()
	 * @method \Bitrix\Iblock\EO_Section remindActualIblockSection()
	 * @method \Bitrix\Iblock\EO_Section requireIblockSection()
	 * @method \Bitrix\Iblock\EO_Element setIblockSection(\Bitrix\Iblock\EO_Section $object)
	 * @method \Bitrix\Iblock\EO_Element resetIblockSection()
	 * @method \Bitrix\Iblock\EO_Element unsetIblockSection()
	 * @method bool hasIblockSection()
	 * @method bool isIblockSectionFilled()
	 * @method bool isIblockSectionChanged()
	 * @method \Bitrix\Iblock\EO_Section fillIblockSection()
	 * @method \Bitrix\Main\EO_User getModifiedByUser()
	 * @method \Bitrix\Main\EO_User remindActualModifiedByUser()
	 * @method \Bitrix\Main\EO_User requireModifiedByUser()
	 * @method \Bitrix\Iblock\EO_Element setModifiedByUser(\Bitrix\Main\EO_User $object)
	 * @method \Bitrix\Iblock\EO_Element resetModifiedByUser()
	 * @method \Bitrix\Iblock\EO_Element unsetModifiedByUser()
	 * @method bool hasModifiedByUser()
	 * @method bool isModifiedByUserFilled()
	 * @method bool isModifiedByUserChanged()
	 * @method \Bitrix\Main\EO_User fillModifiedByUser()
	 * @method \Bitrix\Main\EO_User getCreatedByUser()
	 * @method \Bitrix\Main\EO_User remindActualCreatedByUser()
	 * @method \Bitrix\Main\EO_User requireCreatedByUser()
	 * @method \Bitrix\Iblock\EO_Element setCreatedByUser(\Bitrix\Main\EO_User $object)
	 * @method \Bitrix\Iblock\EO_Element resetCreatedByUser()
	 * @method \Bitrix\Iblock\EO_Element unsetCreatedByUser()
	 * @method bool hasCreatedByUser()
	 * @method bool isCreatedByUserFilled()
	 * @method bool isCreatedByUserChanged()
	 * @method \Bitrix\Main\EO_User fillCreatedByUser()
	 * @method \Bitrix\Main\EO_User getWfLockedByUser()
	 * @method \Bitrix\Main\EO_User remindActualWfLockedByUser()
	 * @method \Bitrix\Main\EO_User requireWfLockedByUser()
	 * @method \Bitrix\Iblock\EO_Element setWfLockedByUser(\Bitrix\Main\EO_User $object)
	 * @method \Bitrix\Iblock\EO_Element resetWfLockedByUser()
	 * @method \Bitrix\Iblock\EO_Element unsetWfLockedByUser()
	 * @method bool hasWfLockedByUser()
	 * @method bool isWfLockedByUserFilled()
	 * @method bool isWfLockedByUserChanged()
	 * @method \Bitrix\Main\EO_User fillWfLockedByUser()
	 *
	 * Common methods:
	 * ---------------
	 *
	 * @property-read \Bitrix\Main\ORM\Entity $entity
	 * @property-read array $primary
	 * @property-read int $state @see \Bitrix\Main\ORM\Objectify\State
	 * @property-read \Bitrix\Main\Type\Dictionary $customData
	 * @property \Bitrix\Main\Authentication\Context $authContext
	 * @method mixed get($fieldName)
	 * @method mixed remindActual($fieldName)
	 * @method mixed require($fieldName)
	 * @method bool has($fieldName)
	 * @method bool isFilled($fieldName)
	 * @method bool isChanged($fieldName)
	 * @method \Bitrix\Iblock\EO_Element set($fieldName, $value)
	 * @method \Bitrix\Iblock\EO_Element reset($fieldName)
	 * @method \Bitrix\Iblock\EO_Element unset($fieldName)
	 * @method void addTo($fieldName, $value)
	 * @method void removeFrom($fieldName, $value)
	 * @method void removeAll($fieldName)
	 * @method \Bitrix\Main\ORM\Data\Result delete()
	 * @method mixed fill($fields = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL) flag or array of field names
	 * @method mixed[] collectValues($valuesType = \Bitrix\Main\ORM\Objectify\Values::ALL, $fieldsMask = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL)
	 * @method \Bitrix\Main\ORM\Data\AddResult|\Bitrix\Main\ORM\Data\UpdateResult|\Bitrix\Main\ORM\Data\Result save()
	 * @method static \Bitrix\Iblock\EO_Element wakeUp($data)
	 */
	class EO_Element {
		/* @var \Bitrix\Iblock\ElementTable */
		static public $dataClass = '\Bitrix\Iblock\ElementTable';
		/**
		 * @param bool|array $setDefaultValues
		 */
		public function __construct($setDefaultValues = true) {}
	}
}
namespace Bitrix\Iblock {
	/**
	 * EO_Element_Collection
	 *
	 * Custom methods:
	 * ---------------
	 *
	 * @method \int[] getIdList()
	 * @method \Bitrix\Main\Type\DateTime[] getTimestampXList()
	 * @method \Bitrix\Main\Type\DateTime[] fillTimestampX()
	 * @method \int[] getModifiedByList()
	 * @method \int[] fillModifiedBy()
	 * @method \Bitrix\Main\Type\DateTime[] getDateCreateList()
	 * @method \Bitrix\Main\Type\DateTime[] fillDateCreate()
	 * @method \int[] getCreatedByList()
	 * @method \int[] fillCreatedBy()
	 * @method \int[] getIblockIdList()
	 * @method \int[] fillIblockId()
	 * @method \int[] getIblockSectionIdList()
	 * @method \int[] fillIblockSectionId()
	 * @method \boolean[] getActiveList()
	 * @method \boolean[] fillActive()
	 * @method \Bitrix\Main\Type\DateTime[] getActiveFromList()
	 * @method \Bitrix\Main\Type\DateTime[] fillActiveFrom()
	 * @method \Bitrix\Main\Type\DateTime[] getActiveToList()
	 * @method \Bitrix\Main\Type\DateTime[] fillActiveTo()
	 * @method \int[] getSortList()
	 * @method \int[] fillSort()
	 * @method \string[] getNameList()
	 * @method \string[] fillName()
	 * @method \int[] getPreviewPictureList()
	 * @method \int[] fillPreviewPicture()
	 * @method \string[] getPreviewTextList()
	 * @method \string[] fillPreviewText()
	 * @method \string[] getPreviewTextTypeList()
	 * @method \string[] fillPreviewTextType()
	 * @method \int[] getDetailPictureList()
	 * @method \int[] fillDetailPicture()
	 * @method \string[] getDetailTextList()
	 * @method \string[] fillDetailText()
	 * @method \string[] getDetailTextTypeList()
	 * @method \string[] fillDetailTextType()
	 * @method \string[] getSearchableContentList()
	 * @method \string[] fillSearchableContent()
	 * @method \int[] getWfStatusIdList()
	 * @method \int[] fillWfStatusId()
	 * @method \int[] getWfParentElementIdList()
	 * @method \int[] fillWfParentElementId()
	 * @method \string[] getWfNewList()
	 * @method \string[] fillWfNew()
	 * @method \int[] getWfLockedByList()
	 * @method \int[] fillWfLockedBy()
	 * @method \Bitrix\Main\Type\DateTime[] getWfDateLockList()
	 * @method \Bitrix\Main\Type\DateTime[] fillWfDateLock()
	 * @method \string[] getWfCommentsList()
	 * @method \string[] fillWfComments()
	 * @method \boolean[] getInSectionsList()
	 * @method \boolean[] fillInSections()
	 * @method \string[] getXmlIdList()
	 * @method \string[] fillXmlId()
	 * @method \string[] getCodeList()
	 * @method \string[] fillCode()
	 * @method \string[] getTagsList()
	 * @method \string[] fillTags()
	 * @method \string[] getTmpIdList()
	 * @method \string[] fillTmpId()
	 * @method \int[] getShowCounterList()
	 * @method \int[] fillShowCounter()
	 * @method \Bitrix\Main\Type\DateTime[] getShowCounterStartList()
	 * @method \Bitrix\Main\Type\DateTime[] fillShowCounterStart()
	 * @method \Bitrix\Iblock\Iblock[] getIblockList()
	 * @method \Bitrix\Iblock\EO_Element_Collection getIblockCollection()
	 * @method \Bitrix\Iblock\EO_Iblock_Collection fillIblock()
	 * @method \Bitrix\Iblock\EO_Element[] getWfParentElementList()
	 * @method \Bitrix\Iblock\EO_Element_Collection getWfParentElementCollection()
	 * @method \Bitrix\Iblock\EO_Element_Collection fillWfParentElement()
	 * @method \Bitrix\Iblock\EO_Section[] getIblockSectionList()
	 * @method \Bitrix\Iblock\EO_Element_Collection getIblockSectionCollection()
	 * @method \Bitrix\Iblock\EO_Section_Collection fillIblockSection()
	 * @method \Bitrix\Main\EO_User[] getModifiedByUserList()
	 * @method \Bitrix\Iblock\EO_Element_Collection getModifiedByUserCollection()
	 * @method \Bitrix\Main\EO_User_Collection fillModifiedByUser()
	 * @method \Bitrix\Main\EO_User[] getCreatedByUserList()
	 * @method \Bitrix\Iblock\EO_Element_Collection getCreatedByUserCollection()
	 * @method \Bitrix\Main\EO_User_Collection fillCreatedByUser()
	 * @method \Bitrix\Main\EO_User[] getWfLockedByUserList()
	 * @method \Bitrix\Iblock\EO_Element_Collection getWfLockedByUserCollection()
	 * @method \Bitrix\Main\EO_User_Collection fillWfLockedByUser()
	 *
	 * Common methods:
	 * ---------------
	 *
	 * @property-read \Bitrix\Main\ORM\Entity $entity
	 * @method void add(\Bitrix\Iblock\EO_Element $object)
	 * @method bool has(\Bitrix\Iblock\EO_Element $object)
	 * @method bool hasByPrimary($primary)
	 * @method \Bitrix\Iblock\EO_Element getByPrimary($primary)
	 * @method \Bitrix\Iblock\EO_Element[] getAll()
	 * @method bool remove(\Bitrix\Iblock\EO_Element $object)
	 * @method void removeByPrimary($primary)
	 * @method array|\Bitrix\Main\ORM\Objectify\Collection|null fill($fields = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL) flag or array of field names
	 * @method static \Bitrix\Iblock\EO_Element_Collection wakeUp($data)
	 * @method \Bitrix\Main\ORM\Data\Result save($ignoreEvents = false)
	 * @method void offsetSet() ArrayAccess
	 * @method void offsetExists() ArrayAccess
	 * @method void offsetUnset() ArrayAccess
	 * @method void offsetGet() ArrayAccess
	 * @method void rewind() Iterator
	 * @method \Bitrix\Iblock\EO_Element current() Iterator
	 * @method mixed key() Iterator
	 * @method void next() Iterator
	 * @method bool valid() Iterator
	 * @method int count() Countable
	 * @method \Bitrix\Iblock\EO_Element_Collection merge(?\Bitrix\Iblock\EO_Element_Collection $collection)
	 * @method bool isEmpty()
	 * @method array collectValues(int $valuesType = \Bitrix\Main\ORM\Objectify\Values::ALL, int $fieldsMask = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL, bool $recursive = false)
	 */
	class EO_Element_Collection implements \ArrayAccess, \Iterator, \Countable {
		/* @var \Bitrix\Iblock\ElementTable */
		static public $dataClass = '\Bitrix\Iblock\ElementTable';
	}
}
namespace Bitrix\Iblock {
	/**
	 * @method static EO_Element_Query query()
	 * @method static EO_Element_Result getByPrimary($primary, array $parameters = [])
	 * @method static EO_Element_Result getById($id)
	 * @method static EO_Element_Result getList(array $parameters = [])
	 * @method static EO_Element_Entity getEntity()
	 * @method static \Bitrix\Iblock\EO_Element createObject($setDefaultValues = true)
	 * @method static \Bitrix\Iblock\EO_Element_Collection createCollection()
	 * @method static \Bitrix\Iblock\EO_Element wakeUpObject($row)
	 * @method static \Bitrix\Iblock\EO_Element_Collection wakeUpCollection($rows)
	 */
	class ElementTable extends \Bitrix\Main\ORM\Data\DataManager {}
	/**
	 * Common methods:
	 * ---------------
	 *
	 * @method EO_Element_Result exec()
	 * @method \Bitrix\Iblock\EO_Element fetchObject()
	 * @method \Bitrix\Iblock\EO_Element_Collection fetchCollection()
	 */
	class EO_Element_Query extends \Bitrix\Main\ORM\Query\Query {}
	/**
	 * @method \Bitrix\Iblock\EO_Element fetchObject()
	 * @method \Bitrix\Iblock\EO_Element_Collection fetchCollection()
	 */
	class EO_Element_Result extends \Bitrix\Main\ORM\Query\Result {}
	/**
	 * @method \Bitrix\Iblock\EO_Element createObject($setDefaultValues = true)
	 * @method \Bitrix\Iblock\EO_Element_Collection createCollection()
	 * @method \Bitrix\Iblock\EO_Element wakeUpObject($row)
	 * @method \Bitrix\Iblock\EO_Element_Collection wakeUpCollection($rows)
	 */
	class EO_Element_Entity extends \Bitrix\Main\ORM\Entity {}
}
/* ORMENTITYANNOTATION:Bitrix\Iblock\SectionElementTable */
namespace Bitrix\Iblock {
	/**
	 * EO_SectionElement
	 * @see \Bitrix\Iblock\SectionElementTable
	 *
	 * Custom methods:
	 * ---------------
	 *
	 * @method \int getIblockSectionId()
	 * @method \Bitrix\Iblock\EO_SectionElement setIblockSectionId(\int|\Bitrix\Main\DB\SqlExpression $iblockSectionId)
	 * @method bool hasIblockSectionId()
	 * @method bool isIblockSectionIdFilled()
	 * @method bool isIblockSectionIdChanged()
	 * @method \int getIblockElementId()
	 * @method \Bitrix\Iblock\EO_SectionElement setIblockElementId(\int|\Bitrix\Main\DB\SqlExpression $iblockElementId)
	 * @method bool hasIblockElementId()
	 * @method bool isIblockElementIdFilled()
	 * @method bool isIblockElementIdChanged()
	 * @method \int getAdditionalPropertyId()
	 * @method \Bitrix\Iblock\EO_SectionElement setAdditionalPropertyId(\int|\Bitrix\Main\DB\SqlExpression $additionalPropertyId)
	 * @method bool hasAdditionalPropertyId()
	 * @method bool isAdditionalPropertyIdFilled()
	 * @method bool isAdditionalPropertyIdChanged()
	 * @method \int remindActualAdditionalPropertyId()
	 * @method \int requireAdditionalPropertyId()
	 * @method \Bitrix\Iblock\EO_SectionElement resetAdditionalPropertyId()
	 * @method \Bitrix\Iblock\EO_SectionElement unsetAdditionalPropertyId()
	 * @method \int fillAdditionalPropertyId()
	 * @method \Bitrix\Iblock\EO_Section getIblockSection()
	 * @method \Bitrix\Iblock\EO_Section remindActualIblockSection()
	 * @method \Bitrix\Iblock\EO_Section requireIblockSection()
	 * @method \Bitrix\Iblock\EO_SectionElement setIblockSection(\Bitrix\Iblock\EO_Section $object)
	 * @method \Bitrix\Iblock\EO_SectionElement resetIblockSection()
	 * @method \Bitrix\Iblock\EO_SectionElement unsetIblockSection()
	 * @method bool hasIblockSection()
	 * @method bool isIblockSectionFilled()
	 * @method bool isIblockSectionChanged()
	 * @method \Bitrix\Iblock\EO_Section fillIblockSection()
	 * @method \Bitrix\Iblock\EO_Element getIblockElement()
	 * @method \Bitrix\Iblock\EO_Element remindActualIblockElement()
	 * @method \Bitrix\Iblock\EO_Element requireIblockElement()
	 * @method \Bitrix\Iblock\EO_SectionElement setIblockElement(\Bitrix\Iblock\EO_Element $object)
	 * @method \Bitrix\Iblock\EO_SectionElement resetIblockElement()
	 * @method \Bitrix\Iblock\EO_SectionElement unsetIblockElement()
	 * @method bool hasIblockElement()
	 * @method bool isIblockElementFilled()
	 * @method bool isIblockElementChanged()
	 * @method \Bitrix\Iblock\EO_Element fillIblockElement()
	 * @method \Bitrix\Iblock\Elements\EO_ElementContentPlatforms getRegularElement4()
	 * @method \Bitrix\Iblock\Elements\EO_ElementContentPlatforms remindActualRegularElement4()
	 * @method \Bitrix\Iblock\Elements\EO_ElementContentPlatforms requireRegularElement4()
	 * @method \Bitrix\Iblock\EO_SectionElement setRegularElement4(\Bitrix\Iblock\Elements\EO_ElementContentPlatforms $object)
	 * @method \Bitrix\Iblock\EO_SectionElement resetRegularElement4()
	 * @method \Bitrix\Iblock\EO_SectionElement unsetRegularElement4()
	 * @method bool hasRegularElement4()
	 * @method bool isRegularElement4Filled()
	 * @method bool isRegularElement4Changed()
	 * @method \Bitrix\Iblock\Elements\EO_ElementContentPlatforms fillRegularElement4()
	 * @method \Bitrix\Iblock\Elements\EO_ElementNews getRegularElement6()
	 * @method \Bitrix\Iblock\Elements\EO_ElementNews remindActualRegularElement6()
	 * @method \Bitrix\Iblock\Elements\EO_ElementNews requireRegularElement6()
	 * @method \Bitrix\Iblock\EO_SectionElement setRegularElement6(\Bitrix\Iblock\Elements\EO_ElementNews $object)
	 * @method \Bitrix\Iblock\EO_SectionElement resetRegularElement6()
	 * @method \Bitrix\Iblock\EO_SectionElement unsetRegularElement6()
	 * @method bool hasRegularElement6()
	 * @method bool isRegularElement6Filled()
	 * @method bool isRegularElement6Changed()
	 * @method \Bitrix\Iblock\Elements\EO_ElementNews fillRegularElement6()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTickers getRegularElement5()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTickers remindActualRegularElement5()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTickers requireRegularElement5()
	 * @method \Bitrix\Iblock\EO_SectionElement setRegularElement5(\Bitrix\Iblock\Elements\EO_ElementTickers $object)
	 * @method \Bitrix\Iblock\EO_SectionElement resetRegularElement5()
	 * @method \Bitrix\Iblock\EO_SectionElement unsetRegularElement5()
	 * @method bool hasRegularElement5()
	 * @method bool isRegularElement5Filled()
	 * @method bool isRegularElement5Changed()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTickers fillRegularElement5()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTradingPlatforms getRegularElement3()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTradingPlatforms remindActualRegularElement3()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTradingPlatforms requireRegularElement3()
	 * @method \Bitrix\Iblock\EO_SectionElement setRegularElement3(\Bitrix\Iblock\Elements\EO_ElementTradingPlatforms $object)
	 * @method \Bitrix\Iblock\EO_SectionElement resetRegularElement3()
	 * @method \Bitrix\Iblock\EO_SectionElement unsetRegularElement3()
	 * @method bool hasRegularElement3()
	 * @method bool isRegularElement3Filled()
	 * @method bool isRegularElement3Changed()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTradingPlatforms fillRegularElement3()
	 *
	 * Common methods:
	 * ---------------
	 *
	 * @property-read \Bitrix\Main\ORM\Entity $entity
	 * @property-read array $primary
	 * @property-read int $state @see \Bitrix\Main\ORM\Objectify\State
	 * @property-read \Bitrix\Main\Type\Dictionary $customData
	 * @property \Bitrix\Main\Authentication\Context $authContext
	 * @method mixed get($fieldName)
	 * @method mixed remindActual($fieldName)
	 * @method mixed require($fieldName)
	 * @method bool has($fieldName)
	 * @method bool isFilled($fieldName)
	 * @method bool isChanged($fieldName)
	 * @method \Bitrix\Iblock\EO_SectionElement set($fieldName, $value)
	 * @method \Bitrix\Iblock\EO_SectionElement reset($fieldName)
	 * @method \Bitrix\Iblock\EO_SectionElement unset($fieldName)
	 * @method void addTo($fieldName, $value)
	 * @method void removeFrom($fieldName, $value)
	 * @method void removeAll($fieldName)
	 * @method \Bitrix\Main\ORM\Data\Result delete()
	 * @method mixed fill($fields = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL) flag or array of field names
	 * @method mixed[] collectValues($valuesType = \Bitrix\Main\ORM\Objectify\Values::ALL, $fieldsMask = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL)
	 * @method \Bitrix\Main\ORM\Data\AddResult|\Bitrix\Main\ORM\Data\UpdateResult|\Bitrix\Main\ORM\Data\Result save()
	 * @method static \Bitrix\Iblock\EO_SectionElement wakeUp($data)
	 */
	class EO_SectionElement {
		/* @var \Bitrix\Iblock\SectionElementTable */
		static public $dataClass = '\Bitrix\Iblock\SectionElementTable';
		/**
		 * @param bool|array $setDefaultValues
		 */
		public function __construct($setDefaultValues = true) {}
	}
}
namespace Bitrix\Iblock {
	/**
	 * EO_SectionElement_Collection
	 *
	 * Custom methods:
	 * ---------------
	 *
	 * @method \int[] getIblockSectionIdList()
	 * @method \int[] getIblockElementIdList()
	 * @method \int[] getAdditionalPropertyIdList()
	 * @method \int[] fillAdditionalPropertyId()
	 * @method \Bitrix\Iblock\EO_Section[] getIblockSectionList()
	 * @method \Bitrix\Iblock\EO_SectionElement_Collection getIblockSectionCollection()
	 * @method \Bitrix\Iblock\EO_Section_Collection fillIblockSection()
	 * @method \Bitrix\Iblock\EO_Element[] getIblockElementList()
	 * @method \Bitrix\Iblock\EO_SectionElement_Collection getIblockElementCollection()
	 * @method \Bitrix\Iblock\EO_Element_Collection fillIblockElement()
	 * @method \Bitrix\Iblock\Elements\EO_ElementContentPlatforms[] getRegularElement4List()
	 * @method \Bitrix\Iblock\EO_SectionElement_Collection getRegularElement4Collection()
	 * @method \Bitrix\Iblock\Elements\EO_ElementContentPlatforms_Collection fillRegularElement4()
	 * @method \Bitrix\Iblock\Elements\EO_ElementNews[] getRegularElement6List()
	 * @method \Bitrix\Iblock\EO_SectionElement_Collection getRegularElement6Collection()
	 * @method \Bitrix\Iblock\Elements\EO_ElementNews_Collection fillRegularElement6()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTickers[] getRegularElement5List()
	 * @method \Bitrix\Iblock\EO_SectionElement_Collection getRegularElement5Collection()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTickers_Collection fillRegularElement5()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTradingPlatforms[] getRegularElement3List()
	 * @method \Bitrix\Iblock\EO_SectionElement_Collection getRegularElement3Collection()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTradingPlatforms_Collection fillRegularElement3()
	 *
	 * Common methods:
	 * ---------------
	 *
	 * @property-read \Bitrix\Main\ORM\Entity $entity
	 * @method void add(\Bitrix\Iblock\EO_SectionElement $object)
	 * @method bool has(\Bitrix\Iblock\EO_SectionElement $object)
	 * @method bool hasByPrimary($primary)
	 * @method \Bitrix\Iblock\EO_SectionElement getByPrimary($primary)
	 * @method \Bitrix\Iblock\EO_SectionElement[] getAll()
	 * @method bool remove(\Bitrix\Iblock\EO_SectionElement $object)
	 * @method void removeByPrimary($primary)
	 * @method array|\Bitrix\Main\ORM\Objectify\Collection|null fill($fields = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL) flag or array of field names
	 * @method static \Bitrix\Iblock\EO_SectionElement_Collection wakeUp($data)
	 * @method \Bitrix\Main\ORM\Data\Result save($ignoreEvents = false)
	 * @method void offsetSet() ArrayAccess
	 * @method void offsetExists() ArrayAccess
	 * @method void offsetUnset() ArrayAccess
	 * @method void offsetGet() ArrayAccess
	 * @method void rewind() Iterator
	 * @method \Bitrix\Iblock\EO_SectionElement current() Iterator
	 * @method mixed key() Iterator
	 * @method void next() Iterator
	 * @method bool valid() Iterator
	 * @method int count() Countable
	 * @method \Bitrix\Iblock\EO_SectionElement_Collection merge(?\Bitrix\Iblock\EO_SectionElement_Collection $collection)
	 * @method bool isEmpty()
	 * @method array collectValues(int $valuesType = \Bitrix\Main\ORM\Objectify\Values::ALL, int $fieldsMask = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL, bool $recursive = false)
	 */
	class EO_SectionElement_Collection implements \ArrayAccess, \Iterator, \Countable {
		/* @var \Bitrix\Iblock\SectionElementTable */
		static public $dataClass = '\Bitrix\Iblock\SectionElementTable';
	}
}
namespace Bitrix\Iblock {
	/**
	 * @method static EO_SectionElement_Query query()
	 * @method static EO_SectionElement_Result getByPrimary($primary, array $parameters = [])
	 * @method static EO_SectionElement_Result getById($id)
	 * @method static EO_SectionElement_Result getList(array $parameters = [])
	 * @method static EO_SectionElement_Entity getEntity()
	 * @method static \Bitrix\Iblock\EO_SectionElement createObject($setDefaultValues = true)
	 * @method static \Bitrix\Iblock\EO_SectionElement_Collection createCollection()
	 * @method static \Bitrix\Iblock\EO_SectionElement wakeUpObject($row)
	 * @method static \Bitrix\Iblock\EO_SectionElement_Collection wakeUpCollection($rows)
	 */
	class SectionElementTable extends \Bitrix\Main\ORM\Data\DataManager {}
	/**
	 * Common methods:
	 * ---------------
	 *
	 * @method EO_SectionElement_Result exec()
	 * @method \Bitrix\Iblock\EO_SectionElement fetchObject()
	 * @method \Bitrix\Iblock\EO_SectionElement_Collection fetchCollection()
	 */
	class EO_SectionElement_Query extends \Bitrix\Main\ORM\Query\Query {}
	/**
	 * @method \Bitrix\Iblock\EO_SectionElement fetchObject()
	 * @method \Bitrix\Iblock\EO_SectionElement_Collection fetchCollection()
	 */
	class EO_SectionElement_Result extends \Bitrix\Main\ORM\Query\Result {}
	/**
	 * @method \Bitrix\Iblock\EO_SectionElement createObject($setDefaultValues = true)
	 * @method \Bitrix\Iblock\EO_SectionElement_Collection createCollection()
	 * @method \Bitrix\Iblock\EO_SectionElement wakeUpObject($row)
	 * @method \Bitrix\Iblock\EO_SectionElement_Collection wakeUpCollection($rows)
	 */
	class EO_SectionElement_Entity extends \Bitrix\Main\ORM\Entity {}
}
/* ORMENTITYANNOTATION:Bitrix\Iblock\Elements\IblockProperty1Table */
namespace Bitrix\Iblock\Elements {
	/**
	 * EO_IblockProperty1
	 * @see \Bitrix\Iblock\Elements\IblockProperty1Table
	 *
	 * Custom methods:
	 * ---------------
	 *
	 * @method \int getIblockElementId()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty1 setIblockElementId(\int|\Bitrix\Main\DB\SqlExpression $iblockElementId)
	 * @method bool hasIblockElementId()
	 * @method bool isIblockElementIdFilled()
	 * @method bool isIblockElementIdChanged()
	 * @method \string getValue()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty1 setValue(\string|\Bitrix\Main\DB\SqlExpression $value)
	 * @method bool hasValue()
	 * @method bool isValueFilled()
	 * @method bool isValueChanged()
	 * @method \string remindActualValue()
	 * @method \string requireValue()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty1 resetValue()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty1 unsetValue()
	 * @method \string fillValue()
	 *
	 * Common methods:
	 * ---------------
	 *
	 * @property-read \Bitrix\Main\ORM\Entity $entity
	 * @property-read array $primary
	 * @property-read int $state @see \Bitrix\Main\ORM\Objectify\State
	 * @property-read \Bitrix\Main\Type\Dictionary $customData
	 * @property \Bitrix\Main\Authentication\Context $authContext
	 * @method mixed get($fieldName)
	 * @method mixed remindActual($fieldName)
	 * @method mixed require($fieldName)
	 * @method bool has($fieldName)
	 * @method bool isFilled($fieldName)
	 * @method bool isChanged($fieldName)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty1 set($fieldName, $value)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty1 reset($fieldName)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty1 unset($fieldName)
	 * @method void addTo($fieldName, $value)
	 * @method void removeFrom($fieldName, $value)
	 * @method void removeAll($fieldName)
	 * @method \Bitrix\Main\ORM\Data\Result delete()
	 * @method mixed fill($fields = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL) flag or array of field names
	 * @method mixed[] collectValues($valuesType = \Bitrix\Main\ORM\Objectify\Values::ALL, $fieldsMask = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL)
	 * @method \Bitrix\Main\ORM\Data\AddResult|\Bitrix\Main\ORM\Data\UpdateResult|\Bitrix\Main\ORM\Data\Result save()
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty1 wakeUp($data)
	 */
	class EO_IblockProperty1 {
		/* @var \Bitrix\Iblock\Elements\IblockProperty1Table */
		static public $dataClass = '\Bitrix\Iblock\Elements\IblockProperty1Table';
		/**
		 * @param bool|array $setDefaultValues
		 */
		public function __construct($setDefaultValues = true) {}
	}
}
namespace Bitrix\Iblock\Elements {
	/**
	 * EO_IblockProperty1_Collection
	 *
	 * Custom methods:
	 * ---------------
	 *
	 * @method \int[] getIblockElementIdList()
	 * @method \string[] getValueList()
	 * @method \string[] fillValue()
	 *
	 * Common methods:
	 * ---------------
	 *
	 * @property-read \Bitrix\Main\ORM\Entity $entity
	 * @method void add(\Bitrix\Iblock\Elements\EO_IblockProperty1 $object)
	 * @method bool has(\Bitrix\Iblock\Elements\EO_IblockProperty1 $object)
	 * @method bool hasByPrimary($primary)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty1 getByPrimary($primary)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty1[] getAll()
	 * @method bool remove(\Bitrix\Iblock\Elements\EO_IblockProperty1 $object)
	 * @method void removeByPrimary($primary)
	 * @method array|\Bitrix\Main\ORM\Objectify\Collection|null fill($fields = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL) flag or array of field names
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty1_Collection wakeUp($data)
	 * @method \Bitrix\Main\ORM\Data\Result save($ignoreEvents = false)
	 * @method void offsetSet() ArrayAccess
	 * @method void offsetExists() ArrayAccess
	 * @method void offsetUnset() ArrayAccess
	 * @method void offsetGet() ArrayAccess
	 * @method void rewind() Iterator
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty1 current() Iterator
	 * @method mixed key() Iterator
	 * @method void next() Iterator
	 * @method bool valid() Iterator
	 * @method int count() Countable
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty1_Collection merge(?\Bitrix\Iblock\Elements\EO_IblockProperty1_Collection $collection)
	 * @method bool isEmpty()
	 * @method array collectValues(int $valuesType = \Bitrix\Main\ORM\Objectify\Values::ALL, int $fieldsMask = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL, bool $recursive = false)
	 */
	class EO_IblockProperty1_Collection implements \ArrayAccess, \Iterator, \Countable {
		/* @var \Bitrix\Iblock\Elements\IblockProperty1Table */
		static public $dataClass = '\Bitrix\Iblock\Elements\IblockProperty1Table';
	}
}
namespace Bitrix\Iblock\Elements {
	/**
	 * @method static EO_IblockProperty1_Query query()
	 * @method static EO_IblockProperty1_Result getByPrimary($primary, array $parameters = [])
	 * @method static EO_IblockProperty1_Result getById($id)
	 * @method static EO_IblockProperty1_Result getList(array $parameters = [])
	 * @method static EO_IblockProperty1_Entity getEntity()
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty1 createObject($setDefaultValues = true)
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty1_Collection createCollection()
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty1 wakeUpObject($row)
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty1_Collection wakeUpCollection($rows)
	 */
	class IblockProperty1Table extends \Bitrix\Main\ORM\Data\DataManager {}
	/**
	 * Common methods:
	 * ---------------
	 *
	 * @method EO_IblockProperty1_Result exec()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty1 fetchObject()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty1_Collection fetchCollection()
	 */
	class EO_IblockProperty1_Query extends \Bitrix\Main\ORM\Query\Query {}
	/**
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty1 fetchObject()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty1_Collection fetchCollection()
	 */
	class EO_IblockProperty1_Result extends \Bitrix\Main\ORM\Query\Result {}
	/**
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty1 createObject($setDefaultValues = true)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty1_Collection createCollection()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty1 wakeUpObject($row)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty1_Collection wakeUpCollection($rows)
	 */
	class EO_IblockProperty1_Entity extends \Bitrix\Main\ORM\Entity {}
}
/* ORMENTITYANNOTATION:Bitrix\Iblock\Elements\IblockProperty2Table */
namespace Bitrix\Iblock\Elements {
	/**
	 * EO_IblockProperty2
	 * @see \Bitrix\Iblock\Elements\IblockProperty2Table
	 *
	 * Custom methods:
	 * ---------------
	 *
	 * @method \int getIblockElementId()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty2 setIblockElementId(\int|\Bitrix\Main\DB\SqlExpression $iblockElementId)
	 * @method bool hasIblockElementId()
	 * @method bool isIblockElementIdFilled()
	 * @method bool isIblockElementIdChanged()
	 * @method \string getValue()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty2 setValue(\string|\Bitrix\Main\DB\SqlExpression $value)
	 * @method bool hasValue()
	 * @method bool isValueFilled()
	 * @method bool isValueChanged()
	 * @method \string remindActualValue()
	 * @method \string requireValue()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty2 resetValue()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty2 unsetValue()
	 * @method \string fillValue()
	 *
	 * Common methods:
	 * ---------------
	 *
	 * @property-read \Bitrix\Main\ORM\Entity $entity
	 * @property-read array $primary
	 * @property-read int $state @see \Bitrix\Main\ORM\Objectify\State
	 * @property-read \Bitrix\Main\Type\Dictionary $customData
	 * @property \Bitrix\Main\Authentication\Context $authContext
	 * @method mixed get($fieldName)
	 * @method mixed remindActual($fieldName)
	 * @method mixed require($fieldName)
	 * @method bool has($fieldName)
	 * @method bool isFilled($fieldName)
	 * @method bool isChanged($fieldName)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty2 set($fieldName, $value)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty2 reset($fieldName)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty2 unset($fieldName)
	 * @method void addTo($fieldName, $value)
	 * @method void removeFrom($fieldName, $value)
	 * @method void removeAll($fieldName)
	 * @method \Bitrix\Main\ORM\Data\Result delete()
	 * @method mixed fill($fields = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL) flag or array of field names
	 * @method mixed[] collectValues($valuesType = \Bitrix\Main\ORM\Objectify\Values::ALL, $fieldsMask = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL)
	 * @method \Bitrix\Main\ORM\Data\AddResult|\Bitrix\Main\ORM\Data\UpdateResult|\Bitrix\Main\ORM\Data\Result save()
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty2 wakeUp($data)
	 */
	class EO_IblockProperty2 {
		/* @var \Bitrix\Iblock\Elements\IblockProperty2Table */
		static public $dataClass = '\Bitrix\Iblock\Elements\IblockProperty2Table';
		/**
		 * @param bool|array $setDefaultValues
		 */
		public function __construct($setDefaultValues = true) {}
	}
}
namespace Bitrix\Iblock\Elements {
	/**
	 * EO_IblockProperty2_Collection
	 *
	 * Custom methods:
	 * ---------------
	 *
	 * @method \int[] getIblockElementIdList()
	 * @method \string[] getValueList()
	 * @method \string[] fillValue()
	 *
	 * Common methods:
	 * ---------------
	 *
	 * @property-read \Bitrix\Main\ORM\Entity $entity
	 * @method void add(\Bitrix\Iblock\Elements\EO_IblockProperty2 $object)
	 * @method bool has(\Bitrix\Iblock\Elements\EO_IblockProperty2 $object)
	 * @method bool hasByPrimary($primary)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty2 getByPrimary($primary)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty2[] getAll()
	 * @method bool remove(\Bitrix\Iblock\Elements\EO_IblockProperty2 $object)
	 * @method void removeByPrimary($primary)
	 * @method array|\Bitrix\Main\ORM\Objectify\Collection|null fill($fields = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL) flag or array of field names
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty2_Collection wakeUp($data)
	 * @method \Bitrix\Main\ORM\Data\Result save($ignoreEvents = false)
	 * @method void offsetSet() ArrayAccess
	 * @method void offsetExists() ArrayAccess
	 * @method void offsetUnset() ArrayAccess
	 * @method void offsetGet() ArrayAccess
	 * @method void rewind() Iterator
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty2 current() Iterator
	 * @method mixed key() Iterator
	 * @method void next() Iterator
	 * @method bool valid() Iterator
	 * @method int count() Countable
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty2_Collection merge(?\Bitrix\Iblock\Elements\EO_IblockProperty2_Collection $collection)
	 * @method bool isEmpty()
	 * @method array collectValues(int $valuesType = \Bitrix\Main\ORM\Objectify\Values::ALL, int $fieldsMask = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL, bool $recursive = false)
	 */
	class EO_IblockProperty2_Collection implements \ArrayAccess, \Iterator, \Countable {
		/* @var \Bitrix\Iblock\Elements\IblockProperty2Table */
		static public $dataClass = '\Bitrix\Iblock\Elements\IblockProperty2Table';
	}
}
namespace Bitrix\Iblock\Elements {
	/**
	 * @method static EO_IblockProperty2_Query query()
	 * @method static EO_IblockProperty2_Result getByPrimary($primary, array $parameters = [])
	 * @method static EO_IblockProperty2_Result getById($id)
	 * @method static EO_IblockProperty2_Result getList(array $parameters = [])
	 * @method static EO_IblockProperty2_Entity getEntity()
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty2 createObject($setDefaultValues = true)
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty2_Collection createCollection()
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty2 wakeUpObject($row)
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty2_Collection wakeUpCollection($rows)
	 */
	class IblockProperty2Table extends \Bitrix\Main\ORM\Data\DataManager {}
	/**
	 * Common methods:
	 * ---------------
	 *
	 * @method EO_IblockProperty2_Result exec()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty2 fetchObject()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty2_Collection fetchCollection()
	 */
	class EO_IblockProperty2_Query extends \Bitrix\Main\ORM\Query\Query {}
	/**
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty2 fetchObject()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty2_Collection fetchCollection()
	 */
	class EO_IblockProperty2_Result extends \Bitrix\Main\ORM\Query\Result {}
	/**
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty2 createObject($setDefaultValues = true)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty2_Collection createCollection()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty2 wakeUpObject($row)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty2_Collection wakeUpCollection($rows)
	 */
	class EO_IblockProperty2_Entity extends \Bitrix\Main\ORM\Entity {}
}
/* ORMENTITYANNOTATION:Bitrix\Iblock\Elements\ElementContentPlatformsTable */
namespace Bitrix\Iblock\Elements {
	/**
	 * EO_ElementContentPlatforms
	 * @see \Bitrix\Iblock\Elements\ElementContentPlatformsTable
	 *
	 * Custom methods:
	 * ---------------
	 *
	 * @method \int getId()
	 * @method \Bitrix\Iblock\Elements\EO_ElementContentPlatforms setId(\int|\Bitrix\Main\DB\SqlExpression $id)
	 * @method bool hasId()
	 * @method bool isIdFilled()
	 * @method bool isIdChanged()
	 * @method \Bitrix\Main\Type\DateTime getTimestampX()
	 * @method \Bitrix\Iblock\Elements\EO_ElementContentPlatforms setTimestampX(\Bitrix\Main\Type\DateTime|\Bitrix\Main\DB\SqlExpression $timestampX)
	 * @method bool hasTimestampX()
	 * @method bool isTimestampXFilled()
	 * @method bool isTimestampXChanged()
	 * @method \Bitrix\Main\Type\DateTime remindActualTimestampX()
	 * @method \Bitrix\Main\Type\DateTime requireTimestampX()
	 * @method \Bitrix\Iblock\Elements\EO_ElementContentPlatforms resetTimestampX()
	 * @method \Bitrix\Iblock\Elements\EO_ElementContentPlatforms unsetTimestampX()
	 * @method \Bitrix\Main\Type\DateTime fillTimestampX()
	 * @method \int getModifiedBy()
	 * @method \Bitrix\Iblock\Elements\EO_ElementContentPlatforms setModifiedBy(\int|\Bitrix\Main\DB\SqlExpression $modifiedBy)
	 * @method bool hasModifiedBy()
	 * @method bool isModifiedByFilled()
	 * @method bool isModifiedByChanged()
	 * @method \int remindActualModifiedBy()
	 * @method \int requireModifiedBy()
	 * @method \Bitrix\Iblock\Elements\EO_ElementContentPlatforms resetModifiedBy()
	 * @method \Bitrix\Iblock\Elements\EO_ElementContentPlatforms unsetModifiedBy()
	 * @method \int fillModifiedBy()
	 * @method \Bitrix\Main\Type\DateTime getDateCreate()
	 * @method \Bitrix\Iblock\Elements\EO_ElementContentPlatforms setDateCreate(\Bitrix\Main\Type\DateTime|\Bitrix\Main\DB\SqlExpression $dateCreate)
	 * @method bool hasDateCreate()
	 * @method bool isDateCreateFilled()
	 * @method bool isDateCreateChanged()
	 * @method \Bitrix\Main\Type\DateTime remindActualDateCreate()
	 * @method \Bitrix\Main\Type\DateTime requireDateCreate()
	 * @method \Bitrix\Iblock\Elements\EO_ElementContentPlatforms resetDateCreate()
	 * @method \Bitrix\Iblock\Elements\EO_ElementContentPlatforms unsetDateCreate()
	 * @method \Bitrix\Main\Type\DateTime fillDateCreate()
	 * @method \int getCreatedBy()
	 * @method \Bitrix\Iblock\Elements\EO_ElementContentPlatforms setCreatedBy(\int|\Bitrix\Main\DB\SqlExpression $createdBy)
	 * @method bool hasCreatedBy()
	 * @method bool isCreatedByFilled()
	 * @method bool isCreatedByChanged()
	 * @method \int remindActualCreatedBy()
	 * @method \int requireCreatedBy()
	 * @method \Bitrix\Iblock\Elements\EO_ElementContentPlatforms resetCreatedBy()
	 * @method \Bitrix\Iblock\Elements\EO_ElementContentPlatforms unsetCreatedBy()
	 * @method \int fillCreatedBy()
	 * @method \int getIblockId()
	 * @method \Bitrix\Iblock\Elements\EO_ElementContentPlatforms setIblockId(\int|\Bitrix\Main\DB\SqlExpression $iblockId)
	 * @method bool hasIblockId()
	 * @method bool isIblockIdFilled()
	 * @method bool isIblockIdChanged()
	 * @method \int remindActualIblockId()
	 * @method \int requireIblockId()
	 * @method \Bitrix\Iblock\Elements\EO_ElementContentPlatforms resetIblockId()
	 * @method \Bitrix\Iblock\Elements\EO_ElementContentPlatforms unsetIblockId()
	 * @method \int fillIblockId()
	 * @method \int getIblockSectionId()
	 * @method \Bitrix\Iblock\Elements\EO_ElementContentPlatforms setIblockSectionId(\int|\Bitrix\Main\DB\SqlExpression $iblockSectionId)
	 * @method bool hasIblockSectionId()
	 * @method bool isIblockSectionIdFilled()
	 * @method bool isIblockSectionIdChanged()
	 * @method \int remindActualIblockSectionId()
	 * @method \int requireIblockSectionId()
	 * @method \Bitrix\Iblock\Elements\EO_ElementContentPlatforms resetIblockSectionId()
	 * @method \Bitrix\Iblock\Elements\EO_ElementContentPlatforms unsetIblockSectionId()
	 * @method \int fillIblockSectionId()
	 * @method \boolean getActive()
	 * @method \Bitrix\Iblock\Elements\EO_ElementContentPlatforms setActive(\boolean|\Bitrix\Main\DB\SqlExpression $active)
	 * @method bool hasActive()
	 * @method bool isActiveFilled()
	 * @method bool isActiveChanged()
	 * @method \boolean remindActualActive()
	 * @method \boolean requireActive()
	 * @method \Bitrix\Iblock\Elements\EO_ElementContentPlatforms resetActive()
	 * @method \Bitrix\Iblock\Elements\EO_ElementContentPlatforms unsetActive()
	 * @method \boolean fillActive()
	 * @method \Bitrix\Main\Type\DateTime getActiveFrom()
	 * @method \Bitrix\Iblock\Elements\EO_ElementContentPlatforms setActiveFrom(\Bitrix\Main\Type\DateTime|\Bitrix\Main\DB\SqlExpression $activeFrom)
	 * @method bool hasActiveFrom()
	 * @method bool isActiveFromFilled()
	 * @method bool isActiveFromChanged()
	 * @method \Bitrix\Main\Type\DateTime remindActualActiveFrom()
	 * @method \Bitrix\Main\Type\DateTime requireActiveFrom()
	 * @method \Bitrix\Iblock\Elements\EO_ElementContentPlatforms resetActiveFrom()
	 * @method \Bitrix\Iblock\Elements\EO_ElementContentPlatforms unsetActiveFrom()
	 * @method \Bitrix\Main\Type\DateTime fillActiveFrom()
	 * @method \Bitrix\Main\Type\DateTime getActiveTo()
	 * @method \Bitrix\Iblock\Elements\EO_ElementContentPlatforms setActiveTo(\Bitrix\Main\Type\DateTime|\Bitrix\Main\DB\SqlExpression $activeTo)
	 * @method bool hasActiveTo()
	 * @method bool isActiveToFilled()
	 * @method bool isActiveToChanged()
	 * @method \Bitrix\Main\Type\DateTime remindActualActiveTo()
	 * @method \Bitrix\Main\Type\DateTime requireActiveTo()
	 * @method \Bitrix\Iblock\Elements\EO_ElementContentPlatforms resetActiveTo()
	 * @method \Bitrix\Iblock\Elements\EO_ElementContentPlatforms unsetActiveTo()
	 * @method \Bitrix\Main\Type\DateTime fillActiveTo()
	 * @method \int getSort()
	 * @method \Bitrix\Iblock\Elements\EO_ElementContentPlatforms setSort(\int|\Bitrix\Main\DB\SqlExpression $sort)
	 * @method bool hasSort()
	 * @method bool isSortFilled()
	 * @method bool isSortChanged()
	 * @method \int remindActualSort()
	 * @method \int requireSort()
	 * @method \Bitrix\Iblock\Elements\EO_ElementContentPlatforms resetSort()
	 * @method \Bitrix\Iblock\Elements\EO_ElementContentPlatforms unsetSort()
	 * @method \int fillSort()
	 * @method \string getName()
	 * @method \Bitrix\Iblock\Elements\EO_ElementContentPlatforms setName(\string|\Bitrix\Main\DB\SqlExpression $name)
	 * @method bool hasName()
	 * @method bool isNameFilled()
	 * @method bool isNameChanged()
	 * @method \string remindActualName()
	 * @method \string requireName()
	 * @method \Bitrix\Iblock\Elements\EO_ElementContentPlatforms resetName()
	 * @method \Bitrix\Iblock\Elements\EO_ElementContentPlatforms unsetName()
	 * @method \string fillName()
	 * @method \int getPreviewPicture()
	 * @method \Bitrix\Iblock\Elements\EO_ElementContentPlatforms setPreviewPicture(\int|\Bitrix\Main\DB\SqlExpression $previewPicture)
	 * @method bool hasPreviewPicture()
	 * @method bool isPreviewPictureFilled()
	 * @method bool isPreviewPictureChanged()
	 * @method \int remindActualPreviewPicture()
	 * @method \int requirePreviewPicture()
	 * @method \Bitrix\Iblock\Elements\EO_ElementContentPlatforms resetPreviewPicture()
	 * @method \Bitrix\Iblock\Elements\EO_ElementContentPlatforms unsetPreviewPicture()
	 * @method \int fillPreviewPicture()
	 * @method \string getPreviewText()
	 * @method \Bitrix\Iblock\Elements\EO_ElementContentPlatforms setPreviewText(\string|\Bitrix\Main\DB\SqlExpression $previewText)
	 * @method bool hasPreviewText()
	 * @method bool isPreviewTextFilled()
	 * @method bool isPreviewTextChanged()
	 * @method \string remindActualPreviewText()
	 * @method \string requirePreviewText()
	 * @method \Bitrix\Iblock\Elements\EO_ElementContentPlatforms resetPreviewText()
	 * @method \Bitrix\Iblock\Elements\EO_ElementContentPlatforms unsetPreviewText()
	 * @method \string fillPreviewText()
	 * @method \string getPreviewTextType()
	 * @method \Bitrix\Iblock\Elements\EO_ElementContentPlatforms setPreviewTextType(\string|\Bitrix\Main\DB\SqlExpression $previewTextType)
	 * @method bool hasPreviewTextType()
	 * @method bool isPreviewTextTypeFilled()
	 * @method bool isPreviewTextTypeChanged()
	 * @method \string remindActualPreviewTextType()
	 * @method \string requirePreviewTextType()
	 * @method \Bitrix\Iblock\Elements\EO_ElementContentPlatforms resetPreviewTextType()
	 * @method \Bitrix\Iblock\Elements\EO_ElementContentPlatforms unsetPreviewTextType()
	 * @method \string fillPreviewTextType()
	 * @method \int getDetailPicture()
	 * @method \Bitrix\Iblock\Elements\EO_ElementContentPlatforms setDetailPicture(\int|\Bitrix\Main\DB\SqlExpression $detailPicture)
	 * @method bool hasDetailPicture()
	 * @method bool isDetailPictureFilled()
	 * @method bool isDetailPictureChanged()
	 * @method \int remindActualDetailPicture()
	 * @method \int requireDetailPicture()
	 * @method \Bitrix\Iblock\Elements\EO_ElementContentPlatforms resetDetailPicture()
	 * @method \Bitrix\Iblock\Elements\EO_ElementContentPlatforms unsetDetailPicture()
	 * @method \int fillDetailPicture()
	 * @method \string getDetailText()
	 * @method \Bitrix\Iblock\Elements\EO_ElementContentPlatforms setDetailText(\string|\Bitrix\Main\DB\SqlExpression $detailText)
	 * @method bool hasDetailText()
	 * @method bool isDetailTextFilled()
	 * @method bool isDetailTextChanged()
	 * @method \string remindActualDetailText()
	 * @method \string requireDetailText()
	 * @method \Bitrix\Iblock\Elements\EO_ElementContentPlatforms resetDetailText()
	 * @method \Bitrix\Iblock\Elements\EO_ElementContentPlatforms unsetDetailText()
	 * @method \string fillDetailText()
	 * @method \string getDetailTextType()
	 * @method \Bitrix\Iblock\Elements\EO_ElementContentPlatforms setDetailTextType(\string|\Bitrix\Main\DB\SqlExpression $detailTextType)
	 * @method bool hasDetailTextType()
	 * @method bool isDetailTextTypeFilled()
	 * @method bool isDetailTextTypeChanged()
	 * @method \string remindActualDetailTextType()
	 * @method \string requireDetailTextType()
	 * @method \Bitrix\Iblock\Elements\EO_ElementContentPlatforms resetDetailTextType()
	 * @method \Bitrix\Iblock\Elements\EO_ElementContentPlatforms unsetDetailTextType()
	 * @method \string fillDetailTextType()
	 * @method \string getSearchableContent()
	 * @method \Bitrix\Iblock\Elements\EO_ElementContentPlatforms setSearchableContent(\string|\Bitrix\Main\DB\SqlExpression $searchableContent)
	 * @method bool hasSearchableContent()
	 * @method bool isSearchableContentFilled()
	 * @method bool isSearchableContentChanged()
	 * @method \string remindActualSearchableContent()
	 * @method \string requireSearchableContent()
	 * @method \Bitrix\Iblock\Elements\EO_ElementContentPlatforms resetSearchableContent()
	 * @method \Bitrix\Iblock\Elements\EO_ElementContentPlatforms unsetSearchableContent()
	 * @method \string fillSearchableContent()
	 * @method \int getWfStatusId()
	 * @method \Bitrix\Iblock\Elements\EO_ElementContentPlatforms setWfStatusId(\int|\Bitrix\Main\DB\SqlExpression $wfStatusId)
	 * @method bool hasWfStatusId()
	 * @method bool isWfStatusIdFilled()
	 * @method bool isWfStatusIdChanged()
	 * @method \int remindActualWfStatusId()
	 * @method \int requireWfStatusId()
	 * @method \Bitrix\Iblock\Elements\EO_ElementContentPlatforms resetWfStatusId()
	 * @method \Bitrix\Iblock\Elements\EO_ElementContentPlatforms unsetWfStatusId()
	 * @method \int fillWfStatusId()
	 * @method \int getWfParentElementId()
	 * @method \Bitrix\Iblock\Elements\EO_ElementContentPlatforms setWfParentElementId(\int|\Bitrix\Main\DB\SqlExpression $wfParentElementId)
	 * @method bool hasWfParentElementId()
	 * @method bool isWfParentElementIdFilled()
	 * @method bool isWfParentElementIdChanged()
	 * @method \int remindActualWfParentElementId()
	 * @method \int requireWfParentElementId()
	 * @method \Bitrix\Iblock\Elements\EO_ElementContentPlatforms resetWfParentElementId()
	 * @method \Bitrix\Iblock\Elements\EO_ElementContentPlatforms unsetWfParentElementId()
	 * @method \int fillWfParentElementId()
	 * @method \string getWfNew()
	 * @method \Bitrix\Iblock\Elements\EO_ElementContentPlatforms setWfNew(\string|\Bitrix\Main\DB\SqlExpression $wfNew)
	 * @method bool hasWfNew()
	 * @method bool isWfNewFilled()
	 * @method bool isWfNewChanged()
	 * @method \string remindActualWfNew()
	 * @method \string requireWfNew()
	 * @method \Bitrix\Iblock\Elements\EO_ElementContentPlatforms resetWfNew()
	 * @method \Bitrix\Iblock\Elements\EO_ElementContentPlatforms unsetWfNew()
	 * @method \string fillWfNew()
	 * @method \int getWfLockedBy()
	 * @method \Bitrix\Iblock\Elements\EO_ElementContentPlatforms setWfLockedBy(\int|\Bitrix\Main\DB\SqlExpression $wfLockedBy)
	 * @method bool hasWfLockedBy()
	 * @method bool isWfLockedByFilled()
	 * @method bool isWfLockedByChanged()
	 * @method \int remindActualWfLockedBy()
	 * @method \int requireWfLockedBy()
	 * @method \Bitrix\Iblock\Elements\EO_ElementContentPlatforms resetWfLockedBy()
	 * @method \Bitrix\Iblock\Elements\EO_ElementContentPlatforms unsetWfLockedBy()
	 * @method \int fillWfLockedBy()
	 * @method \Bitrix\Main\Type\DateTime getWfDateLock()
	 * @method \Bitrix\Iblock\Elements\EO_ElementContentPlatforms setWfDateLock(\Bitrix\Main\Type\DateTime|\Bitrix\Main\DB\SqlExpression $wfDateLock)
	 * @method bool hasWfDateLock()
	 * @method bool isWfDateLockFilled()
	 * @method bool isWfDateLockChanged()
	 * @method \Bitrix\Main\Type\DateTime remindActualWfDateLock()
	 * @method \Bitrix\Main\Type\DateTime requireWfDateLock()
	 * @method \Bitrix\Iblock\Elements\EO_ElementContentPlatforms resetWfDateLock()
	 * @method \Bitrix\Iblock\Elements\EO_ElementContentPlatforms unsetWfDateLock()
	 * @method \Bitrix\Main\Type\DateTime fillWfDateLock()
	 * @method \string getWfComments()
	 * @method \Bitrix\Iblock\Elements\EO_ElementContentPlatforms setWfComments(\string|\Bitrix\Main\DB\SqlExpression $wfComments)
	 * @method bool hasWfComments()
	 * @method bool isWfCommentsFilled()
	 * @method bool isWfCommentsChanged()
	 * @method \string remindActualWfComments()
	 * @method \string requireWfComments()
	 * @method \Bitrix\Iblock\Elements\EO_ElementContentPlatforms resetWfComments()
	 * @method \Bitrix\Iblock\Elements\EO_ElementContentPlatforms unsetWfComments()
	 * @method \string fillWfComments()
	 * @method \boolean getInSections()
	 * @method \Bitrix\Iblock\Elements\EO_ElementContentPlatforms setInSections(\boolean|\Bitrix\Main\DB\SqlExpression $inSections)
	 * @method bool hasInSections()
	 * @method bool isInSectionsFilled()
	 * @method bool isInSectionsChanged()
	 * @method \boolean remindActualInSections()
	 * @method \boolean requireInSections()
	 * @method \Bitrix\Iblock\Elements\EO_ElementContentPlatforms resetInSections()
	 * @method \Bitrix\Iblock\Elements\EO_ElementContentPlatforms unsetInSections()
	 * @method \boolean fillInSections()
	 * @method \string getXmlId()
	 * @method \Bitrix\Iblock\Elements\EO_ElementContentPlatforms setXmlId(\string|\Bitrix\Main\DB\SqlExpression $xmlId)
	 * @method bool hasXmlId()
	 * @method bool isXmlIdFilled()
	 * @method bool isXmlIdChanged()
	 * @method \string remindActualXmlId()
	 * @method \string requireXmlId()
	 * @method \Bitrix\Iblock\Elements\EO_ElementContentPlatforms resetXmlId()
	 * @method \Bitrix\Iblock\Elements\EO_ElementContentPlatforms unsetXmlId()
	 * @method \string fillXmlId()
	 * @method \string getCode()
	 * @method \Bitrix\Iblock\Elements\EO_ElementContentPlatforms setCode(\string|\Bitrix\Main\DB\SqlExpression $code)
	 * @method bool hasCode()
	 * @method bool isCodeFilled()
	 * @method bool isCodeChanged()
	 * @method \string remindActualCode()
	 * @method \string requireCode()
	 * @method \Bitrix\Iblock\Elements\EO_ElementContentPlatforms resetCode()
	 * @method \Bitrix\Iblock\Elements\EO_ElementContentPlatforms unsetCode()
	 * @method \string fillCode()
	 * @method \string getTags()
	 * @method \Bitrix\Iblock\Elements\EO_ElementContentPlatforms setTags(\string|\Bitrix\Main\DB\SqlExpression $tags)
	 * @method bool hasTags()
	 * @method bool isTagsFilled()
	 * @method bool isTagsChanged()
	 * @method \string remindActualTags()
	 * @method \string requireTags()
	 * @method \Bitrix\Iblock\Elements\EO_ElementContentPlatforms resetTags()
	 * @method \Bitrix\Iblock\Elements\EO_ElementContentPlatforms unsetTags()
	 * @method \string fillTags()
	 * @method \string getTmpId()
	 * @method \Bitrix\Iblock\Elements\EO_ElementContentPlatforms setTmpId(\string|\Bitrix\Main\DB\SqlExpression $tmpId)
	 * @method bool hasTmpId()
	 * @method bool isTmpIdFilled()
	 * @method bool isTmpIdChanged()
	 * @method \string remindActualTmpId()
	 * @method \string requireTmpId()
	 * @method \Bitrix\Iblock\Elements\EO_ElementContentPlatforms resetTmpId()
	 * @method \Bitrix\Iblock\Elements\EO_ElementContentPlatforms unsetTmpId()
	 * @method \string fillTmpId()
	 * @method \int getShowCounter()
	 * @method \Bitrix\Iblock\Elements\EO_ElementContentPlatforms setShowCounter(\int|\Bitrix\Main\DB\SqlExpression $showCounter)
	 * @method bool hasShowCounter()
	 * @method bool isShowCounterFilled()
	 * @method bool isShowCounterChanged()
	 * @method \int remindActualShowCounter()
	 * @method \int requireShowCounter()
	 * @method \Bitrix\Iblock\Elements\EO_ElementContentPlatforms resetShowCounter()
	 * @method \Bitrix\Iblock\Elements\EO_ElementContentPlatforms unsetShowCounter()
	 * @method \int fillShowCounter()
	 * @method \Bitrix\Main\Type\DateTime getShowCounterStart()
	 * @method \Bitrix\Iblock\Elements\EO_ElementContentPlatforms setShowCounterStart(\Bitrix\Main\Type\DateTime|\Bitrix\Main\DB\SqlExpression $showCounterStart)
	 * @method bool hasShowCounterStart()
	 * @method bool isShowCounterStartFilled()
	 * @method bool isShowCounterStartChanged()
	 * @method \Bitrix\Main\Type\DateTime remindActualShowCounterStart()
	 * @method \Bitrix\Main\Type\DateTime requireShowCounterStart()
	 * @method \Bitrix\Iblock\Elements\EO_ElementContentPlatforms resetShowCounterStart()
	 * @method \Bitrix\Iblock\Elements\EO_ElementContentPlatforms unsetShowCounterStart()
	 * @method \Bitrix\Main\Type\DateTime fillShowCounterStart()
	 * @method \Bitrix\Iblock\Iblock getIblock()
	 * @method \Bitrix\Iblock\Iblock remindActualIblock()
	 * @method \Bitrix\Iblock\Iblock requireIblock()
	 * @method \Bitrix\Iblock\Elements\EO_ElementContentPlatforms setIblock(\Bitrix\Iblock\Iblock $object)
	 * @method \Bitrix\Iblock\Elements\EO_ElementContentPlatforms resetIblock()
	 * @method \Bitrix\Iblock\Elements\EO_ElementContentPlatforms unsetIblock()
	 * @method bool hasIblock()
	 * @method bool isIblockFilled()
	 * @method bool isIblockChanged()
	 * @method \Bitrix\Iblock\Iblock fillIblock()
	 * @method \Bitrix\Iblock\EO_Element getWfParentElement()
	 * @method \Bitrix\Iblock\EO_Element remindActualWfParentElement()
	 * @method \Bitrix\Iblock\EO_Element requireWfParentElement()
	 * @method \Bitrix\Iblock\Elements\EO_ElementContentPlatforms setWfParentElement(\Bitrix\Iblock\EO_Element $object)
	 * @method \Bitrix\Iblock\Elements\EO_ElementContentPlatforms resetWfParentElement()
	 * @method \Bitrix\Iblock\Elements\EO_ElementContentPlatforms unsetWfParentElement()
	 * @method bool hasWfParentElement()
	 * @method bool isWfParentElementFilled()
	 * @method bool isWfParentElementChanged()
	 * @method \Bitrix\Iblock\EO_Element fillWfParentElement()
	 * @method \Bitrix\Iblock\EO_Section getIblockSection()
	 * @method \Bitrix\Iblock\EO_Section remindActualIblockSection()
	 * @method \Bitrix\Iblock\EO_Section requireIblockSection()
	 * @method \Bitrix\Iblock\Elements\EO_ElementContentPlatforms setIblockSection(\Bitrix\Iblock\EO_Section $object)
	 * @method \Bitrix\Iblock\Elements\EO_ElementContentPlatforms resetIblockSection()
	 * @method \Bitrix\Iblock\Elements\EO_ElementContentPlatforms unsetIblockSection()
	 * @method bool hasIblockSection()
	 * @method bool isIblockSectionFilled()
	 * @method bool isIblockSectionChanged()
	 * @method \Bitrix\Iblock\EO_Section fillIblockSection()
	 * @method \Bitrix\Main\EO_User getModifiedByUser()
	 * @method \Bitrix\Main\EO_User remindActualModifiedByUser()
	 * @method \Bitrix\Main\EO_User requireModifiedByUser()
	 * @method \Bitrix\Iblock\Elements\EO_ElementContentPlatforms setModifiedByUser(\Bitrix\Main\EO_User $object)
	 * @method \Bitrix\Iblock\Elements\EO_ElementContentPlatforms resetModifiedByUser()
	 * @method \Bitrix\Iblock\Elements\EO_ElementContentPlatforms unsetModifiedByUser()
	 * @method bool hasModifiedByUser()
	 * @method bool isModifiedByUserFilled()
	 * @method bool isModifiedByUserChanged()
	 * @method \Bitrix\Main\EO_User fillModifiedByUser()
	 * @method \Bitrix\Main\EO_User getCreatedByUser()
	 * @method \Bitrix\Main\EO_User remindActualCreatedByUser()
	 * @method \Bitrix\Main\EO_User requireCreatedByUser()
	 * @method \Bitrix\Iblock\Elements\EO_ElementContentPlatforms setCreatedByUser(\Bitrix\Main\EO_User $object)
	 * @method \Bitrix\Iblock\Elements\EO_ElementContentPlatforms resetCreatedByUser()
	 * @method \Bitrix\Iblock\Elements\EO_ElementContentPlatforms unsetCreatedByUser()
	 * @method bool hasCreatedByUser()
	 * @method bool isCreatedByUserFilled()
	 * @method bool isCreatedByUserChanged()
	 * @method \Bitrix\Main\EO_User fillCreatedByUser()
	 * @method \Bitrix\Main\EO_User getWfLockedByUser()
	 * @method \Bitrix\Main\EO_User remindActualWfLockedByUser()
	 * @method \Bitrix\Main\EO_User requireWfLockedByUser()
	 * @method \Bitrix\Iblock\Elements\EO_ElementContentPlatforms setWfLockedByUser(\Bitrix\Main\EO_User $object)
	 * @method \Bitrix\Iblock\Elements\EO_ElementContentPlatforms resetWfLockedByUser()
	 * @method \Bitrix\Iblock\Elements\EO_ElementContentPlatforms unsetWfLockedByUser()
	 * @method bool hasWfLockedByUser()
	 * @method bool isWfLockedByUserFilled()
	 * @method bool isWfLockedByUserChanged()
	 * @method \Bitrix\Main\EO_User fillWfLockedByUser()
	 * @method \Bitrix\Iblock\EO_Section_Collection getSections()
	 * @method \Bitrix\Iblock\EO_Section_Collection requireSections()
	 * @method \Bitrix\Iblock\EO_Section_Collection fillSections()
	 * @method bool hasSections()
	 * @method bool isSectionsFilled()
	 * @method bool isSectionsChanged()
	 * @method void addToSections(\Bitrix\Iblock\EO_Section $section)
	 * @method void removeFromSections(\Bitrix\Iblock\EO_Section $section)
	 * @method void removeAllSections()
	 * @method \Bitrix\Iblock\Elements\EO_ElementContentPlatforms resetSections()
	 * @method \Bitrix\Iblock\Elements\EO_ElementContentPlatforms unsetSections()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty3 getUrl()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty3 remindActualUrl()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty3 requireUrl()
	 * @method \Bitrix\Iblock\Elements\EO_ElementContentPlatforms setUrl(\Bitrix\Iblock\Elements\EO_IblockProperty3|\Bitrix\Iblock\ORM\PropertyValue|\string $object)
	 * @method \Bitrix\Iblock\Elements\EO_ElementContentPlatforms resetUrl()
	 * @method \Bitrix\Iblock\Elements\EO_ElementContentPlatforms unsetUrl()
	 * @method bool hasUrl()
	 * @method bool isUrlFilled()
	 * @method bool isUrlChanged()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty3 fillUrl()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty4 getTicker()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty4 remindActualTicker()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty4 requireTicker()
	 * @method \Bitrix\Iblock\Elements\EO_ElementContentPlatforms setTicker(\Bitrix\Iblock\Elements\EO_IblockProperty4|\Bitrix\Iblock\ORM\PropertyValue|\int $object)
	 * @method \Bitrix\Iblock\Elements\EO_ElementContentPlatforms resetTicker()
	 * @method \Bitrix\Iblock\Elements\EO_ElementContentPlatforms unsetTicker()
	 * @method bool hasTicker()
	 * @method bool isTickerFilled()
	 * @method bool isTickerChanged()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty4 fillTicker()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty8 getUrlTags()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty8 remindActualUrlTags()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty8 requireUrlTags()
	 * @method \Bitrix\Iblock\Elements\EO_ElementContentPlatforms setUrlTags(\Bitrix\Iblock\Elements\EO_IblockProperty8|\Bitrix\Iblock\ORM\PropertyValue|\string $object)
	 * @method \Bitrix\Iblock\Elements\EO_ElementContentPlatforms resetUrlTags()
	 * @method \Bitrix\Iblock\Elements\EO_ElementContentPlatforms unsetUrlTags()
	 * @method bool hasUrlTags()
	 * @method bool isUrlTagsFilled()
	 * @method bool isUrlTagsChanged()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty8 fillUrlTags()
	 *
	 * Common methods:
	 * ---------------
	 *
	 * @property-read \Bitrix\Main\ORM\Entity $entity
	 * @property-read array $primary
	 * @property-read int $state @see \Bitrix\Main\ORM\Objectify\State
	 * @property-read \Bitrix\Main\Type\Dictionary $customData
	 * @property \Bitrix\Main\Authentication\Context $authContext
	 * @method mixed get($fieldName)
	 * @method mixed remindActual($fieldName)
	 * @method mixed require($fieldName)
	 * @method bool has($fieldName)
	 * @method bool isFilled($fieldName)
	 * @method bool isChanged($fieldName)
	 * @method \Bitrix\Iblock\Elements\EO_ElementContentPlatforms set($fieldName, $value)
	 * @method \Bitrix\Iblock\Elements\EO_ElementContentPlatforms reset($fieldName)
	 * @method \Bitrix\Iblock\Elements\EO_ElementContentPlatforms unset($fieldName)
	 * @method void addTo($fieldName, $value)
	 * @method void removeFrom($fieldName, $value)
	 * @method void removeAll($fieldName)
	 * @method \Bitrix\Main\ORM\Data\Result delete()
	 * @method mixed fill($fields = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL) flag or array of field names
	 * @method mixed[] collectValues($valuesType = \Bitrix\Main\ORM\Objectify\Values::ALL, $fieldsMask = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL)
	 * @method \Bitrix\Main\ORM\Data\AddResult|\Bitrix\Main\ORM\Data\UpdateResult|\Bitrix\Main\ORM\Data\Result save()
	 * @method static \Bitrix\Iblock\Elements\EO_ElementContentPlatforms wakeUp($data)
	 */
	class EO_ElementContentPlatforms {
		/* @var \Bitrix\Iblock\Elements\ElementContentPlatformsTable */
		static public $dataClass = '\Bitrix\Iblock\Elements\ElementContentPlatformsTable';
		/**
		 * @param bool|array $setDefaultValues
		 */
		public function __construct($setDefaultValues = true) {}
	}
}
namespace Bitrix\Iblock\Elements {
	/**
	 * EO_ElementContentPlatforms_Collection
	 *
	 * Custom methods:
	 * ---------------
	 *
	 * @method \int[] getIdList()
	 * @method \Bitrix\Main\Type\DateTime[] getTimestampXList()
	 * @method \Bitrix\Main\Type\DateTime[] fillTimestampX()
	 * @method \int[] getModifiedByList()
	 * @method \int[] fillModifiedBy()
	 * @method \Bitrix\Main\Type\DateTime[] getDateCreateList()
	 * @method \Bitrix\Main\Type\DateTime[] fillDateCreate()
	 * @method \int[] getCreatedByList()
	 * @method \int[] fillCreatedBy()
	 * @method \int[] getIblockIdList()
	 * @method \int[] fillIblockId()
	 * @method \int[] getIblockSectionIdList()
	 * @method \int[] fillIblockSectionId()
	 * @method \boolean[] getActiveList()
	 * @method \boolean[] fillActive()
	 * @method \Bitrix\Main\Type\DateTime[] getActiveFromList()
	 * @method \Bitrix\Main\Type\DateTime[] fillActiveFrom()
	 * @method \Bitrix\Main\Type\DateTime[] getActiveToList()
	 * @method \Bitrix\Main\Type\DateTime[] fillActiveTo()
	 * @method \int[] getSortList()
	 * @method \int[] fillSort()
	 * @method \string[] getNameList()
	 * @method \string[] fillName()
	 * @method \int[] getPreviewPictureList()
	 * @method \int[] fillPreviewPicture()
	 * @method \string[] getPreviewTextList()
	 * @method \string[] fillPreviewText()
	 * @method \string[] getPreviewTextTypeList()
	 * @method \string[] fillPreviewTextType()
	 * @method \int[] getDetailPictureList()
	 * @method \int[] fillDetailPicture()
	 * @method \string[] getDetailTextList()
	 * @method \string[] fillDetailText()
	 * @method \string[] getDetailTextTypeList()
	 * @method \string[] fillDetailTextType()
	 * @method \string[] getSearchableContentList()
	 * @method \string[] fillSearchableContent()
	 * @method \int[] getWfStatusIdList()
	 * @method \int[] fillWfStatusId()
	 * @method \int[] getWfParentElementIdList()
	 * @method \int[] fillWfParentElementId()
	 * @method \string[] getWfNewList()
	 * @method \string[] fillWfNew()
	 * @method \int[] getWfLockedByList()
	 * @method \int[] fillWfLockedBy()
	 * @method \Bitrix\Main\Type\DateTime[] getWfDateLockList()
	 * @method \Bitrix\Main\Type\DateTime[] fillWfDateLock()
	 * @method \string[] getWfCommentsList()
	 * @method \string[] fillWfComments()
	 * @method \boolean[] getInSectionsList()
	 * @method \boolean[] fillInSections()
	 * @method \string[] getXmlIdList()
	 * @method \string[] fillXmlId()
	 * @method \string[] getCodeList()
	 * @method \string[] fillCode()
	 * @method \string[] getTagsList()
	 * @method \string[] fillTags()
	 * @method \string[] getTmpIdList()
	 * @method \string[] fillTmpId()
	 * @method \int[] getShowCounterList()
	 * @method \int[] fillShowCounter()
	 * @method \Bitrix\Main\Type\DateTime[] getShowCounterStartList()
	 * @method \Bitrix\Main\Type\DateTime[] fillShowCounterStart()
	 * @method \Bitrix\Iblock\Iblock[] getIblockList()
	 * @method \Bitrix\Iblock\Elements\EO_ElementContentPlatforms_Collection getIblockCollection()
	 * @method \Bitrix\Iblock\EO_Iblock_Collection fillIblock()
	 * @method \Bitrix\Iblock\EO_Element[] getWfParentElementList()
	 * @method \Bitrix\Iblock\Elements\EO_ElementContentPlatforms_Collection getWfParentElementCollection()
	 * @method \Bitrix\Iblock\EO_Element_Collection fillWfParentElement()
	 * @method \Bitrix\Iblock\EO_Section[] getIblockSectionList()
	 * @method \Bitrix\Iblock\Elements\EO_ElementContentPlatforms_Collection getIblockSectionCollection()
	 * @method \Bitrix\Iblock\EO_Section_Collection fillIblockSection()
	 * @method \Bitrix\Main\EO_User[] getModifiedByUserList()
	 * @method \Bitrix\Iblock\Elements\EO_ElementContentPlatforms_Collection getModifiedByUserCollection()
	 * @method \Bitrix\Main\EO_User_Collection fillModifiedByUser()
	 * @method \Bitrix\Main\EO_User[] getCreatedByUserList()
	 * @method \Bitrix\Iblock\Elements\EO_ElementContentPlatforms_Collection getCreatedByUserCollection()
	 * @method \Bitrix\Main\EO_User_Collection fillCreatedByUser()
	 * @method \Bitrix\Main\EO_User[] getWfLockedByUserList()
	 * @method \Bitrix\Iblock\Elements\EO_ElementContentPlatforms_Collection getWfLockedByUserCollection()
	 * @method \Bitrix\Main\EO_User_Collection fillWfLockedByUser()
	 * @method \Bitrix\Iblock\EO_Section_Collection[] getSectionsList()
	 * @method \Bitrix\Iblock\EO_Section_Collection getSectionsCollection()
	 * @method \Bitrix\Iblock\EO_Section_Collection fillSections()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty3[] getUrlList()
	 * @method \Bitrix\Iblock\Elements\EO_ElementContentPlatforms_Collection getUrlCollection()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty3_Collection fillUrl()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty4[] getTickerList()
	 * @method \Bitrix\Iblock\Elements\EO_ElementContentPlatforms_Collection getTickerCollection()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty4_Collection fillTicker()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty8[] getUrlTagsList()
	 * @method \Bitrix\Iblock\Elements\EO_ElementContentPlatforms_Collection getUrlTagsCollection()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty8_Collection fillUrlTags()
	 *
	 * Common methods:
	 * ---------------
	 *
	 * @property-read \Bitrix\Main\ORM\Entity $entity
	 * @method void add(\Bitrix\Iblock\Elements\EO_ElementContentPlatforms $object)
	 * @method bool has(\Bitrix\Iblock\Elements\EO_ElementContentPlatforms $object)
	 * @method bool hasByPrimary($primary)
	 * @method \Bitrix\Iblock\Elements\EO_ElementContentPlatforms getByPrimary($primary)
	 * @method \Bitrix\Iblock\Elements\EO_ElementContentPlatforms[] getAll()
	 * @method bool remove(\Bitrix\Iblock\Elements\EO_ElementContentPlatforms $object)
	 * @method void removeByPrimary($primary)
	 * @method array|\Bitrix\Main\ORM\Objectify\Collection|null fill($fields = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL) flag or array of field names
	 * @method static \Bitrix\Iblock\Elements\EO_ElementContentPlatforms_Collection wakeUp($data)
	 * @method \Bitrix\Main\ORM\Data\Result save($ignoreEvents = false)
	 * @method void offsetSet() ArrayAccess
	 * @method void offsetExists() ArrayAccess
	 * @method void offsetUnset() ArrayAccess
	 * @method void offsetGet() ArrayAccess
	 * @method void rewind() Iterator
	 * @method \Bitrix\Iblock\Elements\EO_ElementContentPlatforms current() Iterator
	 * @method mixed key() Iterator
	 * @method void next() Iterator
	 * @method bool valid() Iterator
	 * @method int count() Countable
	 * @method \Bitrix\Iblock\Elements\EO_ElementContentPlatforms_Collection merge(?\Bitrix\Iblock\Elements\EO_ElementContentPlatforms_Collection $collection)
	 * @method bool isEmpty()
	 * @method array collectValues(int $valuesType = \Bitrix\Main\ORM\Objectify\Values::ALL, int $fieldsMask = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL, bool $recursive = false)
	 */
	class EO_ElementContentPlatforms_Collection implements \ArrayAccess, \Iterator, \Countable {
		/* @var \Bitrix\Iblock\Elements\ElementContentPlatformsTable */
		static public $dataClass = '\Bitrix\Iblock\Elements\ElementContentPlatformsTable';
	}
}
namespace Bitrix\Iblock\Elements {
	/**
	 * @method static \Bitrix\Iblock\ORM\Query query()
	 * @method static EO_ElementContentPlatforms_Result getByPrimary($primary, array $parameters = [])
	 * @method static EO_ElementContentPlatforms_Result getById($id)
	 * @method static EO_ElementContentPlatforms_Result getList(array $parameters = [])
	 * @method static EO_ElementContentPlatforms_Entity getEntity()
	 * @method static \Bitrix\Iblock\Elements\EO_ElementContentPlatforms createObject($setDefaultValues = true)
	 * @method static \Bitrix\Iblock\Elements\EO_ElementContentPlatforms_Collection createCollection()
	 * @method static \Bitrix\Iblock\Elements\EO_ElementContentPlatforms wakeUpObject($row)
	 * @method static \Bitrix\Iblock\Elements\EO_ElementContentPlatforms_Collection wakeUpCollection($rows)
	 */
	class ElementContentPlatformsTable extends \Bitrix\Main\ORM\Data\DataManager {}
	/**
	 * Common methods:
	 * ---------------
	 *
	 * @method EO_ElementContentPlatforms_Result exec()
	 * @method \Bitrix\Iblock\Elements\EO_ElementContentPlatforms fetchObject()
	 * @method \Bitrix\Iblock\Elements\EO_ElementContentPlatforms_Collection fetchCollection()
	 */
	class EO_ElementContentPlatforms_Query extends \Bitrix\Main\ORM\Query\Query {}
	/**
	 * @method \Bitrix\Iblock\Elements\EO_ElementContentPlatforms fetchObject()
	 * @method \Bitrix\Iblock\Elements\EO_ElementContentPlatforms_Collection fetchCollection()
	 */
	class EO_ElementContentPlatforms_Result extends \Bitrix\Main\ORM\Query\Result {}
	/**
	 * @method \Bitrix\Iblock\Elements\EO_ElementContentPlatforms createObject($setDefaultValues = true)
	 * @method \Bitrix\Iblock\Elements\EO_ElementContentPlatforms_Collection createCollection()
	 * @method \Bitrix\Iblock\Elements\EO_ElementContentPlatforms wakeUpObject($row)
	 * @method \Bitrix\Iblock\Elements\EO_ElementContentPlatforms_Collection wakeUpCollection($rows)
	 */
	class EO_ElementContentPlatforms_Entity extends \Bitrix\Main\ORM\Entity {}
}
/* ORMENTITYANNOTATION:Bitrix\Iblock\Elements\IblockProperty3Table */
namespace Bitrix\Iblock\Elements {
	/**
	 * EO_IblockProperty3
	 * @see \Bitrix\Iblock\Elements\IblockProperty3Table
	 *
	 * Custom methods:
	 * ---------------
	 *
	 * @method \int getIblockElementId()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty3 setIblockElementId(\int|\Bitrix\Main\DB\SqlExpression $iblockElementId)
	 * @method bool hasIblockElementId()
	 * @method bool isIblockElementIdFilled()
	 * @method bool isIblockElementIdChanged()
	 * @method \string getValue()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty3 setValue(\string|\Bitrix\Main\DB\SqlExpression $value)
	 * @method bool hasValue()
	 * @method bool isValueFilled()
	 * @method bool isValueChanged()
	 * @method \string remindActualValue()
	 * @method \string requireValue()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty3 resetValue()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty3 unsetValue()
	 * @method \string fillValue()
	 *
	 * Common methods:
	 * ---------------
	 *
	 * @property-read \Bitrix\Main\ORM\Entity $entity
	 * @property-read array $primary
	 * @property-read int $state @see \Bitrix\Main\ORM\Objectify\State
	 * @property-read \Bitrix\Main\Type\Dictionary $customData
	 * @property \Bitrix\Main\Authentication\Context $authContext
	 * @method mixed get($fieldName)
	 * @method mixed remindActual($fieldName)
	 * @method mixed require($fieldName)
	 * @method bool has($fieldName)
	 * @method bool isFilled($fieldName)
	 * @method bool isChanged($fieldName)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty3 set($fieldName, $value)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty3 reset($fieldName)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty3 unset($fieldName)
	 * @method void addTo($fieldName, $value)
	 * @method void removeFrom($fieldName, $value)
	 * @method void removeAll($fieldName)
	 * @method \Bitrix\Main\ORM\Data\Result delete()
	 * @method mixed fill($fields = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL) flag or array of field names
	 * @method mixed[] collectValues($valuesType = \Bitrix\Main\ORM\Objectify\Values::ALL, $fieldsMask = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL)
	 * @method \Bitrix\Main\ORM\Data\AddResult|\Bitrix\Main\ORM\Data\UpdateResult|\Bitrix\Main\ORM\Data\Result save()
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty3 wakeUp($data)
	 */
	class EO_IblockProperty3 {
		/* @var \Bitrix\Iblock\Elements\IblockProperty3Table */
		static public $dataClass = '\Bitrix\Iblock\Elements\IblockProperty3Table';
		/**
		 * @param bool|array $setDefaultValues
		 */
		public function __construct($setDefaultValues = true) {}
	}
}
namespace Bitrix\Iblock\Elements {
	/**
	 * EO_IblockProperty3_Collection
	 *
	 * Custom methods:
	 * ---------------
	 *
	 * @method \int[] getIblockElementIdList()
	 * @method \string[] getValueList()
	 * @method \string[] fillValue()
	 *
	 * Common methods:
	 * ---------------
	 *
	 * @property-read \Bitrix\Main\ORM\Entity $entity
	 * @method void add(\Bitrix\Iblock\Elements\EO_IblockProperty3 $object)
	 * @method bool has(\Bitrix\Iblock\Elements\EO_IblockProperty3 $object)
	 * @method bool hasByPrimary($primary)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty3 getByPrimary($primary)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty3[] getAll()
	 * @method bool remove(\Bitrix\Iblock\Elements\EO_IblockProperty3 $object)
	 * @method void removeByPrimary($primary)
	 * @method array|\Bitrix\Main\ORM\Objectify\Collection|null fill($fields = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL) flag or array of field names
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty3_Collection wakeUp($data)
	 * @method \Bitrix\Main\ORM\Data\Result save($ignoreEvents = false)
	 * @method void offsetSet() ArrayAccess
	 * @method void offsetExists() ArrayAccess
	 * @method void offsetUnset() ArrayAccess
	 * @method void offsetGet() ArrayAccess
	 * @method void rewind() Iterator
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty3 current() Iterator
	 * @method mixed key() Iterator
	 * @method void next() Iterator
	 * @method bool valid() Iterator
	 * @method int count() Countable
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty3_Collection merge(?\Bitrix\Iblock\Elements\EO_IblockProperty3_Collection $collection)
	 * @method bool isEmpty()
	 * @method array collectValues(int $valuesType = \Bitrix\Main\ORM\Objectify\Values::ALL, int $fieldsMask = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL, bool $recursive = false)
	 */
	class EO_IblockProperty3_Collection implements \ArrayAccess, \Iterator, \Countable {
		/* @var \Bitrix\Iblock\Elements\IblockProperty3Table */
		static public $dataClass = '\Bitrix\Iblock\Elements\IblockProperty3Table';
	}
}
namespace Bitrix\Iblock\Elements {
	/**
	 * @method static EO_IblockProperty3_Query query()
	 * @method static EO_IblockProperty3_Result getByPrimary($primary, array $parameters = [])
	 * @method static EO_IblockProperty3_Result getById($id)
	 * @method static EO_IblockProperty3_Result getList(array $parameters = [])
	 * @method static EO_IblockProperty3_Entity getEntity()
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty3 createObject($setDefaultValues = true)
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty3_Collection createCollection()
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty3 wakeUpObject($row)
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty3_Collection wakeUpCollection($rows)
	 */
	class IblockProperty3Table extends \Bitrix\Main\ORM\Data\DataManager {}
	/**
	 * Common methods:
	 * ---------------
	 *
	 * @method EO_IblockProperty3_Result exec()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty3 fetchObject()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty3_Collection fetchCollection()
	 */
	class EO_IblockProperty3_Query extends \Bitrix\Main\ORM\Query\Query {}
	/**
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty3 fetchObject()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty3_Collection fetchCollection()
	 */
	class EO_IblockProperty3_Result extends \Bitrix\Main\ORM\Query\Result {}
	/**
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty3 createObject($setDefaultValues = true)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty3_Collection createCollection()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty3 wakeUpObject($row)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty3_Collection wakeUpCollection($rows)
	 */
	class EO_IblockProperty3_Entity extends \Bitrix\Main\ORM\Entity {}
}
/* ORMENTITYANNOTATION:Bitrix\Iblock\Elements\IblockProperty4Table */
namespace Bitrix\Iblock\Elements {
	/**
	 * EO_IblockProperty4
	 * @see \Bitrix\Iblock\Elements\IblockProperty4Table
	 *
	 * Custom methods:
	 * ---------------
	 *
	 * @method \int getIblockElementId()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty4 setIblockElementId(\int|\Bitrix\Main\DB\SqlExpression $iblockElementId)
	 * @method bool hasIblockElementId()
	 * @method bool isIblockElementIdFilled()
	 * @method bool isIblockElementIdChanged()
	 * @method \int getValue()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty4 setValue(\int|\Bitrix\Main\DB\SqlExpression $value)
	 * @method bool hasValue()
	 * @method bool isValueFilled()
	 * @method bool isValueChanged()
	 * @method \int remindActualValue()
	 * @method \int requireValue()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty4 resetValue()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty4 unsetValue()
	 * @method \int fillValue()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTickers getElement()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTickers remindActualElement()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTickers requireElement()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty4 setElement(\Bitrix\Iblock\Elements\EO_ElementTickers $object)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty4 resetElement()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty4 unsetElement()
	 * @method bool hasElement()
	 * @method bool isElementFilled()
	 * @method bool isElementChanged()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTickers fillElement()
	 *
	 * Common methods:
	 * ---------------
	 *
	 * @property-read \Bitrix\Main\ORM\Entity $entity
	 * @property-read array $primary
	 * @property-read int $state @see \Bitrix\Main\ORM\Objectify\State
	 * @property-read \Bitrix\Main\Type\Dictionary $customData
	 * @property \Bitrix\Main\Authentication\Context $authContext
	 * @method mixed get($fieldName)
	 * @method mixed remindActual($fieldName)
	 * @method mixed require($fieldName)
	 * @method bool has($fieldName)
	 * @method bool isFilled($fieldName)
	 * @method bool isChanged($fieldName)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty4 set($fieldName, $value)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty4 reset($fieldName)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty4 unset($fieldName)
	 * @method void addTo($fieldName, $value)
	 * @method void removeFrom($fieldName, $value)
	 * @method void removeAll($fieldName)
	 * @method \Bitrix\Main\ORM\Data\Result delete()
	 * @method mixed fill($fields = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL) flag or array of field names
	 * @method mixed[] collectValues($valuesType = \Bitrix\Main\ORM\Objectify\Values::ALL, $fieldsMask = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL)
	 * @method \Bitrix\Main\ORM\Data\AddResult|\Bitrix\Main\ORM\Data\UpdateResult|\Bitrix\Main\ORM\Data\Result save()
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty4 wakeUp($data)
	 */
	class EO_IblockProperty4 {
		/* @var \Bitrix\Iblock\Elements\IblockProperty4Table */
		static public $dataClass = '\Bitrix\Iblock\Elements\IblockProperty4Table';
		/**
		 * @param bool|array $setDefaultValues
		 */
		public function __construct($setDefaultValues = true) {}
	}
}
namespace Bitrix\Iblock\Elements {
	/**
	 * EO_IblockProperty4_Collection
	 *
	 * Custom methods:
	 * ---------------
	 *
	 * @method \int[] getIblockElementIdList()
	 * @method \int[] getValueList()
	 * @method \int[] fillValue()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTickers[] getElementList()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty4_Collection getElementCollection()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTickers_Collection fillElement()
	 *
	 * Common methods:
	 * ---------------
	 *
	 * @property-read \Bitrix\Main\ORM\Entity $entity
	 * @method void add(\Bitrix\Iblock\Elements\EO_IblockProperty4 $object)
	 * @method bool has(\Bitrix\Iblock\Elements\EO_IblockProperty4 $object)
	 * @method bool hasByPrimary($primary)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty4 getByPrimary($primary)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty4[] getAll()
	 * @method bool remove(\Bitrix\Iblock\Elements\EO_IblockProperty4 $object)
	 * @method void removeByPrimary($primary)
	 * @method array|\Bitrix\Main\ORM\Objectify\Collection|null fill($fields = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL) flag or array of field names
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty4_Collection wakeUp($data)
	 * @method \Bitrix\Main\ORM\Data\Result save($ignoreEvents = false)
	 * @method void offsetSet() ArrayAccess
	 * @method void offsetExists() ArrayAccess
	 * @method void offsetUnset() ArrayAccess
	 * @method void offsetGet() ArrayAccess
	 * @method void rewind() Iterator
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty4 current() Iterator
	 * @method mixed key() Iterator
	 * @method void next() Iterator
	 * @method bool valid() Iterator
	 * @method int count() Countable
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty4_Collection merge(?\Bitrix\Iblock\Elements\EO_IblockProperty4_Collection $collection)
	 * @method bool isEmpty()
	 * @method array collectValues(int $valuesType = \Bitrix\Main\ORM\Objectify\Values::ALL, int $fieldsMask = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL, bool $recursive = false)
	 */
	class EO_IblockProperty4_Collection implements \ArrayAccess, \Iterator, \Countable {
		/* @var \Bitrix\Iblock\Elements\IblockProperty4Table */
		static public $dataClass = '\Bitrix\Iblock\Elements\IblockProperty4Table';
	}
}
namespace Bitrix\Iblock\Elements {
	/**
	 * @method static EO_IblockProperty4_Query query()
	 * @method static EO_IblockProperty4_Result getByPrimary($primary, array $parameters = [])
	 * @method static EO_IblockProperty4_Result getById($id)
	 * @method static EO_IblockProperty4_Result getList(array $parameters = [])
	 * @method static EO_IblockProperty4_Entity getEntity()
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty4 createObject($setDefaultValues = true)
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty4_Collection createCollection()
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty4 wakeUpObject($row)
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty4_Collection wakeUpCollection($rows)
	 */
	class IblockProperty4Table extends \Bitrix\Main\ORM\Data\DataManager {}
	/**
	 * Common methods:
	 * ---------------
	 *
	 * @method EO_IblockProperty4_Result exec()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty4 fetchObject()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty4_Collection fetchCollection()
	 */
	class EO_IblockProperty4_Query extends \Bitrix\Main\ORM\Query\Query {}
	/**
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty4 fetchObject()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty4_Collection fetchCollection()
	 */
	class EO_IblockProperty4_Result extends \Bitrix\Main\ORM\Query\Result {}
	/**
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty4 createObject($setDefaultValues = true)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty4_Collection createCollection()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty4 wakeUpObject($row)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty4_Collection wakeUpCollection($rows)
	 */
	class EO_IblockProperty4_Entity extends \Bitrix\Main\ORM\Entity {}
}
/* ORMENTITYANNOTATION:Bitrix\Iblock\Elements\IblockProperty8Table */
namespace Bitrix\Iblock\Elements {
	/**
	 * EO_IblockProperty8
	 * @see \Bitrix\Iblock\Elements\IblockProperty8Table
	 *
	 * Custom methods:
	 * ---------------
	 *
	 * @method \int getIblockElementId()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty8 setIblockElementId(\int|\Bitrix\Main\DB\SqlExpression $iblockElementId)
	 * @method bool hasIblockElementId()
	 * @method bool isIblockElementIdFilled()
	 * @method bool isIblockElementIdChanged()
	 * @method \string getValue()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty8 setValue(\string|\Bitrix\Main\DB\SqlExpression $value)
	 * @method bool hasValue()
	 * @method bool isValueFilled()
	 * @method bool isValueChanged()
	 * @method \string remindActualValue()
	 * @method \string requireValue()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty8 resetValue()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty8 unsetValue()
	 * @method \string fillValue()
	 *
	 * Common methods:
	 * ---------------
	 *
	 * @property-read \Bitrix\Main\ORM\Entity $entity
	 * @property-read array $primary
	 * @property-read int $state @see \Bitrix\Main\ORM\Objectify\State
	 * @property-read \Bitrix\Main\Type\Dictionary $customData
	 * @property \Bitrix\Main\Authentication\Context $authContext
	 * @method mixed get($fieldName)
	 * @method mixed remindActual($fieldName)
	 * @method mixed require($fieldName)
	 * @method bool has($fieldName)
	 * @method bool isFilled($fieldName)
	 * @method bool isChanged($fieldName)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty8 set($fieldName, $value)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty8 reset($fieldName)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty8 unset($fieldName)
	 * @method void addTo($fieldName, $value)
	 * @method void removeFrom($fieldName, $value)
	 * @method void removeAll($fieldName)
	 * @method \Bitrix\Main\ORM\Data\Result delete()
	 * @method mixed fill($fields = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL) flag or array of field names
	 * @method mixed[] collectValues($valuesType = \Bitrix\Main\ORM\Objectify\Values::ALL, $fieldsMask = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL)
	 * @method \Bitrix\Main\ORM\Data\AddResult|\Bitrix\Main\ORM\Data\UpdateResult|\Bitrix\Main\ORM\Data\Result save()
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty8 wakeUp($data)
	 */
	class EO_IblockProperty8 {
		/* @var \Bitrix\Iblock\Elements\IblockProperty8Table */
		static public $dataClass = '\Bitrix\Iblock\Elements\IblockProperty8Table';
		/**
		 * @param bool|array $setDefaultValues
		 */
		public function __construct($setDefaultValues = true) {}
	}
}
namespace Bitrix\Iblock\Elements {
	/**
	 * EO_IblockProperty8_Collection
	 *
	 * Custom methods:
	 * ---------------
	 *
	 * @method \int[] getIblockElementIdList()
	 * @method \string[] getValueList()
	 * @method \string[] fillValue()
	 *
	 * Common methods:
	 * ---------------
	 *
	 * @property-read \Bitrix\Main\ORM\Entity $entity
	 * @method void add(\Bitrix\Iblock\Elements\EO_IblockProperty8 $object)
	 * @method bool has(\Bitrix\Iblock\Elements\EO_IblockProperty8 $object)
	 * @method bool hasByPrimary($primary)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty8 getByPrimary($primary)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty8[] getAll()
	 * @method bool remove(\Bitrix\Iblock\Elements\EO_IblockProperty8 $object)
	 * @method void removeByPrimary($primary)
	 * @method array|\Bitrix\Main\ORM\Objectify\Collection|null fill($fields = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL) flag or array of field names
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty8_Collection wakeUp($data)
	 * @method \Bitrix\Main\ORM\Data\Result save($ignoreEvents = false)
	 * @method void offsetSet() ArrayAccess
	 * @method void offsetExists() ArrayAccess
	 * @method void offsetUnset() ArrayAccess
	 * @method void offsetGet() ArrayAccess
	 * @method void rewind() Iterator
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty8 current() Iterator
	 * @method mixed key() Iterator
	 * @method void next() Iterator
	 * @method bool valid() Iterator
	 * @method int count() Countable
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty8_Collection merge(?\Bitrix\Iblock\Elements\EO_IblockProperty8_Collection $collection)
	 * @method bool isEmpty()
	 * @method array collectValues(int $valuesType = \Bitrix\Main\ORM\Objectify\Values::ALL, int $fieldsMask = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL, bool $recursive = false)
	 */
	class EO_IblockProperty8_Collection implements \ArrayAccess, \Iterator, \Countable {
		/* @var \Bitrix\Iblock\Elements\IblockProperty8Table */
		static public $dataClass = '\Bitrix\Iblock\Elements\IblockProperty8Table';
	}
}
namespace Bitrix\Iblock\Elements {
	/**
	 * @method static EO_IblockProperty8_Query query()
	 * @method static EO_IblockProperty8_Result getByPrimary($primary, array $parameters = [])
	 * @method static EO_IblockProperty8_Result getById($id)
	 * @method static EO_IblockProperty8_Result getList(array $parameters = [])
	 * @method static EO_IblockProperty8_Entity getEntity()
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty8 createObject($setDefaultValues = true)
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty8_Collection createCollection()
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty8 wakeUpObject($row)
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty8_Collection wakeUpCollection($rows)
	 */
	class IblockProperty8Table extends \Bitrix\Main\ORM\Data\DataManager {}
	/**
	 * Common methods:
	 * ---------------
	 *
	 * @method EO_IblockProperty8_Result exec()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty8 fetchObject()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty8_Collection fetchCollection()
	 */
	class EO_IblockProperty8_Query extends \Bitrix\Main\ORM\Query\Query {}
	/**
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty8 fetchObject()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty8_Collection fetchCollection()
	 */
	class EO_IblockProperty8_Result extends \Bitrix\Main\ORM\Query\Result {}
	/**
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty8 createObject($setDefaultValues = true)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty8_Collection createCollection()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty8 wakeUpObject($row)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty8_Collection wakeUpCollection($rows)
	 */
	class EO_IblockProperty8_Entity extends \Bitrix\Main\ORM\Entity {}
}
/* ORMENTITYANNOTATION:Bitrix\Iblock\Elements\ElementNewsTable */
namespace Bitrix\Iblock\Elements {
	/**
	 * EO_ElementNews
	 * @see \Bitrix\Iblock\Elements\ElementNewsTable
	 *
	 * Custom methods:
	 * ---------------
	 *
	 * @method \int getId()
	 * @method \Bitrix\Iblock\Elements\EO_ElementNews setId(\int|\Bitrix\Main\DB\SqlExpression $id)
	 * @method bool hasId()
	 * @method bool isIdFilled()
	 * @method bool isIdChanged()
	 * @method \Bitrix\Main\Type\DateTime getTimestampX()
	 * @method \Bitrix\Iblock\Elements\EO_ElementNews setTimestampX(\Bitrix\Main\Type\DateTime|\Bitrix\Main\DB\SqlExpression $timestampX)
	 * @method bool hasTimestampX()
	 * @method bool isTimestampXFilled()
	 * @method bool isTimestampXChanged()
	 * @method \Bitrix\Main\Type\DateTime remindActualTimestampX()
	 * @method \Bitrix\Main\Type\DateTime requireTimestampX()
	 * @method \Bitrix\Iblock\Elements\EO_ElementNews resetTimestampX()
	 * @method \Bitrix\Iblock\Elements\EO_ElementNews unsetTimestampX()
	 * @method \Bitrix\Main\Type\DateTime fillTimestampX()
	 * @method \int getModifiedBy()
	 * @method \Bitrix\Iblock\Elements\EO_ElementNews setModifiedBy(\int|\Bitrix\Main\DB\SqlExpression $modifiedBy)
	 * @method bool hasModifiedBy()
	 * @method bool isModifiedByFilled()
	 * @method bool isModifiedByChanged()
	 * @method \int remindActualModifiedBy()
	 * @method \int requireModifiedBy()
	 * @method \Bitrix\Iblock\Elements\EO_ElementNews resetModifiedBy()
	 * @method \Bitrix\Iblock\Elements\EO_ElementNews unsetModifiedBy()
	 * @method \int fillModifiedBy()
	 * @method \Bitrix\Main\Type\DateTime getDateCreate()
	 * @method \Bitrix\Iblock\Elements\EO_ElementNews setDateCreate(\Bitrix\Main\Type\DateTime|\Bitrix\Main\DB\SqlExpression $dateCreate)
	 * @method bool hasDateCreate()
	 * @method bool isDateCreateFilled()
	 * @method bool isDateCreateChanged()
	 * @method \Bitrix\Main\Type\DateTime remindActualDateCreate()
	 * @method \Bitrix\Main\Type\DateTime requireDateCreate()
	 * @method \Bitrix\Iblock\Elements\EO_ElementNews resetDateCreate()
	 * @method \Bitrix\Iblock\Elements\EO_ElementNews unsetDateCreate()
	 * @method \Bitrix\Main\Type\DateTime fillDateCreate()
	 * @method \int getCreatedBy()
	 * @method \Bitrix\Iblock\Elements\EO_ElementNews setCreatedBy(\int|\Bitrix\Main\DB\SqlExpression $createdBy)
	 * @method bool hasCreatedBy()
	 * @method bool isCreatedByFilled()
	 * @method bool isCreatedByChanged()
	 * @method \int remindActualCreatedBy()
	 * @method \int requireCreatedBy()
	 * @method \Bitrix\Iblock\Elements\EO_ElementNews resetCreatedBy()
	 * @method \Bitrix\Iblock\Elements\EO_ElementNews unsetCreatedBy()
	 * @method \int fillCreatedBy()
	 * @method \int getIblockId()
	 * @method \Bitrix\Iblock\Elements\EO_ElementNews setIblockId(\int|\Bitrix\Main\DB\SqlExpression $iblockId)
	 * @method bool hasIblockId()
	 * @method bool isIblockIdFilled()
	 * @method bool isIblockIdChanged()
	 * @method \int remindActualIblockId()
	 * @method \int requireIblockId()
	 * @method \Bitrix\Iblock\Elements\EO_ElementNews resetIblockId()
	 * @method \Bitrix\Iblock\Elements\EO_ElementNews unsetIblockId()
	 * @method \int fillIblockId()
	 * @method \int getIblockSectionId()
	 * @method \Bitrix\Iblock\Elements\EO_ElementNews setIblockSectionId(\int|\Bitrix\Main\DB\SqlExpression $iblockSectionId)
	 * @method bool hasIblockSectionId()
	 * @method bool isIblockSectionIdFilled()
	 * @method bool isIblockSectionIdChanged()
	 * @method \int remindActualIblockSectionId()
	 * @method \int requireIblockSectionId()
	 * @method \Bitrix\Iblock\Elements\EO_ElementNews resetIblockSectionId()
	 * @method \Bitrix\Iblock\Elements\EO_ElementNews unsetIblockSectionId()
	 * @method \int fillIblockSectionId()
	 * @method \boolean getActive()
	 * @method \Bitrix\Iblock\Elements\EO_ElementNews setActive(\boolean|\Bitrix\Main\DB\SqlExpression $active)
	 * @method bool hasActive()
	 * @method bool isActiveFilled()
	 * @method bool isActiveChanged()
	 * @method \boolean remindActualActive()
	 * @method \boolean requireActive()
	 * @method \Bitrix\Iblock\Elements\EO_ElementNews resetActive()
	 * @method \Bitrix\Iblock\Elements\EO_ElementNews unsetActive()
	 * @method \boolean fillActive()
	 * @method \Bitrix\Main\Type\DateTime getActiveFrom()
	 * @method \Bitrix\Iblock\Elements\EO_ElementNews setActiveFrom(\Bitrix\Main\Type\DateTime|\Bitrix\Main\DB\SqlExpression $activeFrom)
	 * @method bool hasActiveFrom()
	 * @method bool isActiveFromFilled()
	 * @method bool isActiveFromChanged()
	 * @method \Bitrix\Main\Type\DateTime remindActualActiveFrom()
	 * @method \Bitrix\Main\Type\DateTime requireActiveFrom()
	 * @method \Bitrix\Iblock\Elements\EO_ElementNews resetActiveFrom()
	 * @method \Bitrix\Iblock\Elements\EO_ElementNews unsetActiveFrom()
	 * @method \Bitrix\Main\Type\DateTime fillActiveFrom()
	 * @method \Bitrix\Main\Type\DateTime getActiveTo()
	 * @method \Bitrix\Iblock\Elements\EO_ElementNews setActiveTo(\Bitrix\Main\Type\DateTime|\Bitrix\Main\DB\SqlExpression $activeTo)
	 * @method bool hasActiveTo()
	 * @method bool isActiveToFilled()
	 * @method bool isActiveToChanged()
	 * @method \Bitrix\Main\Type\DateTime remindActualActiveTo()
	 * @method \Bitrix\Main\Type\DateTime requireActiveTo()
	 * @method \Bitrix\Iblock\Elements\EO_ElementNews resetActiveTo()
	 * @method \Bitrix\Iblock\Elements\EO_ElementNews unsetActiveTo()
	 * @method \Bitrix\Main\Type\DateTime fillActiveTo()
	 * @method \int getSort()
	 * @method \Bitrix\Iblock\Elements\EO_ElementNews setSort(\int|\Bitrix\Main\DB\SqlExpression $sort)
	 * @method bool hasSort()
	 * @method bool isSortFilled()
	 * @method bool isSortChanged()
	 * @method \int remindActualSort()
	 * @method \int requireSort()
	 * @method \Bitrix\Iblock\Elements\EO_ElementNews resetSort()
	 * @method \Bitrix\Iblock\Elements\EO_ElementNews unsetSort()
	 * @method \int fillSort()
	 * @method \string getName()
	 * @method \Bitrix\Iblock\Elements\EO_ElementNews setName(\string|\Bitrix\Main\DB\SqlExpression $name)
	 * @method bool hasName()
	 * @method bool isNameFilled()
	 * @method bool isNameChanged()
	 * @method \string remindActualName()
	 * @method \string requireName()
	 * @method \Bitrix\Iblock\Elements\EO_ElementNews resetName()
	 * @method \Bitrix\Iblock\Elements\EO_ElementNews unsetName()
	 * @method \string fillName()
	 * @method \int getPreviewPicture()
	 * @method \Bitrix\Iblock\Elements\EO_ElementNews setPreviewPicture(\int|\Bitrix\Main\DB\SqlExpression $previewPicture)
	 * @method bool hasPreviewPicture()
	 * @method bool isPreviewPictureFilled()
	 * @method bool isPreviewPictureChanged()
	 * @method \int remindActualPreviewPicture()
	 * @method \int requirePreviewPicture()
	 * @method \Bitrix\Iblock\Elements\EO_ElementNews resetPreviewPicture()
	 * @method \Bitrix\Iblock\Elements\EO_ElementNews unsetPreviewPicture()
	 * @method \int fillPreviewPicture()
	 * @method \string getPreviewText()
	 * @method \Bitrix\Iblock\Elements\EO_ElementNews setPreviewText(\string|\Bitrix\Main\DB\SqlExpression $previewText)
	 * @method bool hasPreviewText()
	 * @method bool isPreviewTextFilled()
	 * @method bool isPreviewTextChanged()
	 * @method \string remindActualPreviewText()
	 * @method \string requirePreviewText()
	 * @method \Bitrix\Iblock\Elements\EO_ElementNews resetPreviewText()
	 * @method \Bitrix\Iblock\Elements\EO_ElementNews unsetPreviewText()
	 * @method \string fillPreviewText()
	 * @method \string getPreviewTextType()
	 * @method \Bitrix\Iblock\Elements\EO_ElementNews setPreviewTextType(\string|\Bitrix\Main\DB\SqlExpression $previewTextType)
	 * @method bool hasPreviewTextType()
	 * @method bool isPreviewTextTypeFilled()
	 * @method bool isPreviewTextTypeChanged()
	 * @method \string remindActualPreviewTextType()
	 * @method \string requirePreviewTextType()
	 * @method \Bitrix\Iblock\Elements\EO_ElementNews resetPreviewTextType()
	 * @method \Bitrix\Iblock\Elements\EO_ElementNews unsetPreviewTextType()
	 * @method \string fillPreviewTextType()
	 * @method \int getDetailPicture()
	 * @method \Bitrix\Iblock\Elements\EO_ElementNews setDetailPicture(\int|\Bitrix\Main\DB\SqlExpression $detailPicture)
	 * @method bool hasDetailPicture()
	 * @method bool isDetailPictureFilled()
	 * @method bool isDetailPictureChanged()
	 * @method \int remindActualDetailPicture()
	 * @method \int requireDetailPicture()
	 * @method \Bitrix\Iblock\Elements\EO_ElementNews resetDetailPicture()
	 * @method \Bitrix\Iblock\Elements\EO_ElementNews unsetDetailPicture()
	 * @method \int fillDetailPicture()
	 * @method \string getDetailText()
	 * @method \Bitrix\Iblock\Elements\EO_ElementNews setDetailText(\string|\Bitrix\Main\DB\SqlExpression $detailText)
	 * @method bool hasDetailText()
	 * @method bool isDetailTextFilled()
	 * @method bool isDetailTextChanged()
	 * @method \string remindActualDetailText()
	 * @method \string requireDetailText()
	 * @method \Bitrix\Iblock\Elements\EO_ElementNews resetDetailText()
	 * @method \Bitrix\Iblock\Elements\EO_ElementNews unsetDetailText()
	 * @method \string fillDetailText()
	 * @method \string getDetailTextType()
	 * @method \Bitrix\Iblock\Elements\EO_ElementNews setDetailTextType(\string|\Bitrix\Main\DB\SqlExpression $detailTextType)
	 * @method bool hasDetailTextType()
	 * @method bool isDetailTextTypeFilled()
	 * @method bool isDetailTextTypeChanged()
	 * @method \string remindActualDetailTextType()
	 * @method \string requireDetailTextType()
	 * @method \Bitrix\Iblock\Elements\EO_ElementNews resetDetailTextType()
	 * @method \Bitrix\Iblock\Elements\EO_ElementNews unsetDetailTextType()
	 * @method \string fillDetailTextType()
	 * @method \string getSearchableContent()
	 * @method \Bitrix\Iblock\Elements\EO_ElementNews setSearchableContent(\string|\Bitrix\Main\DB\SqlExpression $searchableContent)
	 * @method bool hasSearchableContent()
	 * @method bool isSearchableContentFilled()
	 * @method bool isSearchableContentChanged()
	 * @method \string remindActualSearchableContent()
	 * @method \string requireSearchableContent()
	 * @method \Bitrix\Iblock\Elements\EO_ElementNews resetSearchableContent()
	 * @method \Bitrix\Iblock\Elements\EO_ElementNews unsetSearchableContent()
	 * @method \string fillSearchableContent()
	 * @method \int getWfStatusId()
	 * @method \Bitrix\Iblock\Elements\EO_ElementNews setWfStatusId(\int|\Bitrix\Main\DB\SqlExpression $wfStatusId)
	 * @method bool hasWfStatusId()
	 * @method bool isWfStatusIdFilled()
	 * @method bool isWfStatusIdChanged()
	 * @method \int remindActualWfStatusId()
	 * @method \int requireWfStatusId()
	 * @method \Bitrix\Iblock\Elements\EO_ElementNews resetWfStatusId()
	 * @method \Bitrix\Iblock\Elements\EO_ElementNews unsetWfStatusId()
	 * @method \int fillWfStatusId()
	 * @method \int getWfParentElementId()
	 * @method \Bitrix\Iblock\Elements\EO_ElementNews setWfParentElementId(\int|\Bitrix\Main\DB\SqlExpression $wfParentElementId)
	 * @method bool hasWfParentElementId()
	 * @method bool isWfParentElementIdFilled()
	 * @method bool isWfParentElementIdChanged()
	 * @method \int remindActualWfParentElementId()
	 * @method \int requireWfParentElementId()
	 * @method \Bitrix\Iblock\Elements\EO_ElementNews resetWfParentElementId()
	 * @method \Bitrix\Iblock\Elements\EO_ElementNews unsetWfParentElementId()
	 * @method \int fillWfParentElementId()
	 * @method \string getWfNew()
	 * @method \Bitrix\Iblock\Elements\EO_ElementNews setWfNew(\string|\Bitrix\Main\DB\SqlExpression $wfNew)
	 * @method bool hasWfNew()
	 * @method bool isWfNewFilled()
	 * @method bool isWfNewChanged()
	 * @method \string remindActualWfNew()
	 * @method \string requireWfNew()
	 * @method \Bitrix\Iblock\Elements\EO_ElementNews resetWfNew()
	 * @method \Bitrix\Iblock\Elements\EO_ElementNews unsetWfNew()
	 * @method \string fillWfNew()
	 * @method \int getWfLockedBy()
	 * @method \Bitrix\Iblock\Elements\EO_ElementNews setWfLockedBy(\int|\Bitrix\Main\DB\SqlExpression $wfLockedBy)
	 * @method bool hasWfLockedBy()
	 * @method bool isWfLockedByFilled()
	 * @method bool isWfLockedByChanged()
	 * @method \int remindActualWfLockedBy()
	 * @method \int requireWfLockedBy()
	 * @method \Bitrix\Iblock\Elements\EO_ElementNews resetWfLockedBy()
	 * @method \Bitrix\Iblock\Elements\EO_ElementNews unsetWfLockedBy()
	 * @method \int fillWfLockedBy()
	 * @method \Bitrix\Main\Type\DateTime getWfDateLock()
	 * @method \Bitrix\Iblock\Elements\EO_ElementNews setWfDateLock(\Bitrix\Main\Type\DateTime|\Bitrix\Main\DB\SqlExpression $wfDateLock)
	 * @method bool hasWfDateLock()
	 * @method bool isWfDateLockFilled()
	 * @method bool isWfDateLockChanged()
	 * @method \Bitrix\Main\Type\DateTime remindActualWfDateLock()
	 * @method \Bitrix\Main\Type\DateTime requireWfDateLock()
	 * @method \Bitrix\Iblock\Elements\EO_ElementNews resetWfDateLock()
	 * @method \Bitrix\Iblock\Elements\EO_ElementNews unsetWfDateLock()
	 * @method \Bitrix\Main\Type\DateTime fillWfDateLock()
	 * @method \string getWfComments()
	 * @method \Bitrix\Iblock\Elements\EO_ElementNews setWfComments(\string|\Bitrix\Main\DB\SqlExpression $wfComments)
	 * @method bool hasWfComments()
	 * @method bool isWfCommentsFilled()
	 * @method bool isWfCommentsChanged()
	 * @method \string remindActualWfComments()
	 * @method \string requireWfComments()
	 * @method \Bitrix\Iblock\Elements\EO_ElementNews resetWfComments()
	 * @method \Bitrix\Iblock\Elements\EO_ElementNews unsetWfComments()
	 * @method \string fillWfComments()
	 * @method \boolean getInSections()
	 * @method \Bitrix\Iblock\Elements\EO_ElementNews setInSections(\boolean|\Bitrix\Main\DB\SqlExpression $inSections)
	 * @method bool hasInSections()
	 * @method bool isInSectionsFilled()
	 * @method bool isInSectionsChanged()
	 * @method \boolean remindActualInSections()
	 * @method \boolean requireInSections()
	 * @method \Bitrix\Iblock\Elements\EO_ElementNews resetInSections()
	 * @method \Bitrix\Iblock\Elements\EO_ElementNews unsetInSections()
	 * @method \boolean fillInSections()
	 * @method \string getXmlId()
	 * @method \Bitrix\Iblock\Elements\EO_ElementNews setXmlId(\string|\Bitrix\Main\DB\SqlExpression $xmlId)
	 * @method bool hasXmlId()
	 * @method bool isXmlIdFilled()
	 * @method bool isXmlIdChanged()
	 * @method \string remindActualXmlId()
	 * @method \string requireXmlId()
	 * @method \Bitrix\Iblock\Elements\EO_ElementNews resetXmlId()
	 * @method \Bitrix\Iblock\Elements\EO_ElementNews unsetXmlId()
	 * @method \string fillXmlId()
	 * @method \string getCode()
	 * @method \Bitrix\Iblock\Elements\EO_ElementNews setCode(\string|\Bitrix\Main\DB\SqlExpression $code)
	 * @method bool hasCode()
	 * @method bool isCodeFilled()
	 * @method bool isCodeChanged()
	 * @method \string remindActualCode()
	 * @method \string requireCode()
	 * @method \Bitrix\Iblock\Elements\EO_ElementNews resetCode()
	 * @method \Bitrix\Iblock\Elements\EO_ElementNews unsetCode()
	 * @method \string fillCode()
	 * @method \string getTags()
	 * @method \Bitrix\Iblock\Elements\EO_ElementNews setTags(\string|\Bitrix\Main\DB\SqlExpression $tags)
	 * @method bool hasTags()
	 * @method bool isTagsFilled()
	 * @method bool isTagsChanged()
	 * @method \string remindActualTags()
	 * @method \string requireTags()
	 * @method \Bitrix\Iblock\Elements\EO_ElementNews resetTags()
	 * @method \Bitrix\Iblock\Elements\EO_ElementNews unsetTags()
	 * @method \string fillTags()
	 * @method \string getTmpId()
	 * @method \Bitrix\Iblock\Elements\EO_ElementNews setTmpId(\string|\Bitrix\Main\DB\SqlExpression $tmpId)
	 * @method bool hasTmpId()
	 * @method bool isTmpIdFilled()
	 * @method bool isTmpIdChanged()
	 * @method \string remindActualTmpId()
	 * @method \string requireTmpId()
	 * @method \Bitrix\Iblock\Elements\EO_ElementNews resetTmpId()
	 * @method \Bitrix\Iblock\Elements\EO_ElementNews unsetTmpId()
	 * @method \string fillTmpId()
	 * @method \int getShowCounter()
	 * @method \Bitrix\Iblock\Elements\EO_ElementNews setShowCounter(\int|\Bitrix\Main\DB\SqlExpression $showCounter)
	 * @method bool hasShowCounter()
	 * @method bool isShowCounterFilled()
	 * @method bool isShowCounterChanged()
	 * @method \int remindActualShowCounter()
	 * @method \int requireShowCounter()
	 * @method \Bitrix\Iblock\Elements\EO_ElementNews resetShowCounter()
	 * @method \Bitrix\Iblock\Elements\EO_ElementNews unsetShowCounter()
	 * @method \int fillShowCounter()
	 * @method \Bitrix\Main\Type\DateTime getShowCounterStart()
	 * @method \Bitrix\Iblock\Elements\EO_ElementNews setShowCounterStart(\Bitrix\Main\Type\DateTime|\Bitrix\Main\DB\SqlExpression $showCounterStart)
	 * @method bool hasShowCounterStart()
	 * @method bool isShowCounterStartFilled()
	 * @method bool isShowCounterStartChanged()
	 * @method \Bitrix\Main\Type\DateTime remindActualShowCounterStart()
	 * @method \Bitrix\Main\Type\DateTime requireShowCounterStart()
	 * @method \Bitrix\Iblock\Elements\EO_ElementNews resetShowCounterStart()
	 * @method \Bitrix\Iblock\Elements\EO_ElementNews unsetShowCounterStart()
	 * @method \Bitrix\Main\Type\DateTime fillShowCounterStart()
	 * @method \Bitrix\Iblock\Iblock getIblock()
	 * @method \Bitrix\Iblock\Iblock remindActualIblock()
	 * @method \Bitrix\Iblock\Iblock requireIblock()
	 * @method \Bitrix\Iblock\Elements\EO_ElementNews setIblock(\Bitrix\Iblock\Iblock $object)
	 * @method \Bitrix\Iblock\Elements\EO_ElementNews resetIblock()
	 * @method \Bitrix\Iblock\Elements\EO_ElementNews unsetIblock()
	 * @method bool hasIblock()
	 * @method bool isIblockFilled()
	 * @method bool isIblockChanged()
	 * @method \Bitrix\Iblock\Iblock fillIblock()
	 * @method \Bitrix\Iblock\EO_Element getWfParentElement()
	 * @method \Bitrix\Iblock\EO_Element remindActualWfParentElement()
	 * @method \Bitrix\Iblock\EO_Element requireWfParentElement()
	 * @method \Bitrix\Iblock\Elements\EO_ElementNews setWfParentElement(\Bitrix\Iblock\EO_Element $object)
	 * @method \Bitrix\Iblock\Elements\EO_ElementNews resetWfParentElement()
	 * @method \Bitrix\Iblock\Elements\EO_ElementNews unsetWfParentElement()
	 * @method bool hasWfParentElement()
	 * @method bool isWfParentElementFilled()
	 * @method bool isWfParentElementChanged()
	 * @method \Bitrix\Iblock\EO_Element fillWfParentElement()
	 * @method \Bitrix\Iblock\EO_Section getIblockSection()
	 * @method \Bitrix\Iblock\EO_Section remindActualIblockSection()
	 * @method \Bitrix\Iblock\EO_Section requireIblockSection()
	 * @method \Bitrix\Iblock\Elements\EO_ElementNews setIblockSection(\Bitrix\Iblock\EO_Section $object)
	 * @method \Bitrix\Iblock\Elements\EO_ElementNews resetIblockSection()
	 * @method \Bitrix\Iblock\Elements\EO_ElementNews unsetIblockSection()
	 * @method bool hasIblockSection()
	 * @method bool isIblockSectionFilled()
	 * @method bool isIblockSectionChanged()
	 * @method \Bitrix\Iblock\EO_Section fillIblockSection()
	 * @method \Bitrix\Main\EO_User getModifiedByUser()
	 * @method \Bitrix\Main\EO_User remindActualModifiedByUser()
	 * @method \Bitrix\Main\EO_User requireModifiedByUser()
	 * @method \Bitrix\Iblock\Elements\EO_ElementNews setModifiedByUser(\Bitrix\Main\EO_User $object)
	 * @method \Bitrix\Iblock\Elements\EO_ElementNews resetModifiedByUser()
	 * @method \Bitrix\Iblock\Elements\EO_ElementNews unsetModifiedByUser()
	 * @method bool hasModifiedByUser()
	 * @method bool isModifiedByUserFilled()
	 * @method bool isModifiedByUserChanged()
	 * @method \Bitrix\Main\EO_User fillModifiedByUser()
	 * @method \Bitrix\Main\EO_User getCreatedByUser()
	 * @method \Bitrix\Main\EO_User remindActualCreatedByUser()
	 * @method \Bitrix\Main\EO_User requireCreatedByUser()
	 * @method \Bitrix\Iblock\Elements\EO_ElementNews setCreatedByUser(\Bitrix\Main\EO_User $object)
	 * @method \Bitrix\Iblock\Elements\EO_ElementNews resetCreatedByUser()
	 * @method \Bitrix\Iblock\Elements\EO_ElementNews unsetCreatedByUser()
	 * @method bool hasCreatedByUser()
	 * @method bool isCreatedByUserFilled()
	 * @method bool isCreatedByUserChanged()
	 * @method \Bitrix\Main\EO_User fillCreatedByUser()
	 * @method \Bitrix\Main\EO_User getWfLockedByUser()
	 * @method \Bitrix\Main\EO_User remindActualWfLockedByUser()
	 * @method \Bitrix\Main\EO_User requireWfLockedByUser()
	 * @method \Bitrix\Iblock\Elements\EO_ElementNews setWfLockedByUser(\Bitrix\Main\EO_User $object)
	 * @method \Bitrix\Iblock\Elements\EO_ElementNews resetWfLockedByUser()
	 * @method \Bitrix\Iblock\Elements\EO_ElementNews unsetWfLockedByUser()
	 * @method bool hasWfLockedByUser()
	 * @method bool isWfLockedByUserFilled()
	 * @method bool isWfLockedByUserChanged()
	 * @method \Bitrix\Main\EO_User fillWfLockedByUser()
	 * @method \Bitrix\Iblock\EO_Section_Collection getSections()
	 * @method \Bitrix\Iblock\EO_Section_Collection requireSections()
	 * @method \Bitrix\Iblock\EO_Section_Collection fillSections()
	 * @method bool hasSections()
	 * @method bool isSectionsFilled()
	 * @method bool isSectionsChanged()
	 * @method void addToSections(\Bitrix\Iblock\EO_Section $section)
	 * @method void removeFromSections(\Bitrix\Iblock\EO_Section $section)
	 * @method void removeAllSections()
	 * @method \Bitrix\Iblock\Elements\EO_ElementNews resetSections()
	 * @method \Bitrix\Iblock\Elements\EO_ElementNews unsetSections()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty5 getUrl()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty5 remindActualUrl()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty5 requireUrl()
	 * @method \Bitrix\Iblock\Elements\EO_ElementNews setUrl(\Bitrix\Iblock\Elements\EO_IblockProperty5|\Bitrix\Iblock\ORM\PropertyValue|\string $object)
	 * @method \Bitrix\Iblock\Elements\EO_ElementNews resetUrl()
	 * @method \Bitrix\Iblock\Elements\EO_ElementNews unsetUrl()
	 * @method bool hasUrl()
	 * @method bool isUrlFilled()
	 * @method bool isUrlChanged()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty5 fillUrl()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty6 getContentPlatform()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty6 remindActualContentPlatform()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty6 requireContentPlatform()
	 * @method \Bitrix\Iblock\Elements\EO_ElementNews setContentPlatform(\Bitrix\Iblock\Elements\EO_IblockProperty6|\Bitrix\Iblock\ORM\PropertyValue|\int $object)
	 * @method \Bitrix\Iblock\Elements\EO_ElementNews resetContentPlatform()
	 * @method \Bitrix\Iblock\Elements\EO_ElementNews unsetContentPlatform()
	 * @method bool hasContentPlatform()
	 * @method bool isContentPlatformFilled()
	 * @method bool isContentPlatformChanged()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty6 fillContentPlatform()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty7_Collection getTicker()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty7_Collection requireTicker()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty7_Collection fillTicker()
	 * @method bool hasTicker()
	 * @method bool isTickerFilled()
	 * @method bool isTickerChanged()
	 * @method void addToTicker(\Bitrix\Iblock\Elements\EO_IblockProperty7|\Bitrix\Iblock\ORM\PropertyValue|\int $iblockProperty7)
	 * @method void removeFromTicker(\Bitrix\Iblock\Elements\EO_IblockProperty7|\Bitrix\Iblock\ORM\PropertyValue|\int $iblockProperty7)
	 * @method void removeAllTicker()
	 * @method \Bitrix\Iblock\Elements\EO_ElementNews resetTicker()
	 * @method \Bitrix\Iblock\Elements\EO_ElementNews unsetTicker()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty10 getNeedEstimation()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty10 remindActualNeedEstimation()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty10 requireNeedEstimation()
	 * @method \Bitrix\Iblock\Elements\EO_ElementNews setNeedEstimation(\Bitrix\Iblock\Elements\EO_IblockProperty10|\Bitrix\Iblock\ORM\PropertyValue|\int $object)
	 * @method \Bitrix\Iblock\Elements\EO_ElementNews resetNeedEstimation()
	 * @method \Bitrix\Iblock\Elements\EO_ElementNews unsetNeedEstimation()
	 * @method bool hasNeedEstimation()
	 * @method bool isNeedEstimationFilled()
	 * @method bool isNeedEstimationChanged()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty10 fillNeedEstimation()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty11 getEstimated()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty11 remindActualEstimated()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty11 requireEstimated()
	 * @method \Bitrix\Iblock\Elements\EO_ElementNews setEstimated(\Bitrix\Iblock\Elements\EO_IblockProperty11|\Bitrix\Iblock\ORM\PropertyValue|\int $object)
	 * @method \Bitrix\Iblock\Elements\EO_ElementNews resetEstimated()
	 * @method \Bitrix\Iblock\Elements\EO_ElementNews unsetEstimated()
	 * @method bool hasEstimated()
	 * @method bool isEstimatedFilled()
	 * @method bool isEstimatedChanged()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty11 fillEstimated()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty14 getCntEstimations()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty14 remindActualCntEstimations()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty14 requireCntEstimations()
	 * @method \Bitrix\Iblock\Elements\EO_ElementNews setCntEstimations(\Bitrix\Iblock\Elements\EO_IblockProperty14|\Bitrix\Iblock\ORM\PropertyValue|\float $object)
	 * @method \Bitrix\Iblock\Elements\EO_ElementNews resetCntEstimations()
	 * @method \Bitrix\Iblock\Elements\EO_ElementNews unsetCntEstimations()
	 * @method bool hasCntEstimations()
	 * @method bool isCntEstimationsFilled()
	 * @method bool isCntEstimationsChanged()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty14 fillCntEstimations()
	 *
	 * Common methods:
	 * ---------------
	 *
	 * @property-read \Bitrix\Main\ORM\Entity $entity
	 * @property-read array $primary
	 * @property-read int $state @see \Bitrix\Main\ORM\Objectify\State
	 * @property-read \Bitrix\Main\Type\Dictionary $customData
	 * @property \Bitrix\Main\Authentication\Context $authContext
	 * @method mixed get($fieldName)
	 * @method mixed remindActual($fieldName)
	 * @method mixed require($fieldName)
	 * @method bool has($fieldName)
	 * @method bool isFilled($fieldName)
	 * @method bool isChanged($fieldName)
	 * @method \Bitrix\Iblock\Elements\EO_ElementNews set($fieldName, $value)
	 * @method \Bitrix\Iblock\Elements\EO_ElementNews reset($fieldName)
	 * @method \Bitrix\Iblock\Elements\EO_ElementNews unset($fieldName)
	 * @method void addTo($fieldName, $value)
	 * @method void removeFrom($fieldName, $value)
	 * @method void removeAll($fieldName)
	 * @method \Bitrix\Main\ORM\Data\Result delete()
	 * @method mixed fill($fields = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL) flag or array of field names
	 * @method mixed[] collectValues($valuesType = \Bitrix\Main\ORM\Objectify\Values::ALL, $fieldsMask = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL)
	 * @method \Bitrix\Main\ORM\Data\AddResult|\Bitrix\Main\ORM\Data\UpdateResult|\Bitrix\Main\ORM\Data\Result save()
	 * @method static \Bitrix\Iblock\Elements\EO_ElementNews wakeUp($data)
	 */
	class EO_ElementNews {
		/* @var \Bitrix\Iblock\Elements\ElementNewsTable */
		static public $dataClass = '\Bitrix\Iblock\Elements\ElementNewsTable';
		/**
		 * @param bool|array $setDefaultValues
		 */
		public function __construct($setDefaultValues = true) {}
	}
}
namespace Bitrix\Iblock\Elements {
	/**
	 * EO_ElementNews_Collection
	 *
	 * Custom methods:
	 * ---------------
	 *
	 * @method \int[] getIdList()
	 * @method \Bitrix\Main\Type\DateTime[] getTimestampXList()
	 * @method \Bitrix\Main\Type\DateTime[] fillTimestampX()
	 * @method \int[] getModifiedByList()
	 * @method \int[] fillModifiedBy()
	 * @method \Bitrix\Main\Type\DateTime[] getDateCreateList()
	 * @method \Bitrix\Main\Type\DateTime[] fillDateCreate()
	 * @method \int[] getCreatedByList()
	 * @method \int[] fillCreatedBy()
	 * @method \int[] getIblockIdList()
	 * @method \int[] fillIblockId()
	 * @method \int[] getIblockSectionIdList()
	 * @method \int[] fillIblockSectionId()
	 * @method \boolean[] getActiveList()
	 * @method \boolean[] fillActive()
	 * @method \Bitrix\Main\Type\DateTime[] getActiveFromList()
	 * @method \Bitrix\Main\Type\DateTime[] fillActiveFrom()
	 * @method \Bitrix\Main\Type\DateTime[] getActiveToList()
	 * @method \Bitrix\Main\Type\DateTime[] fillActiveTo()
	 * @method \int[] getSortList()
	 * @method \int[] fillSort()
	 * @method \string[] getNameList()
	 * @method \string[] fillName()
	 * @method \int[] getPreviewPictureList()
	 * @method \int[] fillPreviewPicture()
	 * @method \string[] getPreviewTextList()
	 * @method \string[] fillPreviewText()
	 * @method \string[] getPreviewTextTypeList()
	 * @method \string[] fillPreviewTextType()
	 * @method \int[] getDetailPictureList()
	 * @method \int[] fillDetailPicture()
	 * @method \string[] getDetailTextList()
	 * @method \string[] fillDetailText()
	 * @method \string[] getDetailTextTypeList()
	 * @method \string[] fillDetailTextType()
	 * @method \string[] getSearchableContentList()
	 * @method \string[] fillSearchableContent()
	 * @method \int[] getWfStatusIdList()
	 * @method \int[] fillWfStatusId()
	 * @method \int[] getWfParentElementIdList()
	 * @method \int[] fillWfParentElementId()
	 * @method \string[] getWfNewList()
	 * @method \string[] fillWfNew()
	 * @method \int[] getWfLockedByList()
	 * @method \int[] fillWfLockedBy()
	 * @method \Bitrix\Main\Type\DateTime[] getWfDateLockList()
	 * @method \Bitrix\Main\Type\DateTime[] fillWfDateLock()
	 * @method \string[] getWfCommentsList()
	 * @method \string[] fillWfComments()
	 * @method \boolean[] getInSectionsList()
	 * @method \boolean[] fillInSections()
	 * @method \string[] getXmlIdList()
	 * @method \string[] fillXmlId()
	 * @method \string[] getCodeList()
	 * @method \string[] fillCode()
	 * @method \string[] getTagsList()
	 * @method \string[] fillTags()
	 * @method \string[] getTmpIdList()
	 * @method \string[] fillTmpId()
	 * @method \int[] getShowCounterList()
	 * @method \int[] fillShowCounter()
	 * @method \Bitrix\Main\Type\DateTime[] getShowCounterStartList()
	 * @method \Bitrix\Main\Type\DateTime[] fillShowCounterStart()
	 * @method \Bitrix\Iblock\Iblock[] getIblockList()
	 * @method \Bitrix\Iblock\Elements\EO_ElementNews_Collection getIblockCollection()
	 * @method \Bitrix\Iblock\EO_Iblock_Collection fillIblock()
	 * @method \Bitrix\Iblock\EO_Element[] getWfParentElementList()
	 * @method \Bitrix\Iblock\Elements\EO_ElementNews_Collection getWfParentElementCollection()
	 * @method \Bitrix\Iblock\EO_Element_Collection fillWfParentElement()
	 * @method \Bitrix\Iblock\EO_Section[] getIblockSectionList()
	 * @method \Bitrix\Iblock\Elements\EO_ElementNews_Collection getIblockSectionCollection()
	 * @method \Bitrix\Iblock\EO_Section_Collection fillIblockSection()
	 * @method \Bitrix\Main\EO_User[] getModifiedByUserList()
	 * @method \Bitrix\Iblock\Elements\EO_ElementNews_Collection getModifiedByUserCollection()
	 * @method \Bitrix\Main\EO_User_Collection fillModifiedByUser()
	 * @method \Bitrix\Main\EO_User[] getCreatedByUserList()
	 * @method \Bitrix\Iblock\Elements\EO_ElementNews_Collection getCreatedByUserCollection()
	 * @method \Bitrix\Main\EO_User_Collection fillCreatedByUser()
	 * @method \Bitrix\Main\EO_User[] getWfLockedByUserList()
	 * @method \Bitrix\Iblock\Elements\EO_ElementNews_Collection getWfLockedByUserCollection()
	 * @method \Bitrix\Main\EO_User_Collection fillWfLockedByUser()
	 * @method \Bitrix\Iblock\EO_Section_Collection[] getSectionsList()
	 * @method \Bitrix\Iblock\EO_Section_Collection getSectionsCollection()
	 * @method \Bitrix\Iblock\EO_Section_Collection fillSections()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty5[] getUrlList()
	 * @method \Bitrix\Iblock\Elements\EO_ElementNews_Collection getUrlCollection()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty5_Collection fillUrl()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty6[] getContentPlatformList()
	 * @method \Bitrix\Iblock\Elements\EO_ElementNews_Collection getContentPlatformCollection()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty6_Collection fillContentPlatform()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty7_Collection[] getTickerList()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty7_Collection getTickerCollection()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty7_Collection fillTicker()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty10[] getNeedEstimationList()
	 * @method \Bitrix\Iblock\Elements\EO_ElementNews_Collection getNeedEstimationCollection()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty10_Collection fillNeedEstimation()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty11[] getEstimatedList()
	 * @method \Bitrix\Iblock\Elements\EO_ElementNews_Collection getEstimatedCollection()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty11_Collection fillEstimated()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty14[] getCntEstimationsList()
	 * @method \Bitrix\Iblock\Elements\EO_ElementNews_Collection getCntEstimationsCollection()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty14_Collection fillCntEstimations()
	 *
	 * Common methods:
	 * ---------------
	 *
	 * @property-read \Bitrix\Main\ORM\Entity $entity
	 * @method void add(\Bitrix\Iblock\Elements\EO_ElementNews $object)
	 * @method bool has(\Bitrix\Iblock\Elements\EO_ElementNews $object)
	 * @method bool hasByPrimary($primary)
	 * @method \Bitrix\Iblock\Elements\EO_ElementNews getByPrimary($primary)
	 * @method \Bitrix\Iblock\Elements\EO_ElementNews[] getAll()
	 * @method bool remove(\Bitrix\Iblock\Elements\EO_ElementNews $object)
	 * @method void removeByPrimary($primary)
	 * @method array|\Bitrix\Main\ORM\Objectify\Collection|null fill($fields = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL) flag or array of field names
	 * @method static \Bitrix\Iblock\Elements\EO_ElementNews_Collection wakeUp($data)
	 * @method \Bitrix\Main\ORM\Data\Result save($ignoreEvents = false)
	 * @method void offsetSet() ArrayAccess
	 * @method void offsetExists() ArrayAccess
	 * @method void offsetUnset() ArrayAccess
	 * @method void offsetGet() ArrayAccess
	 * @method void rewind() Iterator
	 * @method \Bitrix\Iblock\Elements\EO_ElementNews current() Iterator
	 * @method mixed key() Iterator
	 * @method void next() Iterator
	 * @method bool valid() Iterator
	 * @method int count() Countable
	 * @method \Bitrix\Iblock\Elements\EO_ElementNews_Collection merge(?\Bitrix\Iblock\Elements\EO_ElementNews_Collection $collection)
	 * @method bool isEmpty()
	 * @method array collectValues(int $valuesType = \Bitrix\Main\ORM\Objectify\Values::ALL, int $fieldsMask = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL, bool $recursive = false)
	 */
	class EO_ElementNews_Collection implements \ArrayAccess, \Iterator, \Countable {
		/* @var \Bitrix\Iblock\Elements\ElementNewsTable */
		static public $dataClass = '\Bitrix\Iblock\Elements\ElementNewsTable';
	}
}
namespace Bitrix\Iblock\Elements {
	/**
	 * @method static \Bitrix\Iblock\ORM\Query query()
	 * @method static EO_ElementNews_Result getByPrimary($primary, array $parameters = [])
	 * @method static EO_ElementNews_Result getById($id)
	 * @method static EO_ElementNews_Result getList(array $parameters = [])
	 * @method static EO_ElementNews_Entity getEntity()
	 * @method static \Bitrix\Iblock\Elements\EO_ElementNews createObject($setDefaultValues = true)
	 * @method static \Bitrix\Iblock\Elements\EO_ElementNews_Collection createCollection()
	 * @method static \Bitrix\Iblock\Elements\EO_ElementNews wakeUpObject($row)
	 * @method static \Bitrix\Iblock\Elements\EO_ElementNews_Collection wakeUpCollection($rows)
	 */
	class ElementNewsTable extends \Bitrix\Main\ORM\Data\DataManager {}
	/**
	 * Common methods:
	 * ---------------
	 *
	 * @method EO_ElementNews_Result exec()
	 * @method \Bitrix\Iblock\Elements\EO_ElementNews fetchObject()
	 * @method \Bitrix\Iblock\Elements\EO_ElementNews_Collection fetchCollection()
	 */
	class EO_ElementNews_Query extends \Bitrix\Main\ORM\Query\Query {}
	/**
	 * @method \Bitrix\Iblock\Elements\EO_ElementNews fetchObject()
	 * @method \Bitrix\Iblock\Elements\EO_ElementNews_Collection fetchCollection()
	 */
	class EO_ElementNews_Result extends \Bitrix\Main\ORM\Query\Result {}
	/**
	 * @method \Bitrix\Iblock\Elements\EO_ElementNews createObject($setDefaultValues = true)
	 * @method \Bitrix\Iblock\Elements\EO_ElementNews_Collection createCollection()
	 * @method \Bitrix\Iblock\Elements\EO_ElementNews wakeUpObject($row)
	 * @method \Bitrix\Iblock\Elements\EO_ElementNews_Collection wakeUpCollection($rows)
	 */
	class EO_ElementNews_Entity extends \Bitrix\Main\ORM\Entity {}
}
/* ORMENTITYANNOTATION:Bitrix\Iblock\Elements\IblockProperty5Table */
namespace Bitrix\Iblock\Elements {
	/**
	 * EO_IblockProperty5
	 * @see \Bitrix\Iblock\Elements\IblockProperty5Table
	 *
	 * Custom methods:
	 * ---------------
	 *
	 * @method \int getIblockElementId()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty5 setIblockElementId(\int|\Bitrix\Main\DB\SqlExpression $iblockElementId)
	 * @method bool hasIblockElementId()
	 * @method bool isIblockElementIdFilled()
	 * @method bool isIblockElementIdChanged()
	 * @method \string getValue()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty5 setValue(\string|\Bitrix\Main\DB\SqlExpression $value)
	 * @method bool hasValue()
	 * @method bool isValueFilled()
	 * @method bool isValueChanged()
	 * @method \string remindActualValue()
	 * @method \string requireValue()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty5 resetValue()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty5 unsetValue()
	 * @method \string fillValue()
	 *
	 * Common methods:
	 * ---------------
	 *
	 * @property-read \Bitrix\Main\ORM\Entity $entity
	 * @property-read array $primary
	 * @property-read int $state @see \Bitrix\Main\ORM\Objectify\State
	 * @property-read \Bitrix\Main\Type\Dictionary $customData
	 * @property \Bitrix\Main\Authentication\Context $authContext
	 * @method mixed get($fieldName)
	 * @method mixed remindActual($fieldName)
	 * @method mixed require($fieldName)
	 * @method bool has($fieldName)
	 * @method bool isFilled($fieldName)
	 * @method bool isChanged($fieldName)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty5 set($fieldName, $value)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty5 reset($fieldName)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty5 unset($fieldName)
	 * @method void addTo($fieldName, $value)
	 * @method void removeFrom($fieldName, $value)
	 * @method void removeAll($fieldName)
	 * @method \Bitrix\Main\ORM\Data\Result delete()
	 * @method mixed fill($fields = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL) flag or array of field names
	 * @method mixed[] collectValues($valuesType = \Bitrix\Main\ORM\Objectify\Values::ALL, $fieldsMask = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL)
	 * @method \Bitrix\Main\ORM\Data\AddResult|\Bitrix\Main\ORM\Data\UpdateResult|\Bitrix\Main\ORM\Data\Result save()
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty5 wakeUp($data)
	 */
	class EO_IblockProperty5 {
		/* @var \Bitrix\Iblock\Elements\IblockProperty5Table */
		static public $dataClass = '\Bitrix\Iblock\Elements\IblockProperty5Table';
		/**
		 * @param bool|array $setDefaultValues
		 */
		public function __construct($setDefaultValues = true) {}
	}
}
namespace Bitrix\Iblock\Elements {
	/**
	 * EO_IblockProperty5_Collection
	 *
	 * Custom methods:
	 * ---------------
	 *
	 * @method \int[] getIblockElementIdList()
	 * @method \string[] getValueList()
	 * @method \string[] fillValue()
	 *
	 * Common methods:
	 * ---------------
	 *
	 * @property-read \Bitrix\Main\ORM\Entity $entity
	 * @method void add(\Bitrix\Iblock\Elements\EO_IblockProperty5 $object)
	 * @method bool has(\Bitrix\Iblock\Elements\EO_IblockProperty5 $object)
	 * @method bool hasByPrimary($primary)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty5 getByPrimary($primary)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty5[] getAll()
	 * @method bool remove(\Bitrix\Iblock\Elements\EO_IblockProperty5 $object)
	 * @method void removeByPrimary($primary)
	 * @method array|\Bitrix\Main\ORM\Objectify\Collection|null fill($fields = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL) flag or array of field names
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty5_Collection wakeUp($data)
	 * @method \Bitrix\Main\ORM\Data\Result save($ignoreEvents = false)
	 * @method void offsetSet() ArrayAccess
	 * @method void offsetExists() ArrayAccess
	 * @method void offsetUnset() ArrayAccess
	 * @method void offsetGet() ArrayAccess
	 * @method void rewind() Iterator
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty5 current() Iterator
	 * @method mixed key() Iterator
	 * @method void next() Iterator
	 * @method bool valid() Iterator
	 * @method int count() Countable
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty5_Collection merge(?\Bitrix\Iblock\Elements\EO_IblockProperty5_Collection $collection)
	 * @method bool isEmpty()
	 * @method array collectValues(int $valuesType = \Bitrix\Main\ORM\Objectify\Values::ALL, int $fieldsMask = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL, bool $recursive = false)
	 */
	class EO_IblockProperty5_Collection implements \ArrayAccess, \Iterator, \Countable {
		/* @var \Bitrix\Iblock\Elements\IblockProperty5Table */
		static public $dataClass = '\Bitrix\Iblock\Elements\IblockProperty5Table';
	}
}
namespace Bitrix\Iblock\Elements {
	/**
	 * @method static EO_IblockProperty5_Query query()
	 * @method static EO_IblockProperty5_Result getByPrimary($primary, array $parameters = [])
	 * @method static EO_IblockProperty5_Result getById($id)
	 * @method static EO_IblockProperty5_Result getList(array $parameters = [])
	 * @method static EO_IblockProperty5_Entity getEntity()
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty5 createObject($setDefaultValues = true)
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty5_Collection createCollection()
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty5 wakeUpObject($row)
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty5_Collection wakeUpCollection($rows)
	 */
	class IblockProperty5Table extends \Bitrix\Main\ORM\Data\DataManager {}
	/**
	 * Common methods:
	 * ---------------
	 *
	 * @method EO_IblockProperty5_Result exec()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty5 fetchObject()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty5_Collection fetchCollection()
	 */
	class EO_IblockProperty5_Query extends \Bitrix\Main\ORM\Query\Query {}
	/**
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty5 fetchObject()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty5_Collection fetchCollection()
	 */
	class EO_IblockProperty5_Result extends \Bitrix\Main\ORM\Query\Result {}
	/**
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty5 createObject($setDefaultValues = true)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty5_Collection createCollection()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty5 wakeUpObject($row)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty5_Collection wakeUpCollection($rows)
	 */
	class EO_IblockProperty5_Entity extends \Bitrix\Main\ORM\Entity {}
}
/* ORMENTITYANNOTATION:Bitrix\Iblock\Elements\IblockProperty6Table */
namespace Bitrix\Iblock\Elements {
	/**
	 * EO_IblockProperty6
	 * @see \Bitrix\Iblock\Elements\IblockProperty6Table
	 *
	 * Custom methods:
	 * ---------------
	 *
	 * @method \int getIblockElementId()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty6 setIblockElementId(\int|\Bitrix\Main\DB\SqlExpression $iblockElementId)
	 * @method bool hasIblockElementId()
	 * @method bool isIblockElementIdFilled()
	 * @method bool isIblockElementIdChanged()
	 * @method \int getValue()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty6 setValue(\int|\Bitrix\Main\DB\SqlExpression $value)
	 * @method bool hasValue()
	 * @method bool isValueFilled()
	 * @method bool isValueChanged()
	 * @method \int remindActualValue()
	 * @method \int requireValue()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty6 resetValue()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty6 unsetValue()
	 * @method \int fillValue()
	 * @method \Bitrix\Iblock\EO_Section getSection()
	 * @method \Bitrix\Iblock\EO_Section remindActualSection()
	 * @method \Bitrix\Iblock\EO_Section requireSection()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty6 setSection(\Bitrix\Iblock\EO_Section $object)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty6 resetSection()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty6 unsetSection()
	 * @method bool hasSection()
	 * @method bool isSectionFilled()
	 * @method bool isSectionChanged()
	 * @method \Bitrix\Iblock\EO_Section fillSection()
	 *
	 * Common methods:
	 * ---------------
	 *
	 * @property-read \Bitrix\Main\ORM\Entity $entity
	 * @property-read array $primary
	 * @property-read int $state @see \Bitrix\Main\ORM\Objectify\State
	 * @property-read \Bitrix\Main\Type\Dictionary $customData
	 * @property \Bitrix\Main\Authentication\Context $authContext
	 * @method mixed get($fieldName)
	 * @method mixed remindActual($fieldName)
	 * @method mixed require($fieldName)
	 * @method bool has($fieldName)
	 * @method bool isFilled($fieldName)
	 * @method bool isChanged($fieldName)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty6 set($fieldName, $value)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty6 reset($fieldName)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty6 unset($fieldName)
	 * @method void addTo($fieldName, $value)
	 * @method void removeFrom($fieldName, $value)
	 * @method void removeAll($fieldName)
	 * @method \Bitrix\Main\ORM\Data\Result delete()
	 * @method mixed fill($fields = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL) flag or array of field names
	 * @method mixed[] collectValues($valuesType = \Bitrix\Main\ORM\Objectify\Values::ALL, $fieldsMask = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL)
	 * @method \Bitrix\Main\ORM\Data\AddResult|\Bitrix\Main\ORM\Data\UpdateResult|\Bitrix\Main\ORM\Data\Result save()
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty6 wakeUp($data)
	 */
	class EO_IblockProperty6 {
		/* @var \Bitrix\Iblock\Elements\IblockProperty6Table */
		static public $dataClass = '\Bitrix\Iblock\Elements\IblockProperty6Table';
		/**
		 * @param bool|array $setDefaultValues
		 */
		public function __construct($setDefaultValues = true) {}
	}
}
namespace Bitrix\Iblock\Elements {
	/**
	 * EO_IblockProperty6_Collection
	 *
	 * Custom methods:
	 * ---------------
	 *
	 * @method \int[] getIblockElementIdList()
	 * @method \int[] getValueList()
	 * @method \int[] fillValue()
	 * @method \Bitrix\Iblock\EO_Section[] getSectionList()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty6_Collection getSectionCollection()
	 * @method \Bitrix\Iblock\EO_Section_Collection fillSection()
	 *
	 * Common methods:
	 * ---------------
	 *
	 * @property-read \Bitrix\Main\ORM\Entity $entity
	 * @method void add(\Bitrix\Iblock\Elements\EO_IblockProperty6 $object)
	 * @method bool has(\Bitrix\Iblock\Elements\EO_IblockProperty6 $object)
	 * @method bool hasByPrimary($primary)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty6 getByPrimary($primary)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty6[] getAll()
	 * @method bool remove(\Bitrix\Iblock\Elements\EO_IblockProperty6 $object)
	 * @method void removeByPrimary($primary)
	 * @method array|\Bitrix\Main\ORM\Objectify\Collection|null fill($fields = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL) flag or array of field names
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty6_Collection wakeUp($data)
	 * @method \Bitrix\Main\ORM\Data\Result save($ignoreEvents = false)
	 * @method void offsetSet() ArrayAccess
	 * @method void offsetExists() ArrayAccess
	 * @method void offsetUnset() ArrayAccess
	 * @method void offsetGet() ArrayAccess
	 * @method void rewind() Iterator
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty6 current() Iterator
	 * @method mixed key() Iterator
	 * @method void next() Iterator
	 * @method bool valid() Iterator
	 * @method int count() Countable
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty6_Collection merge(?\Bitrix\Iblock\Elements\EO_IblockProperty6_Collection $collection)
	 * @method bool isEmpty()
	 * @method array collectValues(int $valuesType = \Bitrix\Main\ORM\Objectify\Values::ALL, int $fieldsMask = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL, bool $recursive = false)
	 */
	class EO_IblockProperty6_Collection implements \ArrayAccess, \Iterator, \Countable {
		/* @var \Bitrix\Iblock\Elements\IblockProperty6Table */
		static public $dataClass = '\Bitrix\Iblock\Elements\IblockProperty6Table';
	}
}
namespace Bitrix\Iblock\Elements {
	/**
	 * @method static EO_IblockProperty6_Query query()
	 * @method static EO_IblockProperty6_Result getByPrimary($primary, array $parameters = [])
	 * @method static EO_IblockProperty6_Result getById($id)
	 * @method static EO_IblockProperty6_Result getList(array $parameters = [])
	 * @method static EO_IblockProperty6_Entity getEntity()
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty6 createObject($setDefaultValues = true)
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty6_Collection createCollection()
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty6 wakeUpObject($row)
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty6_Collection wakeUpCollection($rows)
	 */
	class IblockProperty6Table extends \Bitrix\Main\ORM\Data\DataManager {}
	/**
	 * Common methods:
	 * ---------------
	 *
	 * @method EO_IblockProperty6_Result exec()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty6 fetchObject()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty6_Collection fetchCollection()
	 */
	class EO_IblockProperty6_Query extends \Bitrix\Main\ORM\Query\Query {}
	/**
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty6 fetchObject()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty6_Collection fetchCollection()
	 */
	class EO_IblockProperty6_Result extends \Bitrix\Main\ORM\Query\Result {}
	/**
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty6 createObject($setDefaultValues = true)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty6_Collection createCollection()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty6 wakeUpObject($row)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty6_Collection wakeUpCollection($rows)
	 */
	class EO_IblockProperty6_Entity extends \Bitrix\Main\ORM\Entity {}
}
/* ORMENTITYANNOTATION:Bitrix\Iblock\Elements\IblockProperty7Table */
namespace Bitrix\Iblock\Elements {
	/**
	 * EO_IblockProperty7
	 * @see \Bitrix\Iblock\Elements\IblockProperty7Table
	 *
	 * Custom methods:
	 * ---------------
	 *
	 * @method \int getId()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty7 setId(\int|\Bitrix\Main\DB\SqlExpression $id)
	 * @method bool hasId()
	 * @method bool isIdFilled()
	 * @method bool isIdChanged()
	 * @method \int getIblockElementId()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty7 setIblockElementId(\int|\Bitrix\Main\DB\SqlExpression $iblockElementId)
	 * @method bool hasIblockElementId()
	 * @method bool isIblockElementIdFilled()
	 * @method bool isIblockElementIdChanged()
	 * @method \int remindActualIblockElementId()
	 * @method \int requireIblockElementId()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty7 resetIblockElementId()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty7 unsetIblockElementId()
	 * @method \int fillIblockElementId()
	 * @method \int getIblockPropertyId()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty7 setIblockPropertyId(\int|\Bitrix\Main\DB\SqlExpression $iblockPropertyId)
	 * @method bool hasIblockPropertyId()
	 * @method bool isIblockPropertyIdFilled()
	 * @method bool isIblockPropertyIdChanged()
	 * @method \int remindActualIblockPropertyId()
	 * @method \int requireIblockPropertyId()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty7 resetIblockPropertyId()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty7 unsetIblockPropertyId()
	 * @method \int fillIblockPropertyId()
	 * @method \int getValue()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty7 setValue(\int|\Bitrix\Main\DB\SqlExpression $value)
	 * @method bool hasValue()
	 * @method bool isValueFilled()
	 * @method bool isValueChanged()
	 * @method \int remindActualValue()
	 * @method \int requireValue()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty7 resetValue()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty7 unsetValue()
	 * @method \int fillValue()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTickers getElement()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTickers remindActualElement()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTickers requireElement()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty7 setElement(\Bitrix\Iblock\Elements\EO_ElementTickers $object)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty7 resetElement()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty7 unsetElement()
	 * @method bool hasElement()
	 * @method bool isElementFilled()
	 * @method bool isElementChanged()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTickers fillElement()
	 * @method \string getIblockGenericValue()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty7 setIblockGenericValue(\string|\Bitrix\Main\DB\SqlExpression $iblockGenericValue)
	 * @method bool hasIblockGenericValue()
	 * @method bool isIblockGenericValueFilled()
	 * @method bool isIblockGenericValueChanged()
	 * @method \string remindActualIblockGenericValue()
	 * @method \string requireIblockGenericValue()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty7 resetIblockGenericValue()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty7 unsetIblockGenericValue()
	 * @method \string fillIblockGenericValue()
	 * @method \Bitrix\Iblock\Elements\EO_ElementNews getSrcElement()
	 * @method \Bitrix\Iblock\Elements\EO_ElementNews remindActualSrcElement()
	 * @method \Bitrix\Iblock\Elements\EO_ElementNews requireSrcElement()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty7 setSrcElement(\Bitrix\Iblock\Elements\EO_ElementNews $object)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty7 resetSrcElement()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty7 unsetSrcElement()
	 * @method bool hasSrcElement()
	 * @method bool isSrcElementFilled()
	 * @method bool isSrcElementChanged()
	 * @method \Bitrix\Iblock\Elements\EO_ElementNews fillSrcElement()
	 *
	 * Common methods:
	 * ---------------
	 *
	 * @property-read \Bitrix\Main\ORM\Entity $entity
	 * @property-read array $primary
	 * @property-read int $state @see \Bitrix\Main\ORM\Objectify\State
	 * @property-read \Bitrix\Main\Type\Dictionary $customData
	 * @property \Bitrix\Main\Authentication\Context $authContext
	 * @method mixed get($fieldName)
	 * @method mixed remindActual($fieldName)
	 * @method mixed require($fieldName)
	 * @method bool has($fieldName)
	 * @method bool isFilled($fieldName)
	 * @method bool isChanged($fieldName)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty7 set($fieldName, $value)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty7 reset($fieldName)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty7 unset($fieldName)
	 * @method void addTo($fieldName, $value)
	 * @method void removeFrom($fieldName, $value)
	 * @method void removeAll($fieldName)
	 * @method \Bitrix\Main\ORM\Data\Result delete()
	 * @method mixed fill($fields = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL) flag or array of field names
	 * @method mixed[] collectValues($valuesType = \Bitrix\Main\ORM\Objectify\Values::ALL, $fieldsMask = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL)
	 * @method \Bitrix\Main\ORM\Data\AddResult|\Bitrix\Main\ORM\Data\UpdateResult|\Bitrix\Main\ORM\Data\Result save()
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty7 wakeUp($data)
	 */
	class EO_IblockProperty7 {
		/* @var \Bitrix\Iblock\Elements\IblockProperty7Table */
		static public $dataClass = '\Bitrix\Iblock\Elements\IblockProperty7Table';
		/**
		 * @param bool|array $setDefaultValues
		 */
		public function __construct($setDefaultValues = true) {}
	}
}
namespace Bitrix\Iblock\Elements {
	/**
	 * EO_IblockProperty7_Collection
	 *
	 * Custom methods:
	 * ---------------
	 *
	 * @method \int[] getIdList()
	 * @method \int[] getIblockElementIdList()
	 * @method \int[] fillIblockElementId()
	 * @method \int[] getIblockPropertyIdList()
	 * @method \int[] fillIblockPropertyId()
	 * @method \int[] getValueList()
	 * @method \int[] fillValue()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTickers[] getElementList()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty7_Collection getElementCollection()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTickers_Collection fillElement()
	 * @method \string[] getIblockGenericValueList()
	 * @method \string[] fillIblockGenericValue()
	 * @method \Bitrix\Iblock\Elements\EO_ElementNews[] getSrcElementList()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty7_Collection getSrcElementCollection()
	 * @method \Bitrix\Iblock\Elements\EO_ElementNews_Collection fillSrcElement()
	 *
	 * Common methods:
	 * ---------------
	 *
	 * @property-read \Bitrix\Main\ORM\Entity $entity
	 * @method void add(\Bitrix\Iblock\Elements\EO_IblockProperty7 $object)
	 * @method bool has(\Bitrix\Iblock\Elements\EO_IblockProperty7 $object)
	 * @method bool hasByPrimary($primary)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty7 getByPrimary($primary)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty7[] getAll()
	 * @method bool remove(\Bitrix\Iblock\Elements\EO_IblockProperty7 $object)
	 * @method void removeByPrimary($primary)
	 * @method array|\Bitrix\Main\ORM\Objectify\Collection|null fill($fields = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL) flag or array of field names
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty7_Collection wakeUp($data)
	 * @method \Bitrix\Main\ORM\Data\Result save($ignoreEvents = false)
	 * @method void offsetSet() ArrayAccess
	 * @method void offsetExists() ArrayAccess
	 * @method void offsetUnset() ArrayAccess
	 * @method void offsetGet() ArrayAccess
	 * @method void rewind() Iterator
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty7 current() Iterator
	 * @method mixed key() Iterator
	 * @method void next() Iterator
	 * @method bool valid() Iterator
	 * @method int count() Countable
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty7_Collection merge(?\Bitrix\Iblock\Elements\EO_IblockProperty7_Collection $collection)
	 * @method bool isEmpty()
	 * @method array collectValues(int $valuesType = \Bitrix\Main\ORM\Objectify\Values::ALL, int $fieldsMask = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL, bool $recursive = false)
	 */
	class EO_IblockProperty7_Collection implements \ArrayAccess, \Iterator, \Countable {
		/* @var \Bitrix\Iblock\Elements\IblockProperty7Table */
		static public $dataClass = '\Bitrix\Iblock\Elements\IblockProperty7Table';
	}
}
namespace Bitrix\Iblock\Elements {
	/**
	 * @method static EO_IblockProperty7_Query query()
	 * @method static EO_IblockProperty7_Result getByPrimary($primary, array $parameters = [])
	 * @method static EO_IblockProperty7_Result getById($id)
	 * @method static EO_IblockProperty7_Result getList(array $parameters = [])
	 * @method static EO_IblockProperty7_Entity getEntity()
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty7 createObject($setDefaultValues = true)
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty7_Collection createCollection()
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty7 wakeUpObject($row)
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty7_Collection wakeUpCollection($rows)
	 */
	class IblockProperty7Table extends \Bitrix\Main\ORM\Data\DataManager {}
	/**
	 * Common methods:
	 * ---------------
	 *
	 * @method EO_IblockProperty7_Result exec()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty7 fetchObject()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty7_Collection fetchCollection()
	 */
	class EO_IblockProperty7_Query extends \Bitrix\Main\ORM\Query\Query {}
	/**
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty7 fetchObject()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty7_Collection fetchCollection()
	 */
	class EO_IblockProperty7_Result extends \Bitrix\Main\ORM\Query\Result {}
	/**
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty7 createObject($setDefaultValues = true)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty7_Collection createCollection()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty7 wakeUpObject($row)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty7_Collection wakeUpCollection($rows)
	 */
	class EO_IblockProperty7_Entity extends \Bitrix\Main\ORM\Entity {}
}
/* ORMENTITYANNOTATION:Bitrix\Iblock\Elements\ElementTickersTable */
namespace Bitrix\Iblock\Elements {
	/**
	 * EO_ElementTickers
	 * @see \Bitrix\Iblock\Elements\ElementTickersTable
	 *
	 * Custom methods:
	 * ---------------
	 *
	 * @method \int getId()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTickers setId(\int|\Bitrix\Main\DB\SqlExpression $id)
	 * @method bool hasId()
	 * @method bool isIdFilled()
	 * @method bool isIdChanged()
	 * @method \Bitrix\Main\Type\DateTime getTimestampX()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTickers setTimestampX(\Bitrix\Main\Type\DateTime|\Bitrix\Main\DB\SqlExpression $timestampX)
	 * @method bool hasTimestampX()
	 * @method bool isTimestampXFilled()
	 * @method bool isTimestampXChanged()
	 * @method \Bitrix\Main\Type\DateTime remindActualTimestampX()
	 * @method \Bitrix\Main\Type\DateTime requireTimestampX()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTickers resetTimestampX()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTickers unsetTimestampX()
	 * @method \Bitrix\Main\Type\DateTime fillTimestampX()
	 * @method \int getModifiedBy()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTickers setModifiedBy(\int|\Bitrix\Main\DB\SqlExpression $modifiedBy)
	 * @method bool hasModifiedBy()
	 * @method bool isModifiedByFilled()
	 * @method bool isModifiedByChanged()
	 * @method \int remindActualModifiedBy()
	 * @method \int requireModifiedBy()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTickers resetModifiedBy()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTickers unsetModifiedBy()
	 * @method \int fillModifiedBy()
	 * @method \Bitrix\Main\Type\DateTime getDateCreate()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTickers setDateCreate(\Bitrix\Main\Type\DateTime|\Bitrix\Main\DB\SqlExpression $dateCreate)
	 * @method bool hasDateCreate()
	 * @method bool isDateCreateFilled()
	 * @method bool isDateCreateChanged()
	 * @method \Bitrix\Main\Type\DateTime remindActualDateCreate()
	 * @method \Bitrix\Main\Type\DateTime requireDateCreate()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTickers resetDateCreate()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTickers unsetDateCreate()
	 * @method \Bitrix\Main\Type\DateTime fillDateCreate()
	 * @method \int getCreatedBy()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTickers setCreatedBy(\int|\Bitrix\Main\DB\SqlExpression $createdBy)
	 * @method bool hasCreatedBy()
	 * @method bool isCreatedByFilled()
	 * @method bool isCreatedByChanged()
	 * @method \int remindActualCreatedBy()
	 * @method \int requireCreatedBy()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTickers resetCreatedBy()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTickers unsetCreatedBy()
	 * @method \int fillCreatedBy()
	 * @method \int getIblockId()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTickers setIblockId(\int|\Bitrix\Main\DB\SqlExpression $iblockId)
	 * @method bool hasIblockId()
	 * @method bool isIblockIdFilled()
	 * @method bool isIblockIdChanged()
	 * @method \int remindActualIblockId()
	 * @method \int requireIblockId()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTickers resetIblockId()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTickers unsetIblockId()
	 * @method \int fillIblockId()
	 * @method \int getIblockSectionId()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTickers setIblockSectionId(\int|\Bitrix\Main\DB\SqlExpression $iblockSectionId)
	 * @method bool hasIblockSectionId()
	 * @method bool isIblockSectionIdFilled()
	 * @method bool isIblockSectionIdChanged()
	 * @method \int remindActualIblockSectionId()
	 * @method \int requireIblockSectionId()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTickers resetIblockSectionId()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTickers unsetIblockSectionId()
	 * @method \int fillIblockSectionId()
	 * @method \boolean getActive()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTickers setActive(\boolean|\Bitrix\Main\DB\SqlExpression $active)
	 * @method bool hasActive()
	 * @method bool isActiveFilled()
	 * @method bool isActiveChanged()
	 * @method \boolean remindActualActive()
	 * @method \boolean requireActive()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTickers resetActive()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTickers unsetActive()
	 * @method \boolean fillActive()
	 * @method \Bitrix\Main\Type\DateTime getActiveFrom()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTickers setActiveFrom(\Bitrix\Main\Type\DateTime|\Bitrix\Main\DB\SqlExpression $activeFrom)
	 * @method bool hasActiveFrom()
	 * @method bool isActiveFromFilled()
	 * @method bool isActiveFromChanged()
	 * @method \Bitrix\Main\Type\DateTime remindActualActiveFrom()
	 * @method \Bitrix\Main\Type\DateTime requireActiveFrom()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTickers resetActiveFrom()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTickers unsetActiveFrom()
	 * @method \Bitrix\Main\Type\DateTime fillActiveFrom()
	 * @method \Bitrix\Main\Type\DateTime getActiveTo()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTickers setActiveTo(\Bitrix\Main\Type\DateTime|\Bitrix\Main\DB\SqlExpression $activeTo)
	 * @method bool hasActiveTo()
	 * @method bool isActiveToFilled()
	 * @method bool isActiveToChanged()
	 * @method \Bitrix\Main\Type\DateTime remindActualActiveTo()
	 * @method \Bitrix\Main\Type\DateTime requireActiveTo()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTickers resetActiveTo()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTickers unsetActiveTo()
	 * @method \Bitrix\Main\Type\DateTime fillActiveTo()
	 * @method \int getSort()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTickers setSort(\int|\Bitrix\Main\DB\SqlExpression $sort)
	 * @method bool hasSort()
	 * @method bool isSortFilled()
	 * @method bool isSortChanged()
	 * @method \int remindActualSort()
	 * @method \int requireSort()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTickers resetSort()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTickers unsetSort()
	 * @method \int fillSort()
	 * @method \string getName()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTickers setName(\string|\Bitrix\Main\DB\SqlExpression $name)
	 * @method bool hasName()
	 * @method bool isNameFilled()
	 * @method bool isNameChanged()
	 * @method \string remindActualName()
	 * @method \string requireName()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTickers resetName()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTickers unsetName()
	 * @method \string fillName()
	 * @method \int getPreviewPicture()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTickers setPreviewPicture(\int|\Bitrix\Main\DB\SqlExpression $previewPicture)
	 * @method bool hasPreviewPicture()
	 * @method bool isPreviewPictureFilled()
	 * @method bool isPreviewPictureChanged()
	 * @method \int remindActualPreviewPicture()
	 * @method \int requirePreviewPicture()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTickers resetPreviewPicture()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTickers unsetPreviewPicture()
	 * @method \int fillPreviewPicture()
	 * @method \string getPreviewText()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTickers setPreviewText(\string|\Bitrix\Main\DB\SqlExpression $previewText)
	 * @method bool hasPreviewText()
	 * @method bool isPreviewTextFilled()
	 * @method bool isPreviewTextChanged()
	 * @method \string remindActualPreviewText()
	 * @method \string requirePreviewText()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTickers resetPreviewText()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTickers unsetPreviewText()
	 * @method \string fillPreviewText()
	 * @method \string getPreviewTextType()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTickers setPreviewTextType(\string|\Bitrix\Main\DB\SqlExpression $previewTextType)
	 * @method bool hasPreviewTextType()
	 * @method bool isPreviewTextTypeFilled()
	 * @method bool isPreviewTextTypeChanged()
	 * @method \string remindActualPreviewTextType()
	 * @method \string requirePreviewTextType()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTickers resetPreviewTextType()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTickers unsetPreviewTextType()
	 * @method \string fillPreviewTextType()
	 * @method \int getDetailPicture()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTickers setDetailPicture(\int|\Bitrix\Main\DB\SqlExpression $detailPicture)
	 * @method bool hasDetailPicture()
	 * @method bool isDetailPictureFilled()
	 * @method bool isDetailPictureChanged()
	 * @method \int remindActualDetailPicture()
	 * @method \int requireDetailPicture()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTickers resetDetailPicture()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTickers unsetDetailPicture()
	 * @method \int fillDetailPicture()
	 * @method \string getDetailText()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTickers setDetailText(\string|\Bitrix\Main\DB\SqlExpression $detailText)
	 * @method bool hasDetailText()
	 * @method bool isDetailTextFilled()
	 * @method bool isDetailTextChanged()
	 * @method \string remindActualDetailText()
	 * @method \string requireDetailText()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTickers resetDetailText()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTickers unsetDetailText()
	 * @method \string fillDetailText()
	 * @method \string getDetailTextType()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTickers setDetailTextType(\string|\Bitrix\Main\DB\SqlExpression $detailTextType)
	 * @method bool hasDetailTextType()
	 * @method bool isDetailTextTypeFilled()
	 * @method bool isDetailTextTypeChanged()
	 * @method \string remindActualDetailTextType()
	 * @method \string requireDetailTextType()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTickers resetDetailTextType()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTickers unsetDetailTextType()
	 * @method \string fillDetailTextType()
	 * @method \string getSearchableContent()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTickers setSearchableContent(\string|\Bitrix\Main\DB\SqlExpression $searchableContent)
	 * @method bool hasSearchableContent()
	 * @method bool isSearchableContentFilled()
	 * @method bool isSearchableContentChanged()
	 * @method \string remindActualSearchableContent()
	 * @method \string requireSearchableContent()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTickers resetSearchableContent()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTickers unsetSearchableContent()
	 * @method \string fillSearchableContent()
	 * @method \int getWfStatusId()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTickers setWfStatusId(\int|\Bitrix\Main\DB\SqlExpression $wfStatusId)
	 * @method bool hasWfStatusId()
	 * @method bool isWfStatusIdFilled()
	 * @method bool isWfStatusIdChanged()
	 * @method \int remindActualWfStatusId()
	 * @method \int requireWfStatusId()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTickers resetWfStatusId()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTickers unsetWfStatusId()
	 * @method \int fillWfStatusId()
	 * @method \int getWfParentElementId()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTickers setWfParentElementId(\int|\Bitrix\Main\DB\SqlExpression $wfParentElementId)
	 * @method bool hasWfParentElementId()
	 * @method bool isWfParentElementIdFilled()
	 * @method bool isWfParentElementIdChanged()
	 * @method \int remindActualWfParentElementId()
	 * @method \int requireWfParentElementId()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTickers resetWfParentElementId()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTickers unsetWfParentElementId()
	 * @method \int fillWfParentElementId()
	 * @method \string getWfNew()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTickers setWfNew(\string|\Bitrix\Main\DB\SqlExpression $wfNew)
	 * @method bool hasWfNew()
	 * @method bool isWfNewFilled()
	 * @method bool isWfNewChanged()
	 * @method \string remindActualWfNew()
	 * @method \string requireWfNew()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTickers resetWfNew()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTickers unsetWfNew()
	 * @method \string fillWfNew()
	 * @method \int getWfLockedBy()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTickers setWfLockedBy(\int|\Bitrix\Main\DB\SqlExpression $wfLockedBy)
	 * @method bool hasWfLockedBy()
	 * @method bool isWfLockedByFilled()
	 * @method bool isWfLockedByChanged()
	 * @method \int remindActualWfLockedBy()
	 * @method \int requireWfLockedBy()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTickers resetWfLockedBy()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTickers unsetWfLockedBy()
	 * @method \int fillWfLockedBy()
	 * @method \Bitrix\Main\Type\DateTime getWfDateLock()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTickers setWfDateLock(\Bitrix\Main\Type\DateTime|\Bitrix\Main\DB\SqlExpression $wfDateLock)
	 * @method bool hasWfDateLock()
	 * @method bool isWfDateLockFilled()
	 * @method bool isWfDateLockChanged()
	 * @method \Bitrix\Main\Type\DateTime remindActualWfDateLock()
	 * @method \Bitrix\Main\Type\DateTime requireWfDateLock()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTickers resetWfDateLock()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTickers unsetWfDateLock()
	 * @method \Bitrix\Main\Type\DateTime fillWfDateLock()
	 * @method \string getWfComments()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTickers setWfComments(\string|\Bitrix\Main\DB\SqlExpression $wfComments)
	 * @method bool hasWfComments()
	 * @method bool isWfCommentsFilled()
	 * @method bool isWfCommentsChanged()
	 * @method \string remindActualWfComments()
	 * @method \string requireWfComments()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTickers resetWfComments()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTickers unsetWfComments()
	 * @method \string fillWfComments()
	 * @method \boolean getInSections()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTickers setInSections(\boolean|\Bitrix\Main\DB\SqlExpression $inSections)
	 * @method bool hasInSections()
	 * @method bool isInSectionsFilled()
	 * @method bool isInSectionsChanged()
	 * @method \boolean remindActualInSections()
	 * @method \boolean requireInSections()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTickers resetInSections()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTickers unsetInSections()
	 * @method \boolean fillInSections()
	 * @method \string getXmlId()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTickers setXmlId(\string|\Bitrix\Main\DB\SqlExpression $xmlId)
	 * @method bool hasXmlId()
	 * @method bool isXmlIdFilled()
	 * @method bool isXmlIdChanged()
	 * @method \string remindActualXmlId()
	 * @method \string requireXmlId()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTickers resetXmlId()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTickers unsetXmlId()
	 * @method \string fillXmlId()
	 * @method \string getCode()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTickers setCode(\string|\Bitrix\Main\DB\SqlExpression $code)
	 * @method bool hasCode()
	 * @method bool isCodeFilled()
	 * @method bool isCodeChanged()
	 * @method \string remindActualCode()
	 * @method \string requireCode()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTickers resetCode()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTickers unsetCode()
	 * @method \string fillCode()
	 * @method \string getTags()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTickers setTags(\string|\Bitrix\Main\DB\SqlExpression $tags)
	 * @method bool hasTags()
	 * @method bool isTagsFilled()
	 * @method bool isTagsChanged()
	 * @method \string remindActualTags()
	 * @method \string requireTags()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTickers resetTags()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTickers unsetTags()
	 * @method \string fillTags()
	 * @method \string getTmpId()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTickers setTmpId(\string|\Bitrix\Main\DB\SqlExpression $tmpId)
	 * @method bool hasTmpId()
	 * @method bool isTmpIdFilled()
	 * @method bool isTmpIdChanged()
	 * @method \string remindActualTmpId()
	 * @method \string requireTmpId()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTickers resetTmpId()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTickers unsetTmpId()
	 * @method \string fillTmpId()
	 * @method \int getShowCounter()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTickers setShowCounter(\int|\Bitrix\Main\DB\SqlExpression $showCounter)
	 * @method bool hasShowCounter()
	 * @method bool isShowCounterFilled()
	 * @method bool isShowCounterChanged()
	 * @method \int remindActualShowCounter()
	 * @method \int requireShowCounter()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTickers resetShowCounter()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTickers unsetShowCounter()
	 * @method \int fillShowCounter()
	 * @method \Bitrix\Main\Type\DateTime getShowCounterStart()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTickers setShowCounterStart(\Bitrix\Main\Type\DateTime|\Bitrix\Main\DB\SqlExpression $showCounterStart)
	 * @method bool hasShowCounterStart()
	 * @method bool isShowCounterStartFilled()
	 * @method bool isShowCounterStartChanged()
	 * @method \Bitrix\Main\Type\DateTime remindActualShowCounterStart()
	 * @method \Bitrix\Main\Type\DateTime requireShowCounterStart()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTickers resetShowCounterStart()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTickers unsetShowCounterStart()
	 * @method \Bitrix\Main\Type\DateTime fillShowCounterStart()
	 * @method \Bitrix\Iblock\Iblock getIblock()
	 * @method \Bitrix\Iblock\Iblock remindActualIblock()
	 * @method \Bitrix\Iblock\Iblock requireIblock()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTickers setIblock(\Bitrix\Iblock\Iblock $object)
	 * @method \Bitrix\Iblock\Elements\EO_ElementTickers resetIblock()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTickers unsetIblock()
	 * @method bool hasIblock()
	 * @method bool isIblockFilled()
	 * @method bool isIblockChanged()
	 * @method \Bitrix\Iblock\Iblock fillIblock()
	 * @method \Bitrix\Iblock\EO_Element getWfParentElement()
	 * @method \Bitrix\Iblock\EO_Element remindActualWfParentElement()
	 * @method \Bitrix\Iblock\EO_Element requireWfParentElement()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTickers setWfParentElement(\Bitrix\Iblock\EO_Element $object)
	 * @method \Bitrix\Iblock\Elements\EO_ElementTickers resetWfParentElement()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTickers unsetWfParentElement()
	 * @method bool hasWfParentElement()
	 * @method bool isWfParentElementFilled()
	 * @method bool isWfParentElementChanged()
	 * @method \Bitrix\Iblock\EO_Element fillWfParentElement()
	 * @method \Bitrix\Iblock\EO_Section getIblockSection()
	 * @method \Bitrix\Iblock\EO_Section remindActualIblockSection()
	 * @method \Bitrix\Iblock\EO_Section requireIblockSection()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTickers setIblockSection(\Bitrix\Iblock\EO_Section $object)
	 * @method \Bitrix\Iblock\Elements\EO_ElementTickers resetIblockSection()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTickers unsetIblockSection()
	 * @method bool hasIblockSection()
	 * @method bool isIblockSectionFilled()
	 * @method bool isIblockSectionChanged()
	 * @method \Bitrix\Iblock\EO_Section fillIblockSection()
	 * @method \Bitrix\Main\EO_User getModifiedByUser()
	 * @method \Bitrix\Main\EO_User remindActualModifiedByUser()
	 * @method \Bitrix\Main\EO_User requireModifiedByUser()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTickers setModifiedByUser(\Bitrix\Main\EO_User $object)
	 * @method \Bitrix\Iblock\Elements\EO_ElementTickers resetModifiedByUser()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTickers unsetModifiedByUser()
	 * @method bool hasModifiedByUser()
	 * @method bool isModifiedByUserFilled()
	 * @method bool isModifiedByUserChanged()
	 * @method \Bitrix\Main\EO_User fillModifiedByUser()
	 * @method \Bitrix\Main\EO_User getCreatedByUser()
	 * @method \Bitrix\Main\EO_User remindActualCreatedByUser()
	 * @method \Bitrix\Main\EO_User requireCreatedByUser()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTickers setCreatedByUser(\Bitrix\Main\EO_User $object)
	 * @method \Bitrix\Iblock\Elements\EO_ElementTickers resetCreatedByUser()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTickers unsetCreatedByUser()
	 * @method bool hasCreatedByUser()
	 * @method bool isCreatedByUserFilled()
	 * @method bool isCreatedByUserChanged()
	 * @method \Bitrix\Main\EO_User fillCreatedByUser()
	 * @method \Bitrix\Main\EO_User getWfLockedByUser()
	 * @method \Bitrix\Main\EO_User remindActualWfLockedByUser()
	 * @method \Bitrix\Main\EO_User requireWfLockedByUser()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTickers setWfLockedByUser(\Bitrix\Main\EO_User $object)
	 * @method \Bitrix\Iblock\Elements\EO_ElementTickers resetWfLockedByUser()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTickers unsetWfLockedByUser()
	 * @method bool hasWfLockedByUser()
	 * @method bool isWfLockedByUserFilled()
	 * @method bool isWfLockedByUserChanged()
	 * @method \Bitrix\Main\EO_User fillWfLockedByUser()
	 * @method \Bitrix\Iblock\EO_Section_Collection getSections()
	 * @method \Bitrix\Iblock\EO_Section_Collection requireSections()
	 * @method \Bitrix\Iblock\EO_Section_Collection fillSections()
	 * @method bool hasSections()
	 * @method bool isSectionsFilled()
	 * @method bool isSectionsChanged()
	 * @method void addToSections(\Bitrix\Iblock\EO_Section $section)
	 * @method void removeFromSections(\Bitrix\Iblock\EO_Section $section)
	 * @method void removeAllSections()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTickers resetSections()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTickers unsetSections()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty13 getShortname()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty13 remindActualShortname()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty13 requireShortname()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTickers setShortname(\Bitrix\Iblock\Elements\EO_IblockProperty13|\Bitrix\Iblock\ORM\PropertyValue|\string $object)
	 * @method \Bitrix\Iblock\Elements\EO_ElementTickers resetShortname()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTickers unsetShortname()
	 * @method bool hasShortname()
	 * @method bool isShortnameFilled()
	 * @method bool isShortnameChanged()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty13 fillShortname()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty17 getVisible()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty17 remindActualVisible()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty17 requireVisible()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTickers setVisible(\Bitrix\Iblock\Elements\EO_IblockProperty17|\Bitrix\Iblock\ORM\PropertyValue|\int $object)
	 * @method \Bitrix\Iblock\Elements\EO_ElementTickers resetVisible()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTickers unsetVisible()
	 * @method bool hasVisible()
	 * @method bool isVisibleFilled()
	 * @method bool isVisibleChanged()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty17 fillVisible()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty32_Collection getPeriods()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty32_Collection requirePeriods()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty32_Collection fillPeriods()
	 * @method bool hasPeriods()
	 * @method bool isPeriodsFilled()
	 * @method bool isPeriodsChanged()
	 * @method void addToPeriods(\Bitrix\Iblock\Elements\EO_IblockProperty32|\Bitrix\Iblock\ORM\PropertyValue|\int $iblockProperty32)
	 * @method void removeFromPeriods(\Bitrix\Iblock\Elements\EO_IblockProperty32|\Bitrix\Iblock\ORM\PropertyValue|\int $iblockProperty32)
	 * @method void removeAllPeriods()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTickers resetPeriods()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTickers unsetPeriods()
	 *
	 * Common methods:
	 * ---------------
	 *
	 * @property-read \Bitrix\Main\ORM\Entity $entity
	 * @property-read array $primary
	 * @property-read int $state @see \Bitrix\Main\ORM\Objectify\State
	 * @property-read \Bitrix\Main\Type\Dictionary $customData
	 * @property \Bitrix\Main\Authentication\Context $authContext
	 * @method mixed get($fieldName)
	 * @method mixed remindActual($fieldName)
	 * @method mixed require($fieldName)
	 * @method bool has($fieldName)
	 * @method bool isFilled($fieldName)
	 * @method bool isChanged($fieldName)
	 * @method \Bitrix\Iblock\Elements\EO_ElementTickers set($fieldName, $value)
	 * @method \Bitrix\Iblock\Elements\EO_ElementTickers reset($fieldName)
	 * @method \Bitrix\Iblock\Elements\EO_ElementTickers unset($fieldName)
	 * @method void addTo($fieldName, $value)
	 * @method void removeFrom($fieldName, $value)
	 * @method void removeAll($fieldName)
	 * @method \Bitrix\Main\ORM\Data\Result delete()
	 * @method mixed fill($fields = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL) flag or array of field names
	 * @method mixed[] collectValues($valuesType = \Bitrix\Main\ORM\Objectify\Values::ALL, $fieldsMask = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL)
	 * @method \Bitrix\Main\ORM\Data\AddResult|\Bitrix\Main\ORM\Data\UpdateResult|\Bitrix\Main\ORM\Data\Result save()
	 * @method static \Bitrix\Iblock\Elements\EO_ElementTickers wakeUp($data)
	 */
	class EO_ElementTickers {
		/* @var \Bitrix\Iblock\Elements\ElementTickersTable */
		static public $dataClass = '\Bitrix\Iblock\Elements\ElementTickersTable';
		/**
		 * @param bool|array $setDefaultValues
		 */
		public function __construct($setDefaultValues = true) {}
	}
}
namespace Bitrix\Iblock\Elements {
	/**
	 * EO_ElementTickers_Collection
	 *
	 * Custom methods:
	 * ---------------
	 *
	 * @method \int[] getIdList()
	 * @method \Bitrix\Main\Type\DateTime[] getTimestampXList()
	 * @method \Bitrix\Main\Type\DateTime[] fillTimestampX()
	 * @method \int[] getModifiedByList()
	 * @method \int[] fillModifiedBy()
	 * @method \Bitrix\Main\Type\DateTime[] getDateCreateList()
	 * @method \Bitrix\Main\Type\DateTime[] fillDateCreate()
	 * @method \int[] getCreatedByList()
	 * @method \int[] fillCreatedBy()
	 * @method \int[] getIblockIdList()
	 * @method \int[] fillIblockId()
	 * @method \int[] getIblockSectionIdList()
	 * @method \int[] fillIblockSectionId()
	 * @method \boolean[] getActiveList()
	 * @method \boolean[] fillActive()
	 * @method \Bitrix\Main\Type\DateTime[] getActiveFromList()
	 * @method \Bitrix\Main\Type\DateTime[] fillActiveFrom()
	 * @method \Bitrix\Main\Type\DateTime[] getActiveToList()
	 * @method \Bitrix\Main\Type\DateTime[] fillActiveTo()
	 * @method \int[] getSortList()
	 * @method \int[] fillSort()
	 * @method \string[] getNameList()
	 * @method \string[] fillName()
	 * @method \int[] getPreviewPictureList()
	 * @method \int[] fillPreviewPicture()
	 * @method \string[] getPreviewTextList()
	 * @method \string[] fillPreviewText()
	 * @method \string[] getPreviewTextTypeList()
	 * @method \string[] fillPreviewTextType()
	 * @method \int[] getDetailPictureList()
	 * @method \int[] fillDetailPicture()
	 * @method \string[] getDetailTextList()
	 * @method \string[] fillDetailText()
	 * @method \string[] getDetailTextTypeList()
	 * @method \string[] fillDetailTextType()
	 * @method \string[] getSearchableContentList()
	 * @method \string[] fillSearchableContent()
	 * @method \int[] getWfStatusIdList()
	 * @method \int[] fillWfStatusId()
	 * @method \int[] getWfParentElementIdList()
	 * @method \int[] fillWfParentElementId()
	 * @method \string[] getWfNewList()
	 * @method \string[] fillWfNew()
	 * @method \int[] getWfLockedByList()
	 * @method \int[] fillWfLockedBy()
	 * @method \Bitrix\Main\Type\DateTime[] getWfDateLockList()
	 * @method \Bitrix\Main\Type\DateTime[] fillWfDateLock()
	 * @method \string[] getWfCommentsList()
	 * @method \string[] fillWfComments()
	 * @method \boolean[] getInSectionsList()
	 * @method \boolean[] fillInSections()
	 * @method \string[] getXmlIdList()
	 * @method \string[] fillXmlId()
	 * @method \string[] getCodeList()
	 * @method \string[] fillCode()
	 * @method \string[] getTagsList()
	 * @method \string[] fillTags()
	 * @method \string[] getTmpIdList()
	 * @method \string[] fillTmpId()
	 * @method \int[] getShowCounterList()
	 * @method \int[] fillShowCounter()
	 * @method \Bitrix\Main\Type\DateTime[] getShowCounterStartList()
	 * @method \Bitrix\Main\Type\DateTime[] fillShowCounterStart()
	 * @method \Bitrix\Iblock\Iblock[] getIblockList()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTickers_Collection getIblockCollection()
	 * @method \Bitrix\Iblock\EO_Iblock_Collection fillIblock()
	 * @method \Bitrix\Iblock\EO_Element[] getWfParentElementList()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTickers_Collection getWfParentElementCollection()
	 * @method \Bitrix\Iblock\EO_Element_Collection fillWfParentElement()
	 * @method \Bitrix\Iblock\EO_Section[] getIblockSectionList()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTickers_Collection getIblockSectionCollection()
	 * @method \Bitrix\Iblock\EO_Section_Collection fillIblockSection()
	 * @method \Bitrix\Main\EO_User[] getModifiedByUserList()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTickers_Collection getModifiedByUserCollection()
	 * @method \Bitrix\Main\EO_User_Collection fillModifiedByUser()
	 * @method \Bitrix\Main\EO_User[] getCreatedByUserList()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTickers_Collection getCreatedByUserCollection()
	 * @method \Bitrix\Main\EO_User_Collection fillCreatedByUser()
	 * @method \Bitrix\Main\EO_User[] getWfLockedByUserList()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTickers_Collection getWfLockedByUserCollection()
	 * @method \Bitrix\Main\EO_User_Collection fillWfLockedByUser()
	 * @method \Bitrix\Iblock\EO_Section_Collection[] getSectionsList()
	 * @method \Bitrix\Iblock\EO_Section_Collection getSectionsCollection()
	 * @method \Bitrix\Iblock\EO_Section_Collection fillSections()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty13[] getShortnameList()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTickers_Collection getShortnameCollection()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty13_Collection fillShortname()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty17[] getVisibleList()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTickers_Collection getVisibleCollection()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty17_Collection fillVisible()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty32_Collection[] getPeriodsList()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty32_Collection getPeriodsCollection()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty32_Collection fillPeriods()
	 *
	 * Common methods:
	 * ---------------
	 *
	 * @property-read \Bitrix\Main\ORM\Entity $entity
	 * @method void add(\Bitrix\Iblock\Elements\EO_ElementTickers $object)
	 * @method bool has(\Bitrix\Iblock\Elements\EO_ElementTickers $object)
	 * @method bool hasByPrimary($primary)
	 * @method \Bitrix\Iblock\Elements\EO_ElementTickers getByPrimary($primary)
	 * @method \Bitrix\Iblock\Elements\EO_ElementTickers[] getAll()
	 * @method bool remove(\Bitrix\Iblock\Elements\EO_ElementTickers $object)
	 * @method void removeByPrimary($primary)
	 * @method array|\Bitrix\Main\ORM\Objectify\Collection|null fill($fields = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL) flag or array of field names
	 * @method static \Bitrix\Iblock\Elements\EO_ElementTickers_Collection wakeUp($data)
	 * @method \Bitrix\Main\ORM\Data\Result save($ignoreEvents = false)
	 * @method void offsetSet() ArrayAccess
	 * @method void offsetExists() ArrayAccess
	 * @method void offsetUnset() ArrayAccess
	 * @method void offsetGet() ArrayAccess
	 * @method void rewind() Iterator
	 * @method \Bitrix\Iblock\Elements\EO_ElementTickers current() Iterator
	 * @method mixed key() Iterator
	 * @method void next() Iterator
	 * @method bool valid() Iterator
	 * @method int count() Countable
	 * @method \Bitrix\Iblock\Elements\EO_ElementTickers_Collection merge(?\Bitrix\Iblock\Elements\EO_ElementTickers_Collection $collection)
	 * @method bool isEmpty()
	 * @method array collectValues(int $valuesType = \Bitrix\Main\ORM\Objectify\Values::ALL, int $fieldsMask = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL, bool $recursive = false)
	 */
	class EO_ElementTickers_Collection implements \ArrayAccess, \Iterator, \Countable {
		/* @var \Bitrix\Iblock\Elements\ElementTickersTable */
		static public $dataClass = '\Bitrix\Iblock\Elements\ElementTickersTable';
	}
}
namespace Bitrix\Iblock\Elements {
	/**
	 * @method static \Bitrix\Iblock\ORM\Query query()
	 * @method static EO_ElementTickers_Result getByPrimary($primary, array $parameters = [])
	 * @method static EO_ElementTickers_Result getById($id)
	 * @method static EO_ElementTickers_Result getList(array $parameters = [])
	 * @method static EO_ElementTickers_Entity getEntity()
	 * @method static \Bitrix\Iblock\Elements\EO_ElementTickers createObject($setDefaultValues = true)
	 * @method static \Bitrix\Iblock\Elements\EO_ElementTickers_Collection createCollection()
	 * @method static \Bitrix\Iblock\Elements\EO_ElementTickers wakeUpObject($row)
	 * @method static \Bitrix\Iblock\Elements\EO_ElementTickers_Collection wakeUpCollection($rows)
	 */
	class ElementTickersTable extends \Bitrix\Main\ORM\Data\DataManager {}
	/**
	 * Common methods:
	 * ---------------
	 *
	 * @method EO_ElementTickers_Result exec()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTickers fetchObject()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTickers_Collection fetchCollection()
	 */
	class EO_ElementTickers_Query extends \Bitrix\Main\ORM\Query\Query {}
	/**
	 * @method \Bitrix\Iblock\Elements\EO_ElementTickers fetchObject()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTickers_Collection fetchCollection()
	 */
	class EO_ElementTickers_Result extends \Bitrix\Main\ORM\Query\Result {}
	/**
	 * @method \Bitrix\Iblock\Elements\EO_ElementTickers createObject($setDefaultValues = true)
	 * @method \Bitrix\Iblock\Elements\EO_ElementTickers_Collection createCollection()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTickers wakeUpObject($row)
	 * @method \Bitrix\Iblock\Elements\EO_ElementTickers_Collection wakeUpCollection($rows)
	 */
	class EO_ElementTickers_Entity extends \Bitrix\Main\ORM\Entity {}
}
/* ORMENTITYANNOTATION:Bitrix\Main\UserTable */
namespace Bitrix\Main {
	/**
	 * EO_User
	 * @see \Bitrix\Main\UserTable
	 *
	 * Custom methods:
	 * ---------------
	 *
	 * @method \string getUfSkypeLink()
	 * @method \string remindActualUfSkypeLink()
	 * @method \string requireUfSkypeLink()
	 * @method bool hasUfSkypeLink()
	 * @method bool isUfSkypeLinkFilled()
	 * @method \Bitrix\Main\EO_User unsetUfSkypeLink()
	 * @method \string fillUfSkypeLink()
	 * @method \Bitrix\Main\EO_User setUfSkypeLink(\string $ufSkypeLink)
	 * @method bool isUfSkypeLinkChanged()
	 * @method \string getUfZoom()
	 * @method \string remindActualUfZoom()
	 * @method \string requireUfZoom()
	 * @method bool hasUfZoom()
	 * @method bool isUfZoomFilled()
	 * @method \Bitrix\Main\EO_User unsetUfZoom()
	 * @method \string fillUfZoom()
	 * @method \Bitrix\Main\EO_User setUfZoom(\string $ufZoom)
	 * @method bool isUfZoomChanged()
	 * @method \string getUfTelegramUuid()
	 * @method \string remindActualUfTelegramUuid()
	 * @method \string requireUfTelegramUuid()
	 * @method bool hasUfTelegramUuid()
	 * @method bool isUfTelegramUuidFilled()
	 * @method \Bitrix\Main\EO_User unsetUfTelegramUuid()
	 * @method \string fillUfTelegramUuid()
	 * @method \Bitrix\Main\EO_User setUfTelegramUuid(\string $ufTelegramUuid)
	 * @method bool isUfTelegramUuidChanged()
	 */
	class EO_User {
		/* @var \Bitrix\Main\UserTable */
		static public $dataClass = '\Bitrix\Main\UserTable';
		/**
		 * @param bool|array $setDefaultValues
		 */
		public function __construct($setDefaultValues = true) {}
	}
}
namespace Bitrix\Main {
	/**
	 * EO_User_Collection
	 *
	 * Custom methods:
	 * ---------------
	 *
	 * @method \string[] getUfSkypeLinkList()
	 * @method \string[] fillUfSkypeLink()
	 * @method \string[] getUfZoomList()
	 * @method \string[] fillUfZoom()
	 * @method \string[] getUfTelegramUuidList()
	 * @method \string[] fillUfTelegramUuid()
	 */
	class EO_User_Collection implements \ArrayAccess, \Iterator, \Countable {
		/* @var \Bitrix\Main\UserTable */
		static public $dataClass = '\Bitrix\Main\UserTable';
	}
}
/* ORMENTITYANNOTATION:Bitrix\Iblock\Elements\ElementParsersTable */
namespace Bitrix\Iblock\Elements {
	/**
	 * EO_ElementParsers
	 * @see \Bitrix\Iblock\Elements\ElementParsersTable
	 *
	 * Custom methods:
	 * ---------------
	 *
	 * @method \int getId()
	 * @method \Bitrix\Iblock\Elements\EO_ElementParsers setId(\int|\Bitrix\Main\DB\SqlExpression $id)
	 * @method bool hasId()
	 * @method bool isIdFilled()
	 * @method bool isIdChanged()
	 * @method \Bitrix\Main\Type\DateTime getTimestampX()
	 * @method \Bitrix\Iblock\Elements\EO_ElementParsers setTimestampX(\Bitrix\Main\Type\DateTime|\Bitrix\Main\DB\SqlExpression $timestampX)
	 * @method bool hasTimestampX()
	 * @method bool isTimestampXFilled()
	 * @method bool isTimestampXChanged()
	 * @method \Bitrix\Main\Type\DateTime remindActualTimestampX()
	 * @method \Bitrix\Main\Type\DateTime requireTimestampX()
	 * @method \Bitrix\Iblock\Elements\EO_ElementParsers resetTimestampX()
	 * @method \Bitrix\Iblock\Elements\EO_ElementParsers unsetTimestampX()
	 * @method \Bitrix\Main\Type\DateTime fillTimestampX()
	 * @method \int getModifiedBy()
	 * @method \Bitrix\Iblock\Elements\EO_ElementParsers setModifiedBy(\int|\Bitrix\Main\DB\SqlExpression $modifiedBy)
	 * @method bool hasModifiedBy()
	 * @method bool isModifiedByFilled()
	 * @method bool isModifiedByChanged()
	 * @method \int remindActualModifiedBy()
	 * @method \int requireModifiedBy()
	 * @method \Bitrix\Iblock\Elements\EO_ElementParsers resetModifiedBy()
	 * @method \Bitrix\Iblock\Elements\EO_ElementParsers unsetModifiedBy()
	 * @method \int fillModifiedBy()
	 * @method \Bitrix\Main\Type\DateTime getDateCreate()
	 * @method \Bitrix\Iblock\Elements\EO_ElementParsers setDateCreate(\Bitrix\Main\Type\DateTime|\Bitrix\Main\DB\SqlExpression $dateCreate)
	 * @method bool hasDateCreate()
	 * @method bool isDateCreateFilled()
	 * @method bool isDateCreateChanged()
	 * @method \Bitrix\Main\Type\DateTime remindActualDateCreate()
	 * @method \Bitrix\Main\Type\DateTime requireDateCreate()
	 * @method \Bitrix\Iblock\Elements\EO_ElementParsers resetDateCreate()
	 * @method \Bitrix\Iblock\Elements\EO_ElementParsers unsetDateCreate()
	 * @method \Bitrix\Main\Type\DateTime fillDateCreate()
	 * @method \int getCreatedBy()
	 * @method \Bitrix\Iblock\Elements\EO_ElementParsers setCreatedBy(\int|\Bitrix\Main\DB\SqlExpression $createdBy)
	 * @method bool hasCreatedBy()
	 * @method bool isCreatedByFilled()
	 * @method bool isCreatedByChanged()
	 * @method \int remindActualCreatedBy()
	 * @method \int requireCreatedBy()
	 * @method \Bitrix\Iblock\Elements\EO_ElementParsers resetCreatedBy()
	 * @method \Bitrix\Iblock\Elements\EO_ElementParsers unsetCreatedBy()
	 * @method \int fillCreatedBy()
	 * @method \int getIblockId()
	 * @method \Bitrix\Iblock\Elements\EO_ElementParsers setIblockId(\int|\Bitrix\Main\DB\SqlExpression $iblockId)
	 * @method bool hasIblockId()
	 * @method bool isIblockIdFilled()
	 * @method bool isIblockIdChanged()
	 * @method \int remindActualIblockId()
	 * @method \int requireIblockId()
	 * @method \Bitrix\Iblock\Elements\EO_ElementParsers resetIblockId()
	 * @method \Bitrix\Iblock\Elements\EO_ElementParsers unsetIblockId()
	 * @method \int fillIblockId()
	 * @method \int getIblockSectionId()
	 * @method \Bitrix\Iblock\Elements\EO_ElementParsers setIblockSectionId(\int|\Bitrix\Main\DB\SqlExpression $iblockSectionId)
	 * @method bool hasIblockSectionId()
	 * @method bool isIblockSectionIdFilled()
	 * @method bool isIblockSectionIdChanged()
	 * @method \int remindActualIblockSectionId()
	 * @method \int requireIblockSectionId()
	 * @method \Bitrix\Iblock\Elements\EO_ElementParsers resetIblockSectionId()
	 * @method \Bitrix\Iblock\Elements\EO_ElementParsers unsetIblockSectionId()
	 * @method \int fillIblockSectionId()
	 * @method \boolean getActive()
	 * @method \Bitrix\Iblock\Elements\EO_ElementParsers setActive(\boolean|\Bitrix\Main\DB\SqlExpression $active)
	 * @method bool hasActive()
	 * @method bool isActiveFilled()
	 * @method bool isActiveChanged()
	 * @method \boolean remindActualActive()
	 * @method \boolean requireActive()
	 * @method \Bitrix\Iblock\Elements\EO_ElementParsers resetActive()
	 * @method \Bitrix\Iblock\Elements\EO_ElementParsers unsetActive()
	 * @method \boolean fillActive()
	 * @method \Bitrix\Main\Type\DateTime getActiveFrom()
	 * @method \Bitrix\Iblock\Elements\EO_ElementParsers setActiveFrom(\Bitrix\Main\Type\DateTime|\Bitrix\Main\DB\SqlExpression $activeFrom)
	 * @method bool hasActiveFrom()
	 * @method bool isActiveFromFilled()
	 * @method bool isActiveFromChanged()
	 * @method \Bitrix\Main\Type\DateTime remindActualActiveFrom()
	 * @method \Bitrix\Main\Type\DateTime requireActiveFrom()
	 * @method \Bitrix\Iblock\Elements\EO_ElementParsers resetActiveFrom()
	 * @method \Bitrix\Iblock\Elements\EO_ElementParsers unsetActiveFrom()
	 * @method \Bitrix\Main\Type\DateTime fillActiveFrom()
	 * @method \Bitrix\Main\Type\DateTime getActiveTo()
	 * @method \Bitrix\Iblock\Elements\EO_ElementParsers setActiveTo(\Bitrix\Main\Type\DateTime|\Bitrix\Main\DB\SqlExpression $activeTo)
	 * @method bool hasActiveTo()
	 * @method bool isActiveToFilled()
	 * @method bool isActiveToChanged()
	 * @method \Bitrix\Main\Type\DateTime remindActualActiveTo()
	 * @method \Bitrix\Main\Type\DateTime requireActiveTo()
	 * @method \Bitrix\Iblock\Elements\EO_ElementParsers resetActiveTo()
	 * @method \Bitrix\Iblock\Elements\EO_ElementParsers unsetActiveTo()
	 * @method \Bitrix\Main\Type\DateTime fillActiveTo()
	 * @method \int getSort()
	 * @method \Bitrix\Iblock\Elements\EO_ElementParsers setSort(\int|\Bitrix\Main\DB\SqlExpression $sort)
	 * @method bool hasSort()
	 * @method bool isSortFilled()
	 * @method bool isSortChanged()
	 * @method \int remindActualSort()
	 * @method \int requireSort()
	 * @method \Bitrix\Iblock\Elements\EO_ElementParsers resetSort()
	 * @method \Bitrix\Iblock\Elements\EO_ElementParsers unsetSort()
	 * @method \int fillSort()
	 * @method \string getName()
	 * @method \Bitrix\Iblock\Elements\EO_ElementParsers setName(\string|\Bitrix\Main\DB\SqlExpression $name)
	 * @method bool hasName()
	 * @method bool isNameFilled()
	 * @method bool isNameChanged()
	 * @method \string remindActualName()
	 * @method \string requireName()
	 * @method \Bitrix\Iblock\Elements\EO_ElementParsers resetName()
	 * @method \Bitrix\Iblock\Elements\EO_ElementParsers unsetName()
	 * @method \string fillName()
	 * @method \int getPreviewPicture()
	 * @method \Bitrix\Iblock\Elements\EO_ElementParsers setPreviewPicture(\int|\Bitrix\Main\DB\SqlExpression $previewPicture)
	 * @method bool hasPreviewPicture()
	 * @method bool isPreviewPictureFilled()
	 * @method bool isPreviewPictureChanged()
	 * @method \int remindActualPreviewPicture()
	 * @method \int requirePreviewPicture()
	 * @method \Bitrix\Iblock\Elements\EO_ElementParsers resetPreviewPicture()
	 * @method \Bitrix\Iblock\Elements\EO_ElementParsers unsetPreviewPicture()
	 * @method \int fillPreviewPicture()
	 * @method \string getPreviewText()
	 * @method \Bitrix\Iblock\Elements\EO_ElementParsers setPreviewText(\string|\Bitrix\Main\DB\SqlExpression $previewText)
	 * @method bool hasPreviewText()
	 * @method bool isPreviewTextFilled()
	 * @method bool isPreviewTextChanged()
	 * @method \string remindActualPreviewText()
	 * @method \string requirePreviewText()
	 * @method \Bitrix\Iblock\Elements\EO_ElementParsers resetPreviewText()
	 * @method \Bitrix\Iblock\Elements\EO_ElementParsers unsetPreviewText()
	 * @method \string fillPreviewText()
	 * @method \string getPreviewTextType()
	 * @method \Bitrix\Iblock\Elements\EO_ElementParsers setPreviewTextType(\string|\Bitrix\Main\DB\SqlExpression $previewTextType)
	 * @method bool hasPreviewTextType()
	 * @method bool isPreviewTextTypeFilled()
	 * @method bool isPreviewTextTypeChanged()
	 * @method \string remindActualPreviewTextType()
	 * @method \string requirePreviewTextType()
	 * @method \Bitrix\Iblock\Elements\EO_ElementParsers resetPreviewTextType()
	 * @method \Bitrix\Iblock\Elements\EO_ElementParsers unsetPreviewTextType()
	 * @method \string fillPreviewTextType()
	 * @method \int getDetailPicture()
	 * @method \Bitrix\Iblock\Elements\EO_ElementParsers setDetailPicture(\int|\Bitrix\Main\DB\SqlExpression $detailPicture)
	 * @method bool hasDetailPicture()
	 * @method bool isDetailPictureFilled()
	 * @method bool isDetailPictureChanged()
	 * @method \int remindActualDetailPicture()
	 * @method \int requireDetailPicture()
	 * @method \Bitrix\Iblock\Elements\EO_ElementParsers resetDetailPicture()
	 * @method \Bitrix\Iblock\Elements\EO_ElementParsers unsetDetailPicture()
	 * @method \int fillDetailPicture()
	 * @method \string getDetailText()
	 * @method \Bitrix\Iblock\Elements\EO_ElementParsers setDetailText(\string|\Bitrix\Main\DB\SqlExpression $detailText)
	 * @method bool hasDetailText()
	 * @method bool isDetailTextFilled()
	 * @method bool isDetailTextChanged()
	 * @method \string remindActualDetailText()
	 * @method \string requireDetailText()
	 * @method \Bitrix\Iblock\Elements\EO_ElementParsers resetDetailText()
	 * @method \Bitrix\Iblock\Elements\EO_ElementParsers unsetDetailText()
	 * @method \string fillDetailText()
	 * @method \string getDetailTextType()
	 * @method \Bitrix\Iblock\Elements\EO_ElementParsers setDetailTextType(\string|\Bitrix\Main\DB\SqlExpression $detailTextType)
	 * @method bool hasDetailTextType()
	 * @method bool isDetailTextTypeFilled()
	 * @method bool isDetailTextTypeChanged()
	 * @method \string remindActualDetailTextType()
	 * @method \string requireDetailTextType()
	 * @method \Bitrix\Iblock\Elements\EO_ElementParsers resetDetailTextType()
	 * @method \Bitrix\Iblock\Elements\EO_ElementParsers unsetDetailTextType()
	 * @method \string fillDetailTextType()
	 * @method \string getSearchableContent()
	 * @method \Bitrix\Iblock\Elements\EO_ElementParsers setSearchableContent(\string|\Bitrix\Main\DB\SqlExpression $searchableContent)
	 * @method bool hasSearchableContent()
	 * @method bool isSearchableContentFilled()
	 * @method bool isSearchableContentChanged()
	 * @method \string remindActualSearchableContent()
	 * @method \string requireSearchableContent()
	 * @method \Bitrix\Iblock\Elements\EO_ElementParsers resetSearchableContent()
	 * @method \Bitrix\Iblock\Elements\EO_ElementParsers unsetSearchableContent()
	 * @method \string fillSearchableContent()
	 * @method \int getWfStatusId()
	 * @method \Bitrix\Iblock\Elements\EO_ElementParsers setWfStatusId(\int|\Bitrix\Main\DB\SqlExpression $wfStatusId)
	 * @method bool hasWfStatusId()
	 * @method bool isWfStatusIdFilled()
	 * @method bool isWfStatusIdChanged()
	 * @method \int remindActualWfStatusId()
	 * @method \int requireWfStatusId()
	 * @method \Bitrix\Iblock\Elements\EO_ElementParsers resetWfStatusId()
	 * @method \Bitrix\Iblock\Elements\EO_ElementParsers unsetWfStatusId()
	 * @method \int fillWfStatusId()
	 * @method \int getWfParentElementId()
	 * @method \Bitrix\Iblock\Elements\EO_ElementParsers setWfParentElementId(\int|\Bitrix\Main\DB\SqlExpression $wfParentElementId)
	 * @method bool hasWfParentElementId()
	 * @method bool isWfParentElementIdFilled()
	 * @method bool isWfParentElementIdChanged()
	 * @method \int remindActualWfParentElementId()
	 * @method \int requireWfParentElementId()
	 * @method \Bitrix\Iblock\Elements\EO_ElementParsers resetWfParentElementId()
	 * @method \Bitrix\Iblock\Elements\EO_ElementParsers unsetWfParentElementId()
	 * @method \int fillWfParentElementId()
	 * @method \string getWfNew()
	 * @method \Bitrix\Iblock\Elements\EO_ElementParsers setWfNew(\string|\Bitrix\Main\DB\SqlExpression $wfNew)
	 * @method bool hasWfNew()
	 * @method bool isWfNewFilled()
	 * @method bool isWfNewChanged()
	 * @method \string remindActualWfNew()
	 * @method \string requireWfNew()
	 * @method \Bitrix\Iblock\Elements\EO_ElementParsers resetWfNew()
	 * @method \Bitrix\Iblock\Elements\EO_ElementParsers unsetWfNew()
	 * @method \string fillWfNew()
	 * @method \int getWfLockedBy()
	 * @method \Bitrix\Iblock\Elements\EO_ElementParsers setWfLockedBy(\int|\Bitrix\Main\DB\SqlExpression $wfLockedBy)
	 * @method bool hasWfLockedBy()
	 * @method bool isWfLockedByFilled()
	 * @method bool isWfLockedByChanged()
	 * @method \int remindActualWfLockedBy()
	 * @method \int requireWfLockedBy()
	 * @method \Bitrix\Iblock\Elements\EO_ElementParsers resetWfLockedBy()
	 * @method \Bitrix\Iblock\Elements\EO_ElementParsers unsetWfLockedBy()
	 * @method \int fillWfLockedBy()
	 * @method \Bitrix\Main\Type\DateTime getWfDateLock()
	 * @method \Bitrix\Iblock\Elements\EO_ElementParsers setWfDateLock(\Bitrix\Main\Type\DateTime|\Bitrix\Main\DB\SqlExpression $wfDateLock)
	 * @method bool hasWfDateLock()
	 * @method bool isWfDateLockFilled()
	 * @method bool isWfDateLockChanged()
	 * @method \Bitrix\Main\Type\DateTime remindActualWfDateLock()
	 * @method \Bitrix\Main\Type\DateTime requireWfDateLock()
	 * @method \Bitrix\Iblock\Elements\EO_ElementParsers resetWfDateLock()
	 * @method \Bitrix\Iblock\Elements\EO_ElementParsers unsetWfDateLock()
	 * @method \Bitrix\Main\Type\DateTime fillWfDateLock()
	 * @method \string getWfComments()
	 * @method \Bitrix\Iblock\Elements\EO_ElementParsers setWfComments(\string|\Bitrix\Main\DB\SqlExpression $wfComments)
	 * @method bool hasWfComments()
	 * @method bool isWfCommentsFilled()
	 * @method bool isWfCommentsChanged()
	 * @method \string remindActualWfComments()
	 * @method \string requireWfComments()
	 * @method \Bitrix\Iblock\Elements\EO_ElementParsers resetWfComments()
	 * @method \Bitrix\Iblock\Elements\EO_ElementParsers unsetWfComments()
	 * @method \string fillWfComments()
	 * @method \boolean getInSections()
	 * @method \Bitrix\Iblock\Elements\EO_ElementParsers setInSections(\boolean|\Bitrix\Main\DB\SqlExpression $inSections)
	 * @method bool hasInSections()
	 * @method bool isInSectionsFilled()
	 * @method bool isInSectionsChanged()
	 * @method \boolean remindActualInSections()
	 * @method \boolean requireInSections()
	 * @method \Bitrix\Iblock\Elements\EO_ElementParsers resetInSections()
	 * @method \Bitrix\Iblock\Elements\EO_ElementParsers unsetInSections()
	 * @method \boolean fillInSections()
	 * @method \string getXmlId()
	 * @method \Bitrix\Iblock\Elements\EO_ElementParsers setXmlId(\string|\Bitrix\Main\DB\SqlExpression $xmlId)
	 * @method bool hasXmlId()
	 * @method bool isXmlIdFilled()
	 * @method bool isXmlIdChanged()
	 * @method \string remindActualXmlId()
	 * @method \string requireXmlId()
	 * @method \Bitrix\Iblock\Elements\EO_ElementParsers resetXmlId()
	 * @method \Bitrix\Iblock\Elements\EO_ElementParsers unsetXmlId()
	 * @method \string fillXmlId()
	 * @method \string getCode()
	 * @method \Bitrix\Iblock\Elements\EO_ElementParsers setCode(\string|\Bitrix\Main\DB\SqlExpression $code)
	 * @method bool hasCode()
	 * @method bool isCodeFilled()
	 * @method bool isCodeChanged()
	 * @method \string remindActualCode()
	 * @method \string requireCode()
	 * @method \Bitrix\Iblock\Elements\EO_ElementParsers resetCode()
	 * @method \Bitrix\Iblock\Elements\EO_ElementParsers unsetCode()
	 * @method \string fillCode()
	 * @method \string getTags()
	 * @method \Bitrix\Iblock\Elements\EO_ElementParsers setTags(\string|\Bitrix\Main\DB\SqlExpression $tags)
	 * @method bool hasTags()
	 * @method bool isTagsFilled()
	 * @method bool isTagsChanged()
	 * @method \string remindActualTags()
	 * @method \string requireTags()
	 * @method \Bitrix\Iblock\Elements\EO_ElementParsers resetTags()
	 * @method \Bitrix\Iblock\Elements\EO_ElementParsers unsetTags()
	 * @method \string fillTags()
	 * @method \string getTmpId()
	 * @method \Bitrix\Iblock\Elements\EO_ElementParsers setTmpId(\string|\Bitrix\Main\DB\SqlExpression $tmpId)
	 * @method bool hasTmpId()
	 * @method bool isTmpIdFilled()
	 * @method bool isTmpIdChanged()
	 * @method \string remindActualTmpId()
	 * @method \string requireTmpId()
	 * @method \Bitrix\Iblock\Elements\EO_ElementParsers resetTmpId()
	 * @method \Bitrix\Iblock\Elements\EO_ElementParsers unsetTmpId()
	 * @method \string fillTmpId()
	 * @method \int getShowCounter()
	 * @method \Bitrix\Iblock\Elements\EO_ElementParsers setShowCounter(\int|\Bitrix\Main\DB\SqlExpression $showCounter)
	 * @method bool hasShowCounter()
	 * @method bool isShowCounterFilled()
	 * @method bool isShowCounterChanged()
	 * @method \int remindActualShowCounter()
	 * @method \int requireShowCounter()
	 * @method \Bitrix\Iblock\Elements\EO_ElementParsers resetShowCounter()
	 * @method \Bitrix\Iblock\Elements\EO_ElementParsers unsetShowCounter()
	 * @method \int fillShowCounter()
	 * @method \Bitrix\Main\Type\DateTime getShowCounterStart()
	 * @method \Bitrix\Iblock\Elements\EO_ElementParsers setShowCounterStart(\Bitrix\Main\Type\DateTime|\Bitrix\Main\DB\SqlExpression $showCounterStart)
	 * @method bool hasShowCounterStart()
	 * @method bool isShowCounterStartFilled()
	 * @method bool isShowCounterStartChanged()
	 * @method \Bitrix\Main\Type\DateTime remindActualShowCounterStart()
	 * @method \Bitrix\Main\Type\DateTime requireShowCounterStart()
	 * @method \Bitrix\Iblock\Elements\EO_ElementParsers resetShowCounterStart()
	 * @method \Bitrix\Iblock\Elements\EO_ElementParsers unsetShowCounterStart()
	 * @method \Bitrix\Main\Type\DateTime fillShowCounterStart()
	 * @method \Bitrix\Iblock\Iblock getIblock()
	 * @method \Bitrix\Iblock\Iblock remindActualIblock()
	 * @method \Bitrix\Iblock\Iblock requireIblock()
	 * @method \Bitrix\Iblock\Elements\EO_ElementParsers setIblock(\Bitrix\Iblock\Iblock $object)
	 * @method \Bitrix\Iblock\Elements\EO_ElementParsers resetIblock()
	 * @method \Bitrix\Iblock\Elements\EO_ElementParsers unsetIblock()
	 * @method bool hasIblock()
	 * @method bool isIblockFilled()
	 * @method bool isIblockChanged()
	 * @method \Bitrix\Iblock\Iblock fillIblock()
	 * @method \Bitrix\Iblock\EO_Element getWfParentElement()
	 * @method \Bitrix\Iblock\EO_Element remindActualWfParentElement()
	 * @method \Bitrix\Iblock\EO_Element requireWfParentElement()
	 * @method \Bitrix\Iblock\Elements\EO_ElementParsers setWfParentElement(\Bitrix\Iblock\EO_Element $object)
	 * @method \Bitrix\Iblock\Elements\EO_ElementParsers resetWfParentElement()
	 * @method \Bitrix\Iblock\Elements\EO_ElementParsers unsetWfParentElement()
	 * @method bool hasWfParentElement()
	 * @method bool isWfParentElementFilled()
	 * @method bool isWfParentElementChanged()
	 * @method \Bitrix\Iblock\EO_Element fillWfParentElement()
	 * @method \Bitrix\Iblock\EO_Section getIblockSection()
	 * @method \Bitrix\Iblock\EO_Section remindActualIblockSection()
	 * @method \Bitrix\Iblock\EO_Section requireIblockSection()
	 * @method \Bitrix\Iblock\Elements\EO_ElementParsers setIblockSection(\Bitrix\Iblock\EO_Section $object)
	 * @method \Bitrix\Iblock\Elements\EO_ElementParsers resetIblockSection()
	 * @method \Bitrix\Iblock\Elements\EO_ElementParsers unsetIblockSection()
	 * @method bool hasIblockSection()
	 * @method bool isIblockSectionFilled()
	 * @method bool isIblockSectionChanged()
	 * @method \Bitrix\Iblock\EO_Section fillIblockSection()
	 * @method \Bitrix\Main\EO_User getModifiedByUser()
	 * @method \Bitrix\Main\EO_User remindActualModifiedByUser()
	 * @method \Bitrix\Main\EO_User requireModifiedByUser()
	 * @method \Bitrix\Iblock\Elements\EO_ElementParsers setModifiedByUser(\Bitrix\Main\EO_User $object)
	 * @method \Bitrix\Iblock\Elements\EO_ElementParsers resetModifiedByUser()
	 * @method \Bitrix\Iblock\Elements\EO_ElementParsers unsetModifiedByUser()
	 * @method bool hasModifiedByUser()
	 * @method bool isModifiedByUserFilled()
	 * @method bool isModifiedByUserChanged()
	 * @method \Bitrix\Main\EO_User fillModifiedByUser()
	 * @method \Bitrix\Main\EO_User getCreatedByUser()
	 * @method \Bitrix\Main\EO_User remindActualCreatedByUser()
	 * @method \Bitrix\Main\EO_User requireCreatedByUser()
	 * @method \Bitrix\Iblock\Elements\EO_ElementParsers setCreatedByUser(\Bitrix\Main\EO_User $object)
	 * @method \Bitrix\Iblock\Elements\EO_ElementParsers resetCreatedByUser()
	 * @method \Bitrix\Iblock\Elements\EO_ElementParsers unsetCreatedByUser()
	 * @method bool hasCreatedByUser()
	 * @method bool isCreatedByUserFilled()
	 * @method bool isCreatedByUserChanged()
	 * @method \Bitrix\Main\EO_User fillCreatedByUser()
	 * @method \Bitrix\Main\EO_User getWfLockedByUser()
	 * @method \Bitrix\Main\EO_User remindActualWfLockedByUser()
	 * @method \Bitrix\Main\EO_User requireWfLockedByUser()
	 * @method \Bitrix\Iblock\Elements\EO_ElementParsers setWfLockedByUser(\Bitrix\Main\EO_User $object)
	 * @method \Bitrix\Iblock\Elements\EO_ElementParsers resetWfLockedByUser()
	 * @method \Bitrix\Iblock\Elements\EO_ElementParsers unsetWfLockedByUser()
	 * @method bool hasWfLockedByUser()
	 * @method bool isWfLockedByUserFilled()
	 * @method bool isWfLockedByUserChanged()
	 * @method \Bitrix\Main\EO_User fillWfLockedByUser()
	 * @method \Bitrix\Iblock\EO_Section_Collection getSections()
	 * @method \Bitrix\Iblock\EO_Section_Collection requireSections()
	 * @method \Bitrix\Iblock\EO_Section_Collection fillSections()
	 * @method bool hasSections()
	 * @method bool isSectionsFilled()
	 * @method bool isSectionsChanged()
	 * @method void addToSections(\Bitrix\Iblock\EO_Section $section)
	 * @method void removeFromSections(\Bitrix\Iblock\EO_Section $section)
	 * @method void removeAllSections()
	 * @method \Bitrix\Iblock\Elements\EO_ElementParsers resetSections()
	 * @method \Bitrix\Iblock\Elements\EO_ElementParsers unsetSections()
	 *
	 * Common methods:
	 * ---------------
	 *
	 * @property-read \Bitrix\Main\ORM\Entity $entity
	 * @property-read array $primary
	 * @property-read int $state @see \Bitrix\Main\ORM\Objectify\State
	 * @property-read \Bitrix\Main\Type\Dictionary $customData
	 * @property \Bitrix\Main\Authentication\Context $authContext
	 * @method mixed get($fieldName)
	 * @method mixed remindActual($fieldName)
	 * @method mixed require($fieldName)
	 * @method bool has($fieldName)
	 * @method bool isFilled($fieldName)
	 * @method bool isChanged($fieldName)
	 * @method \Bitrix\Iblock\Elements\EO_ElementParsers set($fieldName, $value)
	 * @method \Bitrix\Iblock\Elements\EO_ElementParsers reset($fieldName)
	 * @method \Bitrix\Iblock\Elements\EO_ElementParsers unset($fieldName)
	 * @method void addTo($fieldName, $value)
	 * @method void removeFrom($fieldName, $value)
	 * @method void removeAll($fieldName)
	 * @method \Bitrix\Main\ORM\Data\Result delete()
	 * @method mixed fill($fields = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL) flag or array of field names
	 * @method mixed[] collectValues($valuesType = \Bitrix\Main\ORM\Objectify\Values::ALL, $fieldsMask = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL)
	 * @method \Bitrix\Main\ORM\Data\AddResult|\Bitrix\Main\ORM\Data\UpdateResult|\Bitrix\Main\ORM\Data\Result save()
	 * @method static \Bitrix\Iblock\Elements\EO_ElementParsers wakeUp($data)
	 */
	class EO_ElementParsers {
		/* @var \Bitrix\Iblock\Elements\ElementParsersTable */
		static public $dataClass = '\Bitrix\Iblock\Elements\ElementParsersTable';
		/**
		 * @param bool|array $setDefaultValues
		 */
		public function __construct($setDefaultValues = true) {}
	}
}
namespace Bitrix\Iblock\Elements {
	/**
	 * EO_ElementParsers_Collection
	 *
	 * Custom methods:
	 * ---------------
	 *
	 * @method \int[] getIdList()
	 * @method \Bitrix\Main\Type\DateTime[] getTimestampXList()
	 * @method \Bitrix\Main\Type\DateTime[] fillTimestampX()
	 * @method \int[] getModifiedByList()
	 * @method \int[] fillModifiedBy()
	 * @method \Bitrix\Main\Type\DateTime[] getDateCreateList()
	 * @method \Bitrix\Main\Type\DateTime[] fillDateCreate()
	 * @method \int[] getCreatedByList()
	 * @method \int[] fillCreatedBy()
	 * @method \int[] getIblockIdList()
	 * @method \int[] fillIblockId()
	 * @method \int[] getIblockSectionIdList()
	 * @method \int[] fillIblockSectionId()
	 * @method \boolean[] getActiveList()
	 * @method \boolean[] fillActive()
	 * @method \Bitrix\Main\Type\DateTime[] getActiveFromList()
	 * @method \Bitrix\Main\Type\DateTime[] fillActiveFrom()
	 * @method \Bitrix\Main\Type\DateTime[] getActiveToList()
	 * @method \Bitrix\Main\Type\DateTime[] fillActiveTo()
	 * @method \int[] getSortList()
	 * @method \int[] fillSort()
	 * @method \string[] getNameList()
	 * @method \string[] fillName()
	 * @method \int[] getPreviewPictureList()
	 * @method \int[] fillPreviewPicture()
	 * @method \string[] getPreviewTextList()
	 * @method \string[] fillPreviewText()
	 * @method \string[] getPreviewTextTypeList()
	 * @method \string[] fillPreviewTextType()
	 * @method \int[] getDetailPictureList()
	 * @method \int[] fillDetailPicture()
	 * @method \string[] getDetailTextList()
	 * @method \string[] fillDetailText()
	 * @method \string[] getDetailTextTypeList()
	 * @method \string[] fillDetailTextType()
	 * @method \string[] getSearchableContentList()
	 * @method \string[] fillSearchableContent()
	 * @method \int[] getWfStatusIdList()
	 * @method \int[] fillWfStatusId()
	 * @method \int[] getWfParentElementIdList()
	 * @method \int[] fillWfParentElementId()
	 * @method \string[] getWfNewList()
	 * @method \string[] fillWfNew()
	 * @method \int[] getWfLockedByList()
	 * @method \int[] fillWfLockedBy()
	 * @method \Bitrix\Main\Type\DateTime[] getWfDateLockList()
	 * @method \Bitrix\Main\Type\DateTime[] fillWfDateLock()
	 * @method \string[] getWfCommentsList()
	 * @method \string[] fillWfComments()
	 * @method \boolean[] getInSectionsList()
	 * @method \boolean[] fillInSections()
	 * @method \string[] getXmlIdList()
	 * @method \string[] fillXmlId()
	 * @method \string[] getCodeList()
	 * @method \string[] fillCode()
	 * @method \string[] getTagsList()
	 * @method \string[] fillTags()
	 * @method \string[] getTmpIdList()
	 * @method \string[] fillTmpId()
	 * @method \int[] getShowCounterList()
	 * @method \int[] fillShowCounter()
	 * @method \Bitrix\Main\Type\DateTime[] getShowCounterStartList()
	 * @method \Bitrix\Main\Type\DateTime[] fillShowCounterStart()
	 * @method \Bitrix\Iblock\Iblock[] getIblockList()
	 * @method \Bitrix\Iblock\Elements\EO_ElementParsers_Collection getIblockCollection()
	 * @method \Bitrix\Iblock\EO_Iblock_Collection fillIblock()
	 * @method \Bitrix\Iblock\EO_Element[] getWfParentElementList()
	 * @method \Bitrix\Iblock\Elements\EO_ElementParsers_Collection getWfParentElementCollection()
	 * @method \Bitrix\Iblock\EO_Element_Collection fillWfParentElement()
	 * @method \Bitrix\Iblock\EO_Section[] getIblockSectionList()
	 * @method \Bitrix\Iblock\Elements\EO_ElementParsers_Collection getIblockSectionCollection()
	 * @method \Bitrix\Iblock\EO_Section_Collection fillIblockSection()
	 * @method \Bitrix\Main\EO_User[] getModifiedByUserList()
	 * @method \Bitrix\Iblock\Elements\EO_ElementParsers_Collection getModifiedByUserCollection()
	 * @method \Bitrix\Main\EO_User_Collection fillModifiedByUser()
	 * @method \Bitrix\Main\EO_User[] getCreatedByUserList()
	 * @method \Bitrix\Iblock\Elements\EO_ElementParsers_Collection getCreatedByUserCollection()
	 * @method \Bitrix\Main\EO_User_Collection fillCreatedByUser()
	 * @method \Bitrix\Main\EO_User[] getWfLockedByUserList()
	 * @method \Bitrix\Iblock\Elements\EO_ElementParsers_Collection getWfLockedByUserCollection()
	 * @method \Bitrix\Main\EO_User_Collection fillWfLockedByUser()
	 * @method \Bitrix\Iblock\EO_Section_Collection[] getSectionsList()
	 * @method \Bitrix\Iblock\EO_Section_Collection getSectionsCollection()
	 * @method \Bitrix\Iblock\EO_Section_Collection fillSections()
	 *
	 * Common methods:
	 * ---------------
	 *
	 * @property-read \Bitrix\Main\ORM\Entity $entity
	 * @method void add(\Bitrix\Iblock\Elements\EO_ElementParsers $object)
	 * @method bool has(\Bitrix\Iblock\Elements\EO_ElementParsers $object)
	 * @method bool hasByPrimary($primary)
	 * @method \Bitrix\Iblock\Elements\EO_ElementParsers getByPrimary($primary)
	 * @method \Bitrix\Iblock\Elements\EO_ElementParsers[] getAll()
	 * @method bool remove(\Bitrix\Iblock\Elements\EO_ElementParsers $object)
	 * @method void removeByPrimary($primary)
	 * @method array|\Bitrix\Main\ORM\Objectify\Collection|null fill($fields = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL) flag or array of field names
	 * @method static \Bitrix\Iblock\Elements\EO_ElementParsers_Collection wakeUp($data)
	 * @method \Bitrix\Main\ORM\Data\Result save($ignoreEvents = false)
	 * @method void offsetSet() ArrayAccess
	 * @method void offsetExists() ArrayAccess
	 * @method void offsetUnset() ArrayAccess
	 * @method void offsetGet() ArrayAccess
	 * @method void rewind() Iterator
	 * @method \Bitrix\Iblock\Elements\EO_ElementParsers current() Iterator
	 * @method mixed key() Iterator
	 * @method void next() Iterator
	 * @method bool valid() Iterator
	 * @method int count() Countable
	 * @method \Bitrix\Iblock\Elements\EO_ElementParsers_Collection merge(?\Bitrix\Iblock\Elements\EO_ElementParsers_Collection $collection)
	 * @method bool isEmpty()
	 * @method array collectValues(int $valuesType = \Bitrix\Main\ORM\Objectify\Values::ALL, int $fieldsMask = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL, bool $recursive = false)
	 */
	class EO_ElementParsers_Collection implements \ArrayAccess, \Iterator, \Countable {
		/* @var \Bitrix\Iblock\Elements\ElementParsersTable */
		static public $dataClass = '\Bitrix\Iblock\Elements\ElementParsersTable';
	}
}
namespace Bitrix\Iblock\Elements {
	/**
	 * @method static \Bitrix\Iblock\ORM\Query query()
	 * @method static EO_ElementParsers_Result getByPrimary($primary, array $parameters = [])
	 * @method static EO_ElementParsers_Result getById($id)
	 * @method static EO_ElementParsers_Result getList(array $parameters = [])
	 * @method static EO_ElementParsers_Entity getEntity()
	 * @method static \Bitrix\Iblock\Elements\EO_ElementParsers createObject($setDefaultValues = true)
	 * @method static \Bitrix\Iblock\Elements\EO_ElementParsers_Collection createCollection()
	 * @method static \Bitrix\Iblock\Elements\EO_ElementParsers wakeUpObject($row)
	 * @method static \Bitrix\Iblock\Elements\EO_ElementParsers_Collection wakeUpCollection($rows)
	 */
	class ElementParsersTable extends \Bitrix\Main\ORM\Data\DataManager {}
	/**
	 * Common methods:
	 * ---------------
	 *
	 * @method EO_ElementParsers_Result exec()
	 * @method \Bitrix\Iblock\Elements\EO_ElementParsers fetchObject()
	 * @method \Bitrix\Iblock\Elements\EO_ElementParsers_Collection fetchCollection()
	 */
	class EO_ElementParsers_Query extends \Bitrix\Main\ORM\Query\Query {}
	/**
	 * @method \Bitrix\Iblock\Elements\EO_ElementParsers fetchObject()
	 * @method \Bitrix\Iblock\Elements\EO_ElementParsers_Collection fetchCollection()
	 */
	class EO_ElementParsers_Result extends \Bitrix\Main\ORM\Query\Result {}
	/**
	 * @method \Bitrix\Iblock\Elements\EO_ElementParsers createObject($setDefaultValues = true)
	 * @method \Bitrix\Iblock\Elements\EO_ElementParsers_Collection createCollection()
	 * @method \Bitrix\Iblock\Elements\EO_ElementParsers wakeUpObject($row)
	 * @method \Bitrix\Iblock\Elements\EO_ElementParsers_Collection wakeUpCollection($rows)
	 */
	class EO_ElementParsers_Entity extends \Bitrix\Main\ORM\Entity {}
}
/* ORMENTITYANNOTATION:Bitrix\Iblock\Elements\IblockProperty10Table */
namespace Bitrix\Iblock\Elements {
	/**
	 * EO_IblockProperty10
	 * @see \Bitrix\Iblock\Elements\IblockProperty10Table
	 *
	 * Custom methods:
	 * ---------------
	 *
	 * @method \int getIblockElementId()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty10 setIblockElementId(\int|\Bitrix\Main\DB\SqlExpression $iblockElementId)
	 * @method bool hasIblockElementId()
	 * @method bool isIblockElementIdFilled()
	 * @method bool isIblockElementIdChanged()
	 * @method \int getValue()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty10 setValue(\int|\Bitrix\Main\DB\SqlExpression $value)
	 * @method bool hasValue()
	 * @method bool isValueFilled()
	 * @method bool isValueChanged()
	 * @method \int remindActualValue()
	 * @method \int requireValue()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty10 resetValue()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty10 unsetValue()
	 * @method \int fillValue()
	 * @method \Bitrix\Iblock\EO_PropertyEnumeration getItem()
	 * @method \Bitrix\Iblock\EO_PropertyEnumeration remindActualItem()
	 * @method \Bitrix\Iblock\EO_PropertyEnumeration requireItem()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty10 setItem(\Bitrix\Iblock\EO_PropertyEnumeration $object)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty10 resetItem()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty10 unsetItem()
	 * @method bool hasItem()
	 * @method bool isItemFilled()
	 * @method bool isItemChanged()
	 * @method \Bitrix\Iblock\EO_PropertyEnumeration fillItem()
	 *
	 * Common methods:
	 * ---------------
	 *
	 * @property-read \Bitrix\Main\ORM\Entity $entity
	 * @property-read array $primary
	 * @property-read int $state @see \Bitrix\Main\ORM\Objectify\State
	 * @property-read \Bitrix\Main\Type\Dictionary $customData
	 * @property \Bitrix\Main\Authentication\Context $authContext
	 * @method mixed get($fieldName)
	 * @method mixed remindActual($fieldName)
	 * @method mixed require($fieldName)
	 * @method bool has($fieldName)
	 * @method bool isFilled($fieldName)
	 * @method bool isChanged($fieldName)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty10 set($fieldName, $value)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty10 reset($fieldName)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty10 unset($fieldName)
	 * @method void addTo($fieldName, $value)
	 * @method void removeFrom($fieldName, $value)
	 * @method void removeAll($fieldName)
	 * @method \Bitrix\Main\ORM\Data\Result delete()
	 * @method mixed fill($fields = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL) flag or array of field names
	 * @method mixed[] collectValues($valuesType = \Bitrix\Main\ORM\Objectify\Values::ALL, $fieldsMask = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL)
	 * @method \Bitrix\Main\ORM\Data\AddResult|\Bitrix\Main\ORM\Data\UpdateResult|\Bitrix\Main\ORM\Data\Result save()
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty10 wakeUp($data)
	 */
	class EO_IblockProperty10 {
		/* @var \Bitrix\Iblock\Elements\IblockProperty10Table */
		static public $dataClass = '\Bitrix\Iblock\Elements\IblockProperty10Table';
		/**
		 * @param bool|array $setDefaultValues
		 */
		public function __construct($setDefaultValues = true) {}
	}
}
namespace Bitrix\Iblock\Elements {
	/**
	 * EO_IblockProperty10_Collection
	 *
	 * Custom methods:
	 * ---------------
	 *
	 * @method \int[] getIblockElementIdList()
	 * @method \int[] getValueList()
	 * @method \int[] fillValue()
	 * @method \Bitrix\Iblock\EO_PropertyEnumeration[] getItemList()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty10_Collection getItemCollection()
	 * @method \Bitrix\Iblock\EO_PropertyEnumeration_Collection fillItem()
	 *
	 * Common methods:
	 * ---------------
	 *
	 * @property-read \Bitrix\Main\ORM\Entity $entity
	 * @method void add(\Bitrix\Iblock\Elements\EO_IblockProperty10 $object)
	 * @method bool has(\Bitrix\Iblock\Elements\EO_IblockProperty10 $object)
	 * @method bool hasByPrimary($primary)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty10 getByPrimary($primary)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty10[] getAll()
	 * @method bool remove(\Bitrix\Iblock\Elements\EO_IblockProperty10 $object)
	 * @method void removeByPrimary($primary)
	 * @method array|\Bitrix\Main\ORM\Objectify\Collection|null fill($fields = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL) flag or array of field names
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty10_Collection wakeUp($data)
	 * @method \Bitrix\Main\ORM\Data\Result save($ignoreEvents = false)
	 * @method void offsetSet() ArrayAccess
	 * @method void offsetExists() ArrayAccess
	 * @method void offsetUnset() ArrayAccess
	 * @method void offsetGet() ArrayAccess
	 * @method void rewind() Iterator
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty10 current() Iterator
	 * @method mixed key() Iterator
	 * @method void next() Iterator
	 * @method bool valid() Iterator
	 * @method int count() Countable
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty10_Collection merge(?\Bitrix\Iblock\Elements\EO_IblockProperty10_Collection $collection)
	 * @method bool isEmpty()
	 * @method array collectValues(int $valuesType = \Bitrix\Main\ORM\Objectify\Values::ALL, int $fieldsMask = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL, bool $recursive = false)
	 */
	class EO_IblockProperty10_Collection implements \ArrayAccess, \Iterator, \Countable {
		/* @var \Bitrix\Iblock\Elements\IblockProperty10Table */
		static public $dataClass = '\Bitrix\Iblock\Elements\IblockProperty10Table';
	}
}
namespace Bitrix\Iblock\Elements {
	/**
	 * @method static EO_IblockProperty10_Query query()
	 * @method static EO_IblockProperty10_Result getByPrimary($primary, array $parameters = [])
	 * @method static EO_IblockProperty10_Result getById($id)
	 * @method static EO_IblockProperty10_Result getList(array $parameters = [])
	 * @method static EO_IblockProperty10_Entity getEntity()
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty10 createObject($setDefaultValues = true)
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty10_Collection createCollection()
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty10 wakeUpObject($row)
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty10_Collection wakeUpCollection($rows)
	 */
	class IblockProperty10Table extends \Bitrix\Main\ORM\Data\DataManager {}
	/**
	 * Common methods:
	 * ---------------
	 *
	 * @method EO_IblockProperty10_Result exec()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty10 fetchObject()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty10_Collection fetchCollection()
	 */
	class EO_IblockProperty10_Query extends \Bitrix\Main\ORM\Query\Query {}
	/**
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty10 fetchObject()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty10_Collection fetchCollection()
	 */
	class EO_IblockProperty10_Result extends \Bitrix\Main\ORM\Query\Result {}
	/**
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty10 createObject($setDefaultValues = true)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty10_Collection createCollection()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty10 wakeUpObject($row)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty10_Collection wakeUpCollection($rows)
	 */
	class EO_IblockProperty10_Entity extends \Bitrix\Main\ORM\Entity {}
}
/* ORMENTITYANNOTATION:Bitrix\Iblock\Elements\IblockProperty11Table */
namespace Bitrix\Iblock\Elements {
	/**
	 * EO_IblockProperty11
	 * @see \Bitrix\Iblock\Elements\IblockProperty11Table
	 *
	 * Custom methods:
	 * ---------------
	 *
	 * @method \int getIblockElementId()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty11 setIblockElementId(\int|\Bitrix\Main\DB\SqlExpression $iblockElementId)
	 * @method bool hasIblockElementId()
	 * @method bool isIblockElementIdFilled()
	 * @method bool isIblockElementIdChanged()
	 * @method \int getValue()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty11 setValue(\int|\Bitrix\Main\DB\SqlExpression $value)
	 * @method bool hasValue()
	 * @method bool isValueFilled()
	 * @method bool isValueChanged()
	 * @method \int remindActualValue()
	 * @method \int requireValue()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty11 resetValue()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty11 unsetValue()
	 * @method \int fillValue()
	 * @method \Bitrix\Iblock\EO_PropertyEnumeration getItem()
	 * @method \Bitrix\Iblock\EO_PropertyEnumeration remindActualItem()
	 * @method \Bitrix\Iblock\EO_PropertyEnumeration requireItem()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty11 setItem(\Bitrix\Iblock\EO_PropertyEnumeration $object)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty11 resetItem()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty11 unsetItem()
	 * @method bool hasItem()
	 * @method bool isItemFilled()
	 * @method bool isItemChanged()
	 * @method \Bitrix\Iblock\EO_PropertyEnumeration fillItem()
	 *
	 * Common methods:
	 * ---------------
	 *
	 * @property-read \Bitrix\Main\ORM\Entity $entity
	 * @property-read array $primary
	 * @property-read int $state @see \Bitrix\Main\ORM\Objectify\State
	 * @property-read \Bitrix\Main\Type\Dictionary $customData
	 * @property \Bitrix\Main\Authentication\Context $authContext
	 * @method mixed get($fieldName)
	 * @method mixed remindActual($fieldName)
	 * @method mixed require($fieldName)
	 * @method bool has($fieldName)
	 * @method bool isFilled($fieldName)
	 * @method bool isChanged($fieldName)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty11 set($fieldName, $value)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty11 reset($fieldName)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty11 unset($fieldName)
	 * @method void addTo($fieldName, $value)
	 * @method void removeFrom($fieldName, $value)
	 * @method void removeAll($fieldName)
	 * @method \Bitrix\Main\ORM\Data\Result delete()
	 * @method mixed fill($fields = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL) flag or array of field names
	 * @method mixed[] collectValues($valuesType = \Bitrix\Main\ORM\Objectify\Values::ALL, $fieldsMask = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL)
	 * @method \Bitrix\Main\ORM\Data\AddResult|\Bitrix\Main\ORM\Data\UpdateResult|\Bitrix\Main\ORM\Data\Result save()
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty11 wakeUp($data)
	 */
	class EO_IblockProperty11 {
		/* @var \Bitrix\Iblock\Elements\IblockProperty11Table */
		static public $dataClass = '\Bitrix\Iblock\Elements\IblockProperty11Table';
		/**
		 * @param bool|array $setDefaultValues
		 */
		public function __construct($setDefaultValues = true) {}
	}
}
namespace Bitrix\Iblock\Elements {
	/**
	 * EO_IblockProperty11_Collection
	 *
	 * Custom methods:
	 * ---------------
	 *
	 * @method \int[] getIblockElementIdList()
	 * @method \int[] getValueList()
	 * @method \int[] fillValue()
	 * @method \Bitrix\Iblock\EO_PropertyEnumeration[] getItemList()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty11_Collection getItemCollection()
	 * @method \Bitrix\Iblock\EO_PropertyEnumeration_Collection fillItem()
	 *
	 * Common methods:
	 * ---------------
	 *
	 * @property-read \Bitrix\Main\ORM\Entity $entity
	 * @method void add(\Bitrix\Iblock\Elements\EO_IblockProperty11 $object)
	 * @method bool has(\Bitrix\Iblock\Elements\EO_IblockProperty11 $object)
	 * @method bool hasByPrimary($primary)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty11 getByPrimary($primary)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty11[] getAll()
	 * @method bool remove(\Bitrix\Iblock\Elements\EO_IblockProperty11 $object)
	 * @method void removeByPrimary($primary)
	 * @method array|\Bitrix\Main\ORM\Objectify\Collection|null fill($fields = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL) flag or array of field names
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty11_Collection wakeUp($data)
	 * @method \Bitrix\Main\ORM\Data\Result save($ignoreEvents = false)
	 * @method void offsetSet() ArrayAccess
	 * @method void offsetExists() ArrayAccess
	 * @method void offsetUnset() ArrayAccess
	 * @method void offsetGet() ArrayAccess
	 * @method void rewind() Iterator
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty11 current() Iterator
	 * @method mixed key() Iterator
	 * @method void next() Iterator
	 * @method bool valid() Iterator
	 * @method int count() Countable
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty11_Collection merge(?\Bitrix\Iblock\Elements\EO_IblockProperty11_Collection $collection)
	 * @method bool isEmpty()
	 * @method array collectValues(int $valuesType = \Bitrix\Main\ORM\Objectify\Values::ALL, int $fieldsMask = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL, bool $recursive = false)
	 */
	class EO_IblockProperty11_Collection implements \ArrayAccess, \Iterator, \Countable {
		/* @var \Bitrix\Iblock\Elements\IblockProperty11Table */
		static public $dataClass = '\Bitrix\Iblock\Elements\IblockProperty11Table';
	}
}
namespace Bitrix\Iblock\Elements {
	/**
	 * @method static EO_IblockProperty11_Query query()
	 * @method static EO_IblockProperty11_Result getByPrimary($primary, array $parameters = [])
	 * @method static EO_IblockProperty11_Result getById($id)
	 * @method static EO_IblockProperty11_Result getList(array $parameters = [])
	 * @method static EO_IblockProperty11_Entity getEntity()
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty11 createObject($setDefaultValues = true)
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty11_Collection createCollection()
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty11 wakeUpObject($row)
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty11_Collection wakeUpCollection($rows)
	 */
	class IblockProperty11Table extends \Bitrix\Main\ORM\Data\DataManager {}
	/**
	 * Common methods:
	 * ---------------
	 *
	 * @method EO_IblockProperty11_Result exec()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty11 fetchObject()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty11_Collection fetchCollection()
	 */
	class EO_IblockProperty11_Query extends \Bitrix\Main\ORM\Query\Query {}
	/**
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty11 fetchObject()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty11_Collection fetchCollection()
	 */
	class EO_IblockProperty11_Result extends \Bitrix\Main\ORM\Query\Result {}
	/**
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty11 createObject($setDefaultValues = true)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty11_Collection createCollection()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty11 wakeUpObject($row)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty11_Collection wakeUpCollection($rows)
	 */
	class EO_IblockProperty11_Entity extends \Bitrix\Main\ORM\Entity {}
}
/* ORMENTITYANNOTATION:Bitrix\Iblock\Elements\IblockProperty12Table */
namespace Bitrix\Iblock\Elements {
	/**
	 * EO_IblockProperty12
	 * @see \Bitrix\Iblock\Elements\IblockProperty12Table
	 *
	 * Custom methods:
	 * ---------------
	 *
	 * @method \int getIblockElementId()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty12 setIblockElementId(\int|\Bitrix\Main\DB\SqlExpression $iblockElementId)
	 * @method bool hasIblockElementId()
	 * @method bool isIblockElementIdFilled()
	 * @method bool isIblockElementIdChanged()
	 * @method \float getValue()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty12 setValue(\float|\Bitrix\Main\DB\SqlExpression $value)
	 * @method bool hasValue()
	 * @method bool isValueFilled()
	 * @method bool isValueChanged()
	 * @method \float remindActualValue()
	 * @method \float requireValue()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty12 resetValue()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty12 unsetValue()
	 * @method \float fillValue()
	 *
	 * Common methods:
	 * ---------------
	 *
	 * @property-read \Bitrix\Main\ORM\Entity $entity
	 * @property-read array $primary
	 * @property-read int $state @see \Bitrix\Main\ORM\Objectify\State
	 * @property-read \Bitrix\Main\Type\Dictionary $customData
	 * @property \Bitrix\Main\Authentication\Context $authContext
	 * @method mixed get($fieldName)
	 * @method mixed remindActual($fieldName)
	 * @method mixed require($fieldName)
	 * @method bool has($fieldName)
	 * @method bool isFilled($fieldName)
	 * @method bool isChanged($fieldName)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty12 set($fieldName, $value)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty12 reset($fieldName)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty12 unset($fieldName)
	 * @method void addTo($fieldName, $value)
	 * @method void removeFrom($fieldName, $value)
	 * @method void removeAll($fieldName)
	 * @method \Bitrix\Main\ORM\Data\Result delete()
	 * @method mixed fill($fields = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL) flag or array of field names
	 * @method mixed[] collectValues($valuesType = \Bitrix\Main\ORM\Objectify\Values::ALL, $fieldsMask = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL)
	 * @method \Bitrix\Main\ORM\Data\AddResult|\Bitrix\Main\ORM\Data\UpdateResult|\Bitrix\Main\ORM\Data\Result save()
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty12 wakeUp($data)
	 */
	class EO_IblockProperty12 {
		/* @var \Bitrix\Iblock\Elements\IblockProperty12Table */
		static public $dataClass = '\Bitrix\Iblock\Elements\IblockProperty12Table';
		/**
		 * @param bool|array $setDefaultValues
		 */
		public function __construct($setDefaultValues = true) {}
	}
}
namespace Bitrix\Iblock\Elements {
	/**
	 * EO_IblockProperty12_Collection
	 *
	 * Custom methods:
	 * ---------------
	 *
	 * @method \int[] getIblockElementIdList()
	 * @method \float[] getValueList()
	 * @method \float[] fillValue()
	 *
	 * Common methods:
	 * ---------------
	 *
	 * @property-read \Bitrix\Main\ORM\Entity $entity
	 * @method void add(\Bitrix\Iblock\Elements\EO_IblockProperty12 $object)
	 * @method bool has(\Bitrix\Iblock\Elements\EO_IblockProperty12 $object)
	 * @method bool hasByPrimary($primary)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty12 getByPrimary($primary)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty12[] getAll()
	 * @method bool remove(\Bitrix\Iblock\Elements\EO_IblockProperty12 $object)
	 * @method void removeByPrimary($primary)
	 * @method array|\Bitrix\Main\ORM\Objectify\Collection|null fill($fields = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL) flag or array of field names
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty12_Collection wakeUp($data)
	 * @method \Bitrix\Main\ORM\Data\Result save($ignoreEvents = false)
	 * @method void offsetSet() ArrayAccess
	 * @method void offsetExists() ArrayAccess
	 * @method void offsetUnset() ArrayAccess
	 * @method void offsetGet() ArrayAccess
	 * @method void rewind() Iterator
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty12 current() Iterator
	 * @method mixed key() Iterator
	 * @method void next() Iterator
	 * @method bool valid() Iterator
	 * @method int count() Countable
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty12_Collection merge(?\Bitrix\Iblock\Elements\EO_IblockProperty12_Collection $collection)
	 * @method bool isEmpty()
	 * @method array collectValues(int $valuesType = \Bitrix\Main\ORM\Objectify\Values::ALL, int $fieldsMask = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL, bool $recursive = false)
	 */
	class EO_IblockProperty12_Collection implements \ArrayAccess, \Iterator, \Countable {
		/* @var \Bitrix\Iblock\Elements\IblockProperty12Table */
		static public $dataClass = '\Bitrix\Iblock\Elements\IblockProperty12Table';
	}
}
namespace Bitrix\Iblock\Elements {
	/**
	 * @method static EO_IblockProperty12_Query query()
	 * @method static EO_IblockProperty12_Result getByPrimary($primary, array $parameters = [])
	 * @method static EO_IblockProperty12_Result getById($id)
	 * @method static EO_IblockProperty12_Result getList(array $parameters = [])
	 * @method static EO_IblockProperty12_Entity getEntity()
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty12 createObject($setDefaultValues = true)
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty12_Collection createCollection()
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty12 wakeUpObject($row)
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty12_Collection wakeUpCollection($rows)
	 */
	class IblockProperty12Table extends \Bitrix\Main\ORM\Data\DataManager {}
	/**
	 * Common methods:
	 * ---------------
	 *
	 * @method EO_IblockProperty12_Result exec()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty12 fetchObject()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty12_Collection fetchCollection()
	 */
	class EO_IblockProperty12_Query extends \Bitrix\Main\ORM\Query\Query {}
	/**
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty12 fetchObject()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty12_Collection fetchCollection()
	 */
	class EO_IblockProperty12_Result extends \Bitrix\Main\ORM\Query\Result {}
	/**
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty12 createObject($setDefaultValues = true)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty12_Collection createCollection()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty12 wakeUpObject($row)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty12_Collection wakeUpCollection($rows)
	 */
	class EO_IblockProperty12_Entity extends \Bitrix\Main\ORM\Entity {}
}
/* ORMENTITYANNOTATION:Bitrix\Iblock\Elements\IblockProperty13Table */
namespace Bitrix\Iblock\Elements {
	/**
	 * EO_IblockProperty13
	 * @see \Bitrix\Iblock\Elements\IblockProperty13Table
	 *
	 * Custom methods:
	 * ---------------
	 *
	 * @method \int getIblockElementId()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty13 setIblockElementId(\int|\Bitrix\Main\DB\SqlExpression $iblockElementId)
	 * @method bool hasIblockElementId()
	 * @method bool isIblockElementIdFilled()
	 * @method bool isIblockElementIdChanged()
	 * @method \string getValue()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty13 setValue(\string|\Bitrix\Main\DB\SqlExpression $value)
	 * @method bool hasValue()
	 * @method bool isValueFilled()
	 * @method bool isValueChanged()
	 * @method \string remindActualValue()
	 * @method \string requireValue()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty13 resetValue()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty13 unsetValue()
	 * @method \string fillValue()
	 *
	 * Common methods:
	 * ---------------
	 *
	 * @property-read \Bitrix\Main\ORM\Entity $entity
	 * @property-read array $primary
	 * @property-read int $state @see \Bitrix\Main\ORM\Objectify\State
	 * @property-read \Bitrix\Main\Type\Dictionary $customData
	 * @property \Bitrix\Main\Authentication\Context $authContext
	 * @method mixed get($fieldName)
	 * @method mixed remindActual($fieldName)
	 * @method mixed require($fieldName)
	 * @method bool has($fieldName)
	 * @method bool isFilled($fieldName)
	 * @method bool isChanged($fieldName)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty13 set($fieldName, $value)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty13 reset($fieldName)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty13 unset($fieldName)
	 * @method void addTo($fieldName, $value)
	 * @method void removeFrom($fieldName, $value)
	 * @method void removeAll($fieldName)
	 * @method \Bitrix\Main\ORM\Data\Result delete()
	 * @method mixed fill($fields = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL) flag or array of field names
	 * @method mixed[] collectValues($valuesType = \Bitrix\Main\ORM\Objectify\Values::ALL, $fieldsMask = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL)
	 * @method \Bitrix\Main\ORM\Data\AddResult|\Bitrix\Main\ORM\Data\UpdateResult|\Bitrix\Main\ORM\Data\Result save()
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty13 wakeUp($data)
	 */
	class EO_IblockProperty13 {
		/* @var \Bitrix\Iblock\Elements\IblockProperty13Table */
		static public $dataClass = '\Bitrix\Iblock\Elements\IblockProperty13Table';
		/**
		 * @param bool|array $setDefaultValues
		 */
		public function __construct($setDefaultValues = true) {}
	}
}
namespace Bitrix\Iblock\Elements {
	/**
	 * EO_IblockProperty13_Collection
	 *
	 * Custom methods:
	 * ---------------
	 *
	 * @method \int[] getIblockElementIdList()
	 * @method \string[] getValueList()
	 * @method \string[] fillValue()
	 *
	 * Common methods:
	 * ---------------
	 *
	 * @property-read \Bitrix\Main\ORM\Entity $entity
	 * @method void add(\Bitrix\Iblock\Elements\EO_IblockProperty13 $object)
	 * @method bool has(\Bitrix\Iblock\Elements\EO_IblockProperty13 $object)
	 * @method bool hasByPrimary($primary)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty13 getByPrimary($primary)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty13[] getAll()
	 * @method bool remove(\Bitrix\Iblock\Elements\EO_IblockProperty13 $object)
	 * @method void removeByPrimary($primary)
	 * @method array|\Bitrix\Main\ORM\Objectify\Collection|null fill($fields = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL) flag or array of field names
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty13_Collection wakeUp($data)
	 * @method \Bitrix\Main\ORM\Data\Result save($ignoreEvents = false)
	 * @method void offsetSet() ArrayAccess
	 * @method void offsetExists() ArrayAccess
	 * @method void offsetUnset() ArrayAccess
	 * @method void offsetGet() ArrayAccess
	 * @method void rewind() Iterator
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty13 current() Iterator
	 * @method mixed key() Iterator
	 * @method void next() Iterator
	 * @method bool valid() Iterator
	 * @method int count() Countable
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty13_Collection merge(?\Bitrix\Iblock\Elements\EO_IblockProperty13_Collection $collection)
	 * @method bool isEmpty()
	 * @method array collectValues(int $valuesType = \Bitrix\Main\ORM\Objectify\Values::ALL, int $fieldsMask = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL, bool $recursive = false)
	 */
	class EO_IblockProperty13_Collection implements \ArrayAccess, \Iterator, \Countable {
		/* @var \Bitrix\Iblock\Elements\IblockProperty13Table */
		static public $dataClass = '\Bitrix\Iblock\Elements\IblockProperty13Table';
	}
}
namespace Bitrix\Iblock\Elements {
	/**
	 * @method static EO_IblockProperty13_Query query()
	 * @method static EO_IblockProperty13_Result getByPrimary($primary, array $parameters = [])
	 * @method static EO_IblockProperty13_Result getById($id)
	 * @method static EO_IblockProperty13_Result getList(array $parameters = [])
	 * @method static EO_IblockProperty13_Entity getEntity()
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty13 createObject($setDefaultValues = true)
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty13_Collection createCollection()
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty13 wakeUpObject($row)
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty13_Collection wakeUpCollection($rows)
	 */
	class IblockProperty13Table extends \Bitrix\Main\ORM\Data\DataManager {}
	/**
	 * Common methods:
	 * ---------------
	 *
	 * @method EO_IblockProperty13_Result exec()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty13 fetchObject()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty13_Collection fetchCollection()
	 */
	class EO_IblockProperty13_Query extends \Bitrix\Main\ORM\Query\Query {}
	/**
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty13 fetchObject()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty13_Collection fetchCollection()
	 */
	class EO_IblockProperty13_Result extends \Bitrix\Main\ORM\Query\Result {}
	/**
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty13 createObject($setDefaultValues = true)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty13_Collection createCollection()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty13 wakeUpObject($row)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty13_Collection wakeUpCollection($rows)
	 */
	class EO_IblockProperty13_Entity extends \Bitrix\Main\ORM\Entity {}
}
/* ORMENTITYANNOTATION:Bitrix\Iblock\Elements\ElementAIChatsTable */
namespace Bitrix\Iblock\Elements {
	/**
	 * EO_ElementAIChats
	 * @see \Bitrix\Iblock\Elements\ElementAIChatsTable
	 *
	 * Custom methods:
	 * ---------------
	 *
	 * @method \int getId()
	 * @method \Bitrix\Iblock\Elements\EO_ElementAIChats setId(\int|\Bitrix\Main\DB\SqlExpression $id)
	 * @method bool hasId()
	 * @method bool isIdFilled()
	 * @method bool isIdChanged()
	 * @method \Bitrix\Main\Type\DateTime getTimestampX()
	 * @method \Bitrix\Iblock\Elements\EO_ElementAIChats setTimestampX(\Bitrix\Main\Type\DateTime|\Bitrix\Main\DB\SqlExpression $timestampX)
	 * @method bool hasTimestampX()
	 * @method bool isTimestampXFilled()
	 * @method bool isTimestampXChanged()
	 * @method \Bitrix\Main\Type\DateTime remindActualTimestampX()
	 * @method \Bitrix\Main\Type\DateTime requireTimestampX()
	 * @method \Bitrix\Iblock\Elements\EO_ElementAIChats resetTimestampX()
	 * @method \Bitrix\Iblock\Elements\EO_ElementAIChats unsetTimestampX()
	 * @method \Bitrix\Main\Type\DateTime fillTimestampX()
	 * @method \int getModifiedBy()
	 * @method \Bitrix\Iblock\Elements\EO_ElementAIChats setModifiedBy(\int|\Bitrix\Main\DB\SqlExpression $modifiedBy)
	 * @method bool hasModifiedBy()
	 * @method bool isModifiedByFilled()
	 * @method bool isModifiedByChanged()
	 * @method \int remindActualModifiedBy()
	 * @method \int requireModifiedBy()
	 * @method \Bitrix\Iblock\Elements\EO_ElementAIChats resetModifiedBy()
	 * @method \Bitrix\Iblock\Elements\EO_ElementAIChats unsetModifiedBy()
	 * @method \int fillModifiedBy()
	 * @method \Bitrix\Main\Type\DateTime getDateCreate()
	 * @method \Bitrix\Iblock\Elements\EO_ElementAIChats setDateCreate(\Bitrix\Main\Type\DateTime|\Bitrix\Main\DB\SqlExpression $dateCreate)
	 * @method bool hasDateCreate()
	 * @method bool isDateCreateFilled()
	 * @method bool isDateCreateChanged()
	 * @method \Bitrix\Main\Type\DateTime remindActualDateCreate()
	 * @method \Bitrix\Main\Type\DateTime requireDateCreate()
	 * @method \Bitrix\Iblock\Elements\EO_ElementAIChats resetDateCreate()
	 * @method \Bitrix\Iblock\Elements\EO_ElementAIChats unsetDateCreate()
	 * @method \Bitrix\Main\Type\DateTime fillDateCreate()
	 * @method \int getCreatedBy()
	 * @method \Bitrix\Iblock\Elements\EO_ElementAIChats setCreatedBy(\int|\Bitrix\Main\DB\SqlExpression $createdBy)
	 * @method bool hasCreatedBy()
	 * @method bool isCreatedByFilled()
	 * @method bool isCreatedByChanged()
	 * @method \int remindActualCreatedBy()
	 * @method \int requireCreatedBy()
	 * @method \Bitrix\Iblock\Elements\EO_ElementAIChats resetCreatedBy()
	 * @method \Bitrix\Iblock\Elements\EO_ElementAIChats unsetCreatedBy()
	 * @method \int fillCreatedBy()
	 * @method \int getIblockId()
	 * @method \Bitrix\Iblock\Elements\EO_ElementAIChats setIblockId(\int|\Bitrix\Main\DB\SqlExpression $iblockId)
	 * @method bool hasIblockId()
	 * @method bool isIblockIdFilled()
	 * @method bool isIblockIdChanged()
	 * @method \int remindActualIblockId()
	 * @method \int requireIblockId()
	 * @method \Bitrix\Iblock\Elements\EO_ElementAIChats resetIblockId()
	 * @method \Bitrix\Iblock\Elements\EO_ElementAIChats unsetIblockId()
	 * @method \int fillIblockId()
	 * @method \int getIblockSectionId()
	 * @method \Bitrix\Iblock\Elements\EO_ElementAIChats setIblockSectionId(\int|\Bitrix\Main\DB\SqlExpression $iblockSectionId)
	 * @method bool hasIblockSectionId()
	 * @method bool isIblockSectionIdFilled()
	 * @method bool isIblockSectionIdChanged()
	 * @method \int remindActualIblockSectionId()
	 * @method \int requireIblockSectionId()
	 * @method \Bitrix\Iblock\Elements\EO_ElementAIChats resetIblockSectionId()
	 * @method \Bitrix\Iblock\Elements\EO_ElementAIChats unsetIblockSectionId()
	 * @method \int fillIblockSectionId()
	 * @method \boolean getActive()
	 * @method \Bitrix\Iblock\Elements\EO_ElementAIChats setActive(\boolean|\Bitrix\Main\DB\SqlExpression $active)
	 * @method bool hasActive()
	 * @method bool isActiveFilled()
	 * @method bool isActiveChanged()
	 * @method \boolean remindActualActive()
	 * @method \boolean requireActive()
	 * @method \Bitrix\Iblock\Elements\EO_ElementAIChats resetActive()
	 * @method \Bitrix\Iblock\Elements\EO_ElementAIChats unsetActive()
	 * @method \boolean fillActive()
	 * @method \Bitrix\Main\Type\DateTime getActiveFrom()
	 * @method \Bitrix\Iblock\Elements\EO_ElementAIChats setActiveFrom(\Bitrix\Main\Type\DateTime|\Bitrix\Main\DB\SqlExpression $activeFrom)
	 * @method bool hasActiveFrom()
	 * @method bool isActiveFromFilled()
	 * @method bool isActiveFromChanged()
	 * @method \Bitrix\Main\Type\DateTime remindActualActiveFrom()
	 * @method \Bitrix\Main\Type\DateTime requireActiveFrom()
	 * @method \Bitrix\Iblock\Elements\EO_ElementAIChats resetActiveFrom()
	 * @method \Bitrix\Iblock\Elements\EO_ElementAIChats unsetActiveFrom()
	 * @method \Bitrix\Main\Type\DateTime fillActiveFrom()
	 * @method \Bitrix\Main\Type\DateTime getActiveTo()
	 * @method \Bitrix\Iblock\Elements\EO_ElementAIChats setActiveTo(\Bitrix\Main\Type\DateTime|\Bitrix\Main\DB\SqlExpression $activeTo)
	 * @method bool hasActiveTo()
	 * @method bool isActiveToFilled()
	 * @method bool isActiveToChanged()
	 * @method \Bitrix\Main\Type\DateTime remindActualActiveTo()
	 * @method \Bitrix\Main\Type\DateTime requireActiveTo()
	 * @method \Bitrix\Iblock\Elements\EO_ElementAIChats resetActiveTo()
	 * @method \Bitrix\Iblock\Elements\EO_ElementAIChats unsetActiveTo()
	 * @method \Bitrix\Main\Type\DateTime fillActiveTo()
	 * @method \int getSort()
	 * @method \Bitrix\Iblock\Elements\EO_ElementAIChats setSort(\int|\Bitrix\Main\DB\SqlExpression $sort)
	 * @method bool hasSort()
	 * @method bool isSortFilled()
	 * @method bool isSortChanged()
	 * @method \int remindActualSort()
	 * @method \int requireSort()
	 * @method \Bitrix\Iblock\Elements\EO_ElementAIChats resetSort()
	 * @method \Bitrix\Iblock\Elements\EO_ElementAIChats unsetSort()
	 * @method \int fillSort()
	 * @method \string getName()
	 * @method \Bitrix\Iblock\Elements\EO_ElementAIChats setName(\string|\Bitrix\Main\DB\SqlExpression $name)
	 * @method bool hasName()
	 * @method bool isNameFilled()
	 * @method bool isNameChanged()
	 * @method \string remindActualName()
	 * @method \string requireName()
	 * @method \Bitrix\Iblock\Elements\EO_ElementAIChats resetName()
	 * @method \Bitrix\Iblock\Elements\EO_ElementAIChats unsetName()
	 * @method \string fillName()
	 * @method \int getPreviewPicture()
	 * @method \Bitrix\Iblock\Elements\EO_ElementAIChats setPreviewPicture(\int|\Bitrix\Main\DB\SqlExpression $previewPicture)
	 * @method bool hasPreviewPicture()
	 * @method bool isPreviewPictureFilled()
	 * @method bool isPreviewPictureChanged()
	 * @method \int remindActualPreviewPicture()
	 * @method \int requirePreviewPicture()
	 * @method \Bitrix\Iblock\Elements\EO_ElementAIChats resetPreviewPicture()
	 * @method \Bitrix\Iblock\Elements\EO_ElementAIChats unsetPreviewPicture()
	 * @method \int fillPreviewPicture()
	 * @method \string getPreviewText()
	 * @method \Bitrix\Iblock\Elements\EO_ElementAIChats setPreviewText(\string|\Bitrix\Main\DB\SqlExpression $previewText)
	 * @method bool hasPreviewText()
	 * @method bool isPreviewTextFilled()
	 * @method bool isPreviewTextChanged()
	 * @method \string remindActualPreviewText()
	 * @method \string requirePreviewText()
	 * @method \Bitrix\Iblock\Elements\EO_ElementAIChats resetPreviewText()
	 * @method \Bitrix\Iblock\Elements\EO_ElementAIChats unsetPreviewText()
	 * @method \string fillPreviewText()
	 * @method \string getPreviewTextType()
	 * @method \Bitrix\Iblock\Elements\EO_ElementAIChats setPreviewTextType(\string|\Bitrix\Main\DB\SqlExpression $previewTextType)
	 * @method bool hasPreviewTextType()
	 * @method bool isPreviewTextTypeFilled()
	 * @method bool isPreviewTextTypeChanged()
	 * @method \string remindActualPreviewTextType()
	 * @method \string requirePreviewTextType()
	 * @method \Bitrix\Iblock\Elements\EO_ElementAIChats resetPreviewTextType()
	 * @method \Bitrix\Iblock\Elements\EO_ElementAIChats unsetPreviewTextType()
	 * @method \string fillPreviewTextType()
	 * @method \int getDetailPicture()
	 * @method \Bitrix\Iblock\Elements\EO_ElementAIChats setDetailPicture(\int|\Bitrix\Main\DB\SqlExpression $detailPicture)
	 * @method bool hasDetailPicture()
	 * @method bool isDetailPictureFilled()
	 * @method bool isDetailPictureChanged()
	 * @method \int remindActualDetailPicture()
	 * @method \int requireDetailPicture()
	 * @method \Bitrix\Iblock\Elements\EO_ElementAIChats resetDetailPicture()
	 * @method \Bitrix\Iblock\Elements\EO_ElementAIChats unsetDetailPicture()
	 * @method \int fillDetailPicture()
	 * @method \string getDetailText()
	 * @method \Bitrix\Iblock\Elements\EO_ElementAIChats setDetailText(\string|\Bitrix\Main\DB\SqlExpression $detailText)
	 * @method bool hasDetailText()
	 * @method bool isDetailTextFilled()
	 * @method bool isDetailTextChanged()
	 * @method \string remindActualDetailText()
	 * @method \string requireDetailText()
	 * @method \Bitrix\Iblock\Elements\EO_ElementAIChats resetDetailText()
	 * @method \Bitrix\Iblock\Elements\EO_ElementAIChats unsetDetailText()
	 * @method \string fillDetailText()
	 * @method \string getDetailTextType()
	 * @method \Bitrix\Iblock\Elements\EO_ElementAIChats setDetailTextType(\string|\Bitrix\Main\DB\SqlExpression $detailTextType)
	 * @method bool hasDetailTextType()
	 * @method bool isDetailTextTypeFilled()
	 * @method bool isDetailTextTypeChanged()
	 * @method \string remindActualDetailTextType()
	 * @method \string requireDetailTextType()
	 * @method \Bitrix\Iblock\Elements\EO_ElementAIChats resetDetailTextType()
	 * @method \Bitrix\Iblock\Elements\EO_ElementAIChats unsetDetailTextType()
	 * @method \string fillDetailTextType()
	 * @method \string getSearchableContent()
	 * @method \Bitrix\Iblock\Elements\EO_ElementAIChats setSearchableContent(\string|\Bitrix\Main\DB\SqlExpression $searchableContent)
	 * @method bool hasSearchableContent()
	 * @method bool isSearchableContentFilled()
	 * @method bool isSearchableContentChanged()
	 * @method \string remindActualSearchableContent()
	 * @method \string requireSearchableContent()
	 * @method \Bitrix\Iblock\Elements\EO_ElementAIChats resetSearchableContent()
	 * @method \Bitrix\Iblock\Elements\EO_ElementAIChats unsetSearchableContent()
	 * @method \string fillSearchableContent()
	 * @method \int getWfStatusId()
	 * @method \Bitrix\Iblock\Elements\EO_ElementAIChats setWfStatusId(\int|\Bitrix\Main\DB\SqlExpression $wfStatusId)
	 * @method bool hasWfStatusId()
	 * @method bool isWfStatusIdFilled()
	 * @method bool isWfStatusIdChanged()
	 * @method \int remindActualWfStatusId()
	 * @method \int requireWfStatusId()
	 * @method \Bitrix\Iblock\Elements\EO_ElementAIChats resetWfStatusId()
	 * @method \Bitrix\Iblock\Elements\EO_ElementAIChats unsetWfStatusId()
	 * @method \int fillWfStatusId()
	 * @method \int getWfParentElementId()
	 * @method \Bitrix\Iblock\Elements\EO_ElementAIChats setWfParentElementId(\int|\Bitrix\Main\DB\SqlExpression $wfParentElementId)
	 * @method bool hasWfParentElementId()
	 * @method bool isWfParentElementIdFilled()
	 * @method bool isWfParentElementIdChanged()
	 * @method \int remindActualWfParentElementId()
	 * @method \int requireWfParentElementId()
	 * @method \Bitrix\Iblock\Elements\EO_ElementAIChats resetWfParentElementId()
	 * @method \Bitrix\Iblock\Elements\EO_ElementAIChats unsetWfParentElementId()
	 * @method \int fillWfParentElementId()
	 * @method \string getWfNew()
	 * @method \Bitrix\Iblock\Elements\EO_ElementAIChats setWfNew(\string|\Bitrix\Main\DB\SqlExpression $wfNew)
	 * @method bool hasWfNew()
	 * @method bool isWfNewFilled()
	 * @method bool isWfNewChanged()
	 * @method \string remindActualWfNew()
	 * @method \string requireWfNew()
	 * @method \Bitrix\Iblock\Elements\EO_ElementAIChats resetWfNew()
	 * @method \Bitrix\Iblock\Elements\EO_ElementAIChats unsetWfNew()
	 * @method \string fillWfNew()
	 * @method \int getWfLockedBy()
	 * @method \Bitrix\Iblock\Elements\EO_ElementAIChats setWfLockedBy(\int|\Bitrix\Main\DB\SqlExpression $wfLockedBy)
	 * @method bool hasWfLockedBy()
	 * @method bool isWfLockedByFilled()
	 * @method bool isWfLockedByChanged()
	 * @method \int remindActualWfLockedBy()
	 * @method \int requireWfLockedBy()
	 * @method \Bitrix\Iblock\Elements\EO_ElementAIChats resetWfLockedBy()
	 * @method \Bitrix\Iblock\Elements\EO_ElementAIChats unsetWfLockedBy()
	 * @method \int fillWfLockedBy()
	 * @method \Bitrix\Main\Type\DateTime getWfDateLock()
	 * @method \Bitrix\Iblock\Elements\EO_ElementAIChats setWfDateLock(\Bitrix\Main\Type\DateTime|\Bitrix\Main\DB\SqlExpression $wfDateLock)
	 * @method bool hasWfDateLock()
	 * @method bool isWfDateLockFilled()
	 * @method bool isWfDateLockChanged()
	 * @method \Bitrix\Main\Type\DateTime remindActualWfDateLock()
	 * @method \Bitrix\Main\Type\DateTime requireWfDateLock()
	 * @method \Bitrix\Iblock\Elements\EO_ElementAIChats resetWfDateLock()
	 * @method \Bitrix\Iblock\Elements\EO_ElementAIChats unsetWfDateLock()
	 * @method \Bitrix\Main\Type\DateTime fillWfDateLock()
	 * @method \string getWfComments()
	 * @method \Bitrix\Iblock\Elements\EO_ElementAIChats setWfComments(\string|\Bitrix\Main\DB\SqlExpression $wfComments)
	 * @method bool hasWfComments()
	 * @method bool isWfCommentsFilled()
	 * @method bool isWfCommentsChanged()
	 * @method \string remindActualWfComments()
	 * @method \string requireWfComments()
	 * @method \Bitrix\Iblock\Elements\EO_ElementAIChats resetWfComments()
	 * @method \Bitrix\Iblock\Elements\EO_ElementAIChats unsetWfComments()
	 * @method \string fillWfComments()
	 * @method \boolean getInSections()
	 * @method \Bitrix\Iblock\Elements\EO_ElementAIChats setInSections(\boolean|\Bitrix\Main\DB\SqlExpression $inSections)
	 * @method bool hasInSections()
	 * @method bool isInSectionsFilled()
	 * @method bool isInSectionsChanged()
	 * @method \boolean remindActualInSections()
	 * @method \boolean requireInSections()
	 * @method \Bitrix\Iblock\Elements\EO_ElementAIChats resetInSections()
	 * @method \Bitrix\Iblock\Elements\EO_ElementAIChats unsetInSections()
	 * @method \boolean fillInSections()
	 * @method \string getXmlId()
	 * @method \Bitrix\Iblock\Elements\EO_ElementAIChats setXmlId(\string|\Bitrix\Main\DB\SqlExpression $xmlId)
	 * @method bool hasXmlId()
	 * @method bool isXmlIdFilled()
	 * @method bool isXmlIdChanged()
	 * @method \string remindActualXmlId()
	 * @method \string requireXmlId()
	 * @method \Bitrix\Iblock\Elements\EO_ElementAIChats resetXmlId()
	 * @method \Bitrix\Iblock\Elements\EO_ElementAIChats unsetXmlId()
	 * @method \string fillXmlId()
	 * @method \string getCode()
	 * @method \Bitrix\Iblock\Elements\EO_ElementAIChats setCode(\string|\Bitrix\Main\DB\SqlExpression $code)
	 * @method bool hasCode()
	 * @method bool isCodeFilled()
	 * @method bool isCodeChanged()
	 * @method \string remindActualCode()
	 * @method \string requireCode()
	 * @method \Bitrix\Iblock\Elements\EO_ElementAIChats resetCode()
	 * @method \Bitrix\Iblock\Elements\EO_ElementAIChats unsetCode()
	 * @method \string fillCode()
	 * @method \string getTags()
	 * @method \Bitrix\Iblock\Elements\EO_ElementAIChats setTags(\string|\Bitrix\Main\DB\SqlExpression $tags)
	 * @method bool hasTags()
	 * @method bool isTagsFilled()
	 * @method bool isTagsChanged()
	 * @method \string remindActualTags()
	 * @method \string requireTags()
	 * @method \Bitrix\Iblock\Elements\EO_ElementAIChats resetTags()
	 * @method \Bitrix\Iblock\Elements\EO_ElementAIChats unsetTags()
	 * @method \string fillTags()
	 * @method \string getTmpId()
	 * @method \Bitrix\Iblock\Elements\EO_ElementAIChats setTmpId(\string|\Bitrix\Main\DB\SqlExpression $tmpId)
	 * @method bool hasTmpId()
	 * @method bool isTmpIdFilled()
	 * @method bool isTmpIdChanged()
	 * @method \string remindActualTmpId()
	 * @method \string requireTmpId()
	 * @method \Bitrix\Iblock\Elements\EO_ElementAIChats resetTmpId()
	 * @method \Bitrix\Iblock\Elements\EO_ElementAIChats unsetTmpId()
	 * @method \string fillTmpId()
	 * @method \int getShowCounter()
	 * @method \Bitrix\Iblock\Elements\EO_ElementAIChats setShowCounter(\int|\Bitrix\Main\DB\SqlExpression $showCounter)
	 * @method bool hasShowCounter()
	 * @method bool isShowCounterFilled()
	 * @method bool isShowCounterChanged()
	 * @method \int remindActualShowCounter()
	 * @method \int requireShowCounter()
	 * @method \Bitrix\Iblock\Elements\EO_ElementAIChats resetShowCounter()
	 * @method \Bitrix\Iblock\Elements\EO_ElementAIChats unsetShowCounter()
	 * @method \int fillShowCounter()
	 * @method \Bitrix\Main\Type\DateTime getShowCounterStart()
	 * @method \Bitrix\Iblock\Elements\EO_ElementAIChats setShowCounterStart(\Bitrix\Main\Type\DateTime|\Bitrix\Main\DB\SqlExpression $showCounterStart)
	 * @method bool hasShowCounterStart()
	 * @method bool isShowCounterStartFilled()
	 * @method bool isShowCounterStartChanged()
	 * @method \Bitrix\Main\Type\DateTime remindActualShowCounterStart()
	 * @method \Bitrix\Main\Type\DateTime requireShowCounterStart()
	 * @method \Bitrix\Iblock\Elements\EO_ElementAIChats resetShowCounterStart()
	 * @method \Bitrix\Iblock\Elements\EO_ElementAIChats unsetShowCounterStart()
	 * @method \Bitrix\Main\Type\DateTime fillShowCounterStart()
	 * @method \Bitrix\Iblock\Iblock getIblock()
	 * @method \Bitrix\Iblock\Iblock remindActualIblock()
	 * @method \Bitrix\Iblock\Iblock requireIblock()
	 * @method \Bitrix\Iblock\Elements\EO_ElementAIChats setIblock(\Bitrix\Iblock\Iblock $object)
	 * @method \Bitrix\Iblock\Elements\EO_ElementAIChats resetIblock()
	 * @method \Bitrix\Iblock\Elements\EO_ElementAIChats unsetIblock()
	 * @method bool hasIblock()
	 * @method bool isIblockFilled()
	 * @method bool isIblockChanged()
	 * @method \Bitrix\Iblock\Iblock fillIblock()
	 * @method \Bitrix\Iblock\EO_Element getWfParentElement()
	 * @method \Bitrix\Iblock\EO_Element remindActualWfParentElement()
	 * @method \Bitrix\Iblock\EO_Element requireWfParentElement()
	 * @method \Bitrix\Iblock\Elements\EO_ElementAIChats setWfParentElement(\Bitrix\Iblock\EO_Element $object)
	 * @method \Bitrix\Iblock\Elements\EO_ElementAIChats resetWfParentElement()
	 * @method \Bitrix\Iblock\Elements\EO_ElementAIChats unsetWfParentElement()
	 * @method bool hasWfParentElement()
	 * @method bool isWfParentElementFilled()
	 * @method bool isWfParentElementChanged()
	 * @method \Bitrix\Iblock\EO_Element fillWfParentElement()
	 * @method \Bitrix\Iblock\EO_Section getIblockSection()
	 * @method \Bitrix\Iblock\EO_Section remindActualIblockSection()
	 * @method \Bitrix\Iblock\EO_Section requireIblockSection()
	 * @method \Bitrix\Iblock\Elements\EO_ElementAIChats setIblockSection(\Bitrix\Iblock\EO_Section $object)
	 * @method \Bitrix\Iblock\Elements\EO_ElementAIChats resetIblockSection()
	 * @method \Bitrix\Iblock\Elements\EO_ElementAIChats unsetIblockSection()
	 * @method bool hasIblockSection()
	 * @method bool isIblockSectionFilled()
	 * @method bool isIblockSectionChanged()
	 * @method \Bitrix\Iblock\EO_Section fillIblockSection()
	 * @method \Bitrix\Main\EO_User getModifiedByUser()
	 * @method \Bitrix\Main\EO_User remindActualModifiedByUser()
	 * @method \Bitrix\Main\EO_User requireModifiedByUser()
	 * @method \Bitrix\Iblock\Elements\EO_ElementAIChats setModifiedByUser(\Bitrix\Main\EO_User $object)
	 * @method \Bitrix\Iblock\Elements\EO_ElementAIChats resetModifiedByUser()
	 * @method \Bitrix\Iblock\Elements\EO_ElementAIChats unsetModifiedByUser()
	 * @method bool hasModifiedByUser()
	 * @method bool isModifiedByUserFilled()
	 * @method bool isModifiedByUserChanged()
	 * @method \Bitrix\Main\EO_User fillModifiedByUser()
	 * @method \Bitrix\Main\EO_User getCreatedByUser()
	 * @method \Bitrix\Main\EO_User remindActualCreatedByUser()
	 * @method \Bitrix\Main\EO_User requireCreatedByUser()
	 * @method \Bitrix\Iblock\Elements\EO_ElementAIChats setCreatedByUser(\Bitrix\Main\EO_User $object)
	 * @method \Bitrix\Iblock\Elements\EO_ElementAIChats resetCreatedByUser()
	 * @method \Bitrix\Iblock\Elements\EO_ElementAIChats unsetCreatedByUser()
	 * @method bool hasCreatedByUser()
	 * @method bool isCreatedByUserFilled()
	 * @method bool isCreatedByUserChanged()
	 * @method \Bitrix\Main\EO_User fillCreatedByUser()
	 * @method \Bitrix\Main\EO_User getWfLockedByUser()
	 * @method \Bitrix\Main\EO_User remindActualWfLockedByUser()
	 * @method \Bitrix\Main\EO_User requireWfLockedByUser()
	 * @method \Bitrix\Iblock\Elements\EO_ElementAIChats setWfLockedByUser(\Bitrix\Main\EO_User $object)
	 * @method \Bitrix\Iblock\Elements\EO_ElementAIChats resetWfLockedByUser()
	 * @method \Bitrix\Iblock\Elements\EO_ElementAIChats unsetWfLockedByUser()
	 * @method bool hasWfLockedByUser()
	 * @method bool isWfLockedByUserFilled()
	 * @method bool isWfLockedByUserChanged()
	 * @method \Bitrix\Main\EO_User fillWfLockedByUser()
	 * @method \Bitrix\Iblock\EO_Section_Collection getSections()
	 * @method \Bitrix\Iblock\EO_Section_Collection requireSections()
	 * @method \Bitrix\Iblock\EO_Section_Collection fillSections()
	 * @method bool hasSections()
	 * @method bool isSectionsFilled()
	 * @method bool isSectionsChanged()
	 * @method void addToSections(\Bitrix\Iblock\EO_Section $section)
	 * @method void removeFromSections(\Bitrix\Iblock\EO_Section $section)
	 * @method void removeAllSections()
	 * @method \Bitrix\Iblock\Elements\EO_ElementAIChats resetSections()
	 * @method \Bitrix\Iblock\Elements\EO_ElementAIChats unsetSections()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty15 getToken()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty15 remindActualToken()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty15 requireToken()
	 * @method \Bitrix\Iblock\Elements\EO_ElementAIChats setToken(\Bitrix\Iblock\Elements\EO_IblockProperty15|\Bitrix\Iblock\ORM\PropertyValue|\string $object)
	 * @method \Bitrix\Iblock\Elements\EO_ElementAIChats resetToken()
	 * @method \Bitrix\Iblock\Elements\EO_ElementAIChats unsetToken()
	 * @method bool hasToken()
	 * @method bool isTokenFilled()
	 * @method bool isTokenChanged()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty15 fillToken()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty16 getClass()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty16 remindActualClass()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty16 requireClass()
	 * @method \Bitrix\Iblock\Elements\EO_ElementAIChats setClass(\Bitrix\Iblock\Elements\EO_IblockProperty16|\Bitrix\Iblock\ORM\PropertyValue|\string $object)
	 * @method \Bitrix\Iblock\Elements\EO_ElementAIChats resetClass()
	 * @method \Bitrix\Iblock\Elements\EO_ElementAIChats unsetClass()
	 * @method bool hasClass()
	 * @method bool isClassFilled()
	 * @method bool isClassChanged()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty16 fillClass()
	 *
	 * Common methods:
	 * ---------------
	 *
	 * @property-read \Bitrix\Main\ORM\Entity $entity
	 * @property-read array $primary
	 * @property-read int $state @see \Bitrix\Main\ORM\Objectify\State
	 * @property-read \Bitrix\Main\Type\Dictionary $customData
	 * @property \Bitrix\Main\Authentication\Context $authContext
	 * @method mixed get($fieldName)
	 * @method mixed remindActual($fieldName)
	 * @method mixed require($fieldName)
	 * @method bool has($fieldName)
	 * @method bool isFilled($fieldName)
	 * @method bool isChanged($fieldName)
	 * @method \Bitrix\Iblock\Elements\EO_ElementAIChats set($fieldName, $value)
	 * @method \Bitrix\Iblock\Elements\EO_ElementAIChats reset($fieldName)
	 * @method \Bitrix\Iblock\Elements\EO_ElementAIChats unset($fieldName)
	 * @method void addTo($fieldName, $value)
	 * @method void removeFrom($fieldName, $value)
	 * @method void removeAll($fieldName)
	 * @method \Bitrix\Main\ORM\Data\Result delete()
	 * @method mixed fill($fields = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL) flag or array of field names
	 * @method mixed[] collectValues($valuesType = \Bitrix\Main\ORM\Objectify\Values::ALL, $fieldsMask = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL)
	 * @method \Bitrix\Main\ORM\Data\AddResult|\Bitrix\Main\ORM\Data\UpdateResult|\Bitrix\Main\ORM\Data\Result save()
	 * @method static \Bitrix\Iblock\Elements\EO_ElementAIChats wakeUp($data)
	 */
	class EO_ElementAIChats {
		/* @var \Bitrix\Iblock\Elements\ElementAIChatsTable */
		static public $dataClass = '\Bitrix\Iblock\Elements\ElementAIChatsTable';
		/**
		 * @param bool|array $setDefaultValues
		 */
		public function __construct($setDefaultValues = true) {}
	}
}
namespace Bitrix\Iblock\Elements {
	/**
	 * EO_ElementAIChats_Collection
	 *
	 * Custom methods:
	 * ---------------
	 *
	 * @method \int[] getIdList()
	 * @method \Bitrix\Main\Type\DateTime[] getTimestampXList()
	 * @method \Bitrix\Main\Type\DateTime[] fillTimestampX()
	 * @method \int[] getModifiedByList()
	 * @method \int[] fillModifiedBy()
	 * @method \Bitrix\Main\Type\DateTime[] getDateCreateList()
	 * @method \Bitrix\Main\Type\DateTime[] fillDateCreate()
	 * @method \int[] getCreatedByList()
	 * @method \int[] fillCreatedBy()
	 * @method \int[] getIblockIdList()
	 * @method \int[] fillIblockId()
	 * @method \int[] getIblockSectionIdList()
	 * @method \int[] fillIblockSectionId()
	 * @method \boolean[] getActiveList()
	 * @method \boolean[] fillActive()
	 * @method \Bitrix\Main\Type\DateTime[] getActiveFromList()
	 * @method \Bitrix\Main\Type\DateTime[] fillActiveFrom()
	 * @method \Bitrix\Main\Type\DateTime[] getActiveToList()
	 * @method \Bitrix\Main\Type\DateTime[] fillActiveTo()
	 * @method \int[] getSortList()
	 * @method \int[] fillSort()
	 * @method \string[] getNameList()
	 * @method \string[] fillName()
	 * @method \int[] getPreviewPictureList()
	 * @method \int[] fillPreviewPicture()
	 * @method \string[] getPreviewTextList()
	 * @method \string[] fillPreviewText()
	 * @method \string[] getPreviewTextTypeList()
	 * @method \string[] fillPreviewTextType()
	 * @method \int[] getDetailPictureList()
	 * @method \int[] fillDetailPicture()
	 * @method \string[] getDetailTextList()
	 * @method \string[] fillDetailText()
	 * @method \string[] getDetailTextTypeList()
	 * @method \string[] fillDetailTextType()
	 * @method \string[] getSearchableContentList()
	 * @method \string[] fillSearchableContent()
	 * @method \int[] getWfStatusIdList()
	 * @method \int[] fillWfStatusId()
	 * @method \int[] getWfParentElementIdList()
	 * @method \int[] fillWfParentElementId()
	 * @method \string[] getWfNewList()
	 * @method \string[] fillWfNew()
	 * @method \int[] getWfLockedByList()
	 * @method \int[] fillWfLockedBy()
	 * @method \Bitrix\Main\Type\DateTime[] getWfDateLockList()
	 * @method \Bitrix\Main\Type\DateTime[] fillWfDateLock()
	 * @method \string[] getWfCommentsList()
	 * @method \string[] fillWfComments()
	 * @method \boolean[] getInSectionsList()
	 * @method \boolean[] fillInSections()
	 * @method \string[] getXmlIdList()
	 * @method \string[] fillXmlId()
	 * @method \string[] getCodeList()
	 * @method \string[] fillCode()
	 * @method \string[] getTagsList()
	 * @method \string[] fillTags()
	 * @method \string[] getTmpIdList()
	 * @method \string[] fillTmpId()
	 * @method \int[] getShowCounterList()
	 * @method \int[] fillShowCounter()
	 * @method \Bitrix\Main\Type\DateTime[] getShowCounterStartList()
	 * @method \Bitrix\Main\Type\DateTime[] fillShowCounterStart()
	 * @method \Bitrix\Iblock\Iblock[] getIblockList()
	 * @method \Bitrix\Iblock\Elements\EO_ElementAIChats_Collection getIblockCollection()
	 * @method \Bitrix\Iblock\EO_Iblock_Collection fillIblock()
	 * @method \Bitrix\Iblock\EO_Element[] getWfParentElementList()
	 * @method \Bitrix\Iblock\Elements\EO_ElementAIChats_Collection getWfParentElementCollection()
	 * @method \Bitrix\Iblock\EO_Element_Collection fillWfParentElement()
	 * @method \Bitrix\Iblock\EO_Section[] getIblockSectionList()
	 * @method \Bitrix\Iblock\Elements\EO_ElementAIChats_Collection getIblockSectionCollection()
	 * @method \Bitrix\Iblock\EO_Section_Collection fillIblockSection()
	 * @method \Bitrix\Main\EO_User[] getModifiedByUserList()
	 * @method \Bitrix\Iblock\Elements\EO_ElementAIChats_Collection getModifiedByUserCollection()
	 * @method \Bitrix\Main\EO_User_Collection fillModifiedByUser()
	 * @method \Bitrix\Main\EO_User[] getCreatedByUserList()
	 * @method \Bitrix\Iblock\Elements\EO_ElementAIChats_Collection getCreatedByUserCollection()
	 * @method \Bitrix\Main\EO_User_Collection fillCreatedByUser()
	 * @method \Bitrix\Main\EO_User[] getWfLockedByUserList()
	 * @method \Bitrix\Iblock\Elements\EO_ElementAIChats_Collection getWfLockedByUserCollection()
	 * @method \Bitrix\Main\EO_User_Collection fillWfLockedByUser()
	 * @method \Bitrix\Iblock\EO_Section_Collection[] getSectionsList()
	 * @method \Bitrix\Iblock\EO_Section_Collection getSectionsCollection()
	 * @method \Bitrix\Iblock\EO_Section_Collection fillSections()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty15[] getTokenList()
	 * @method \Bitrix\Iblock\Elements\EO_ElementAIChats_Collection getTokenCollection()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty15_Collection fillToken()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty16[] getClassList()
	 * @method \Bitrix\Iblock\Elements\EO_ElementAIChats_Collection getClassCollection()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty16_Collection fillClass()
	 *
	 * Common methods:
	 * ---------------
	 *
	 * @property-read \Bitrix\Main\ORM\Entity $entity
	 * @method void add(\Bitrix\Iblock\Elements\EO_ElementAIChats $object)
	 * @method bool has(\Bitrix\Iblock\Elements\EO_ElementAIChats $object)
	 * @method bool hasByPrimary($primary)
	 * @method \Bitrix\Iblock\Elements\EO_ElementAIChats getByPrimary($primary)
	 * @method \Bitrix\Iblock\Elements\EO_ElementAIChats[] getAll()
	 * @method bool remove(\Bitrix\Iblock\Elements\EO_ElementAIChats $object)
	 * @method void removeByPrimary($primary)
	 * @method array|\Bitrix\Main\ORM\Objectify\Collection|null fill($fields = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL) flag or array of field names
	 * @method static \Bitrix\Iblock\Elements\EO_ElementAIChats_Collection wakeUp($data)
	 * @method \Bitrix\Main\ORM\Data\Result save($ignoreEvents = false)
	 * @method void offsetSet() ArrayAccess
	 * @method void offsetExists() ArrayAccess
	 * @method void offsetUnset() ArrayAccess
	 * @method void offsetGet() ArrayAccess
	 * @method void rewind() Iterator
	 * @method \Bitrix\Iblock\Elements\EO_ElementAIChats current() Iterator
	 * @method mixed key() Iterator
	 * @method void next() Iterator
	 * @method bool valid() Iterator
	 * @method int count() Countable
	 * @method \Bitrix\Iblock\Elements\EO_ElementAIChats_Collection merge(?\Bitrix\Iblock\Elements\EO_ElementAIChats_Collection $collection)
	 * @method bool isEmpty()
	 * @method array collectValues(int $valuesType = \Bitrix\Main\ORM\Objectify\Values::ALL, int $fieldsMask = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL, bool $recursive = false)
	 */
	class EO_ElementAIChats_Collection implements \ArrayAccess, \Iterator, \Countable {
		/* @var \Bitrix\Iblock\Elements\ElementAIChatsTable */
		static public $dataClass = '\Bitrix\Iblock\Elements\ElementAIChatsTable';
	}
}
namespace Bitrix\Iblock\Elements {
	/**
	 * @method static \Bitrix\Iblock\ORM\Query query()
	 * @method static EO_ElementAIChats_Result getByPrimary($primary, array $parameters = [])
	 * @method static EO_ElementAIChats_Result getById($id)
	 * @method static EO_ElementAIChats_Result getList(array $parameters = [])
	 * @method static EO_ElementAIChats_Entity getEntity()
	 * @method static \Bitrix\Iblock\Elements\EO_ElementAIChats createObject($setDefaultValues = true)
	 * @method static \Bitrix\Iblock\Elements\EO_ElementAIChats_Collection createCollection()
	 * @method static \Bitrix\Iblock\Elements\EO_ElementAIChats wakeUpObject($row)
	 * @method static \Bitrix\Iblock\Elements\EO_ElementAIChats_Collection wakeUpCollection($rows)
	 */
	class ElementAIChatsTable extends \Bitrix\Main\ORM\Data\DataManager {}
	/**
	 * Common methods:
	 * ---------------
	 *
	 * @method EO_ElementAIChats_Result exec()
	 * @method \Bitrix\Iblock\Elements\EO_ElementAIChats fetchObject()
	 * @method \Bitrix\Iblock\Elements\EO_ElementAIChats_Collection fetchCollection()
	 */
	class EO_ElementAIChats_Query extends \Bitrix\Main\ORM\Query\Query {}
	/**
	 * @method \Bitrix\Iblock\Elements\EO_ElementAIChats fetchObject()
	 * @method \Bitrix\Iblock\Elements\EO_ElementAIChats_Collection fetchCollection()
	 */
	class EO_ElementAIChats_Result extends \Bitrix\Main\ORM\Query\Result {}
	/**
	 * @method \Bitrix\Iblock\Elements\EO_ElementAIChats createObject($setDefaultValues = true)
	 * @method \Bitrix\Iblock\Elements\EO_ElementAIChats_Collection createCollection()
	 * @method \Bitrix\Iblock\Elements\EO_ElementAIChats wakeUpObject($row)
	 * @method \Bitrix\Iblock\Elements\EO_ElementAIChats_Collection wakeUpCollection($rows)
	 */
	class EO_ElementAIChats_Entity extends \Bitrix\Main\ORM\Entity {}
}
/* ORMENTITYANNOTATION:Bitrix\Iblock\Elements\IblockProperty14Table */
namespace Bitrix\Iblock\Elements {
	/**
	 * EO_IblockProperty14
	 * @see \Bitrix\Iblock\Elements\IblockProperty14Table
	 *
	 * Custom methods:
	 * ---------------
	 *
	 * @method \int getIblockElementId()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty14 setIblockElementId(\int|\Bitrix\Main\DB\SqlExpression $iblockElementId)
	 * @method bool hasIblockElementId()
	 * @method bool isIblockElementIdFilled()
	 * @method bool isIblockElementIdChanged()
	 * @method \float getValue()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty14 setValue(\float|\Bitrix\Main\DB\SqlExpression $value)
	 * @method bool hasValue()
	 * @method bool isValueFilled()
	 * @method bool isValueChanged()
	 * @method \float remindActualValue()
	 * @method \float requireValue()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty14 resetValue()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty14 unsetValue()
	 * @method \float fillValue()
	 *
	 * Common methods:
	 * ---------------
	 *
	 * @property-read \Bitrix\Main\ORM\Entity $entity
	 * @property-read array $primary
	 * @property-read int $state @see \Bitrix\Main\ORM\Objectify\State
	 * @property-read \Bitrix\Main\Type\Dictionary $customData
	 * @property \Bitrix\Main\Authentication\Context $authContext
	 * @method mixed get($fieldName)
	 * @method mixed remindActual($fieldName)
	 * @method mixed require($fieldName)
	 * @method bool has($fieldName)
	 * @method bool isFilled($fieldName)
	 * @method bool isChanged($fieldName)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty14 set($fieldName, $value)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty14 reset($fieldName)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty14 unset($fieldName)
	 * @method void addTo($fieldName, $value)
	 * @method void removeFrom($fieldName, $value)
	 * @method void removeAll($fieldName)
	 * @method \Bitrix\Main\ORM\Data\Result delete()
	 * @method mixed fill($fields = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL) flag or array of field names
	 * @method mixed[] collectValues($valuesType = \Bitrix\Main\ORM\Objectify\Values::ALL, $fieldsMask = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL)
	 * @method \Bitrix\Main\ORM\Data\AddResult|\Bitrix\Main\ORM\Data\UpdateResult|\Bitrix\Main\ORM\Data\Result save()
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty14 wakeUp($data)
	 */
	class EO_IblockProperty14 {
		/* @var \Bitrix\Iblock\Elements\IblockProperty14Table */
		static public $dataClass = '\Bitrix\Iblock\Elements\IblockProperty14Table';
		/**
		 * @param bool|array $setDefaultValues
		 */
		public function __construct($setDefaultValues = true) {}
	}
}
namespace Bitrix\Iblock\Elements {
	/**
	 * EO_IblockProperty14_Collection
	 *
	 * Custom methods:
	 * ---------------
	 *
	 * @method \int[] getIblockElementIdList()
	 * @method \float[] getValueList()
	 * @method \float[] fillValue()
	 *
	 * Common methods:
	 * ---------------
	 *
	 * @property-read \Bitrix\Main\ORM\Entity $entity
	 * @method void add(\Bitrix\Iblock\Elements\EO_IblockProperty14 $object)
	 * @method bool has(\Bitrix\Iblock\Elements\EO_IblockProperty14 $object)
	 * @method bool hasByPrimary($primary)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty14 getByPrimary($primary)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty14[] getAll()
	 * @method bool remove(\Bitrix\Iblock\Elements\EO_IblockProperty14 $object)
	 * @method void removeByPrimary($primary)
	 * @method array|\Bitrix\Main\ORM\Objectify\Collection|null fill($fields = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL) flag or array of field names
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty14_Collection wakeUp($data)
	 * @method \Bitrix\Main\ORM\Data\Result save($ignoreEvents = false)
	 * @method void offsetSet() ArrayAccess
	 * @method void offsetExists() ArrayAccess
	 * @method void offsetUnset() ArrayAccess
	 * @method void offsetGet() ArrayAccess
	 * @method void rewind() Iterator
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty14 current() Iterator
	 * @method mixed key() Iterator
	 * @method void next() Iterator
	 * @method bool valid() Iterator
	 * @method int count() Countable
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty14_Collection merge(?\Bitrix\Iblock\Elements\EO_IblockProperty14_Collection $collection)
	 * @method bool isEmpty()
	 * @method array collectValues(int $valuesType = \Bitrix\Main\ORM\Objectify\Values::ALL, int $fieldsMask = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL, bool $recursive = false)
	 */
	class EO_IblockProperty14_Collection implements \ArrayAccess, \Iterator, \Countable {
		/* @var \Bitrix\Iblock\Elements\IblockProperty14Table */
		static public $dataClass = '\Bitrix\Iblock\Elements\IblockProperty14Table';
	}
}
namespace Bitrix\Iblock\Elements {
	/**
	 * @method static EO_IblockProperty14_Query query()
	 * @method static EO_IblockProperty14_Result getByPrimary($primary, array $parameters = [])
	 * @method static EO_IblockProperty14_Result getById($id)
	 * @method static EO_IblockProperty14_Result getList(array $parameters = [])
	 * @method static EO_IblockProperty14_Entity getEntity()
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty14 createObject($setDefaultValues = true)
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty14_Collection createCollection()
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty14 wakeUpObject($row)
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty14_Collection wakeUpCollection($rows)
	 */
	class IblockProperty14Table extends \Bitrix\Main\ORM\Data\DataManager {}
	/**
	 * Common methods:
	 * ---------------
	 *
	 * @method EO_IblockProperty14_Result exec()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty14 fetchObject()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty14_Collection fetchCollection()
	 */
	class EO_IblockProperty14_Query extends \Bitrix\Main\ORM\Query\Query {}
	/**
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty14 fetchObject()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty14_Collection fetchCollection()
	 */
	class EO_IblockProperty14_Result extends \Bitrix\Main\ORM\Query\Result {}
	/**
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty14 createObject($setDefaultValues = true)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty14_Collection createCollection()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty14 wakeUpObject($row)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty14_Collection wakeUpCollection($rows)
	 */
	class EO_IblockProperty14_Entity extends \Bitrix\Main\ORM\Entity {}
}
/* ORMENTITYANNOTATION:Bitrix\Iblock\Elements\IblockProperty15Table */
namespace Bitrix\Iblock\Elements {
	/**
	 * EO_IblockProperty15
	 * @see \Bitrix\Iblock\Elements\IblockProperty15Table
	 *
	 * Custom methods:
	 * ---------------
	 *
	 * @method \int getIblockElementId()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty15 setIblockElementId(\int|\Bitrix\Main\DB\SqlExpression $iblockElementId)
	 * @method bool hasIblockElementId()
	 * @method bool isIblockElementIdFilled()
	 * @method bool isIblockElementIdChanged()
	 * @method \string getValue()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty15 setValue(\string|\Bitrix\Main\DB\SqlExpression $value)
	 * @method bool hasValue()
	 * @method bool isValueFilled()
	 * @method bool isValueChanged()
	 * @method \string remindActualValue()
	 * @method \string requireValue()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty15 resetValue()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty15 unsetValue()
	 * @method \string fillValue()
	 *
	 * Common methods:
	 * ---------------
	 *
	 * @property-read \Bitrix\Main\ORM\Entity $entity
	 * @property-read array $primary
	 * @property-read int $state @see \Bitrix\Main\ORM\Objectify\State
	 * @property-read \Bitrix\Main\Type\Dictionary $customData
	 * @property \Bitrix\Main\Authentication\Context $authContext
	 * @method mixed get($fieldName)
	 * @method mixed remindActual($fieldName)
	 * @method mixed require($fieldName)
	 * @method bool has($fieldName)
	 * @method bool isFilled($fieldName)
	 * @method bool isChanged($fieldName)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty15 set($fieldName, $value)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty15 reset($fieldName)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty15 unset($fieldName)
	 * @method void addTo($fieldName, $value)
	 * @method void removeFrom($fieldName, $value)
	 * @method void removeAll($fieldName)
	 * @method \Bitrix\Main\ORM\Data\Result delete()
	 * @method mixed fill($fields = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL) flag or array of field names
	 * @method mixed[] collectValues($valuesType = \Bitrix\Main\ORM\Objectify\Values::ALL, $fieldsMask = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL)
	 * @method \Bitrix\Main\ORM\Data\AddResult|\Bitrix\Main\ORM\Data\UpdateResult|\Bitrix\Main\ORM\Data\Result save()
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty15 wakeUp($data)
	 */
	class EO_IblockProperty15 {
		/* @var \Bitrix\Iblock\Elements\IblockProperty15Table */
		static public $dataClass = '\Bitrix\Iblock\Elements\IblockProperty15Table';
		/**
		 * @param bool|array $setDefaultValues
		 */
		public function __construct($setDefaultValues = true) {}
	}
}
namespace Bitrix\Iblock\Elements {
	/**
	 * EO_IblockProperty15_Collection
	 *
	 * Custom methods:
	 * ---------------
	 *
	 * @method \int[] getIblockElementIdList()
	 * @method \string[] getValueList()
	 * @method \string[] fillValue()
	 *
	 * Common methods:
	 * ---------------
	 *
	 * @property-read \Bitrix\Main\ORM\Entity $entity
	 * @method void add(\Bitrix\Iblock\Elements\EO_IblockProperty15 $object)
	 * @method bool has(\Bitrix\Iblock\Elements\EO_IblockProperty15 $object)
	 * @method bool hasByPrimary($primary)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty15 getByPrimary($primary)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty15[] getAll()
	 * @method bool remove(\Bitrix\Iblock\Elements\EO_IblockProperty15 $object)
	 * @method void removeByPrimary($primary)
	 * @method array|\Bitrix\Main\ORM\Objectify\Collection|null fill($fields = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL) flag or array of field names
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty15_Collection wakeUp($data)
	 * @method \Bitrix\Main\ORM\Data\Result save($ignoreEvents = false)
	 * @method void offsetSet() ArrayAccess
	 * @method void offsetExists() ArrayAccess
	 * @method void offsetUnset() ArrayAccess
	 * @method void offsetGet() ArrayAccess
	 * @method void rewind() Iterator
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty15 current() Iterator
	 * @method mixed key() Iterator
	 * @method void next() Iterator
	 * @method bool valid() Iterator
	 * @method int count() Countable
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty15_Collection merge(?\Bitrix\Iblock\Elements\EO_IblockProperty15_Collection $collection)
	 * @method bool isEmpty()
	 * @method array collectValues(int $valuesType = \Bitrix\Main\ORM\Objectify\Values::ALL, int $fieldsMask = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL, bool $recursive = false)
	 */
	class EO_IblockProperty15_Collection implements \ArrayAccess, \Iterator, \Countable {
		/* @var \Bitrix\Iblock\Elements\IblockProperty15Table */
		static public $dataClass = '\Bitrix\Iblock\Elements\IblockProperty15Table';
	}
}
namespace Bitrix\Iblock\Elements {
	/**
	 * @method static EO_IblockProperty15_Query query()
	 * @method static EO_IblockProperty15_Result getByPrimary($primary, array $parameters = [])
	 * @method static EO_IblockProperty15_Result getById($id)
	 * @method static EO_IblockProperty15_Result getList(array $parameters = [])
	 * @method static EO_IblockProperty15_Entity getEntity()
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty15 createObject($setDefaultValues = true)
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty15_Collection createCollection()
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty15 wakeUpObject($row)
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty15_Collection wakeUpCollection($rows)
	 */
	class IblockProperty15Table extends \Bitrix\Main\ORM\Data\DataManager {}
	/**
	 * Common methods:
	 * ---------------
	 *
	 * @method EO_IblockProperty15_Result exec()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty15 fetchObject()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty15_Collection fetchCollection()
	 */
	class EO_IblockProperty15_Query extends \Bitrix\Main\ORM\Query\Query {}
	/**
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty15 fetchObject()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty15_Collection fetchCollection()
	 */
	class EO_IblockProperty15_Result extends \Bitrix\Main\ORM\Query\Result {}
	/**
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty15 createObject($setDefaultValues = true)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty15_Collection createCollection()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty15 wakeUpObject($row)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty15_Collection wakeUpCollection($rows)
	 */
	class EO_IblockProperty15_Entity extends \Bitrix\Main\ORM\Entity {}
}
/* ORMENTITYANNOTATION:Bitrix\Iblock\Elements\IblockProperty16Table */
namespace Bitrix\Iblock\Elements {
	/**
	 * EO_IblockProperty16
	 * @see \Bitrix\Iblock\Elements\IblockProperty16Table
	 *
	 * Custom methods:
	 * ---------------
	 *
	 * @method \int getIblockElementId()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty16 setIblockElementId(\int|\Bitrix\Main\DB\SqlExpression $iblockElementId)
	 * @method bool hasIblockElementId()
	 * @method bool isIblockElementIdFilled()
	 * @method bool isIblockElementIdChanged()
	 * @method \string getValue()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty16 setValue(\string|\Bitrix\Main\DB\SqlExpression $value)
	 * @method bool hasValue()
	 * @method bool isValueFilled()
	 * @method bool isValueChanged()
	 * @method \string remindActualValue()
	 * @method \string requireValue()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty16 resetValue()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty16 unsetValue()
	 * @method \string fillValue()
	 *
	 * Common methods:
	 * ---------------
	 *
	 * @property-read \Bitrix\Main\ORM\Entity $entity
	 * @property-read array $primary
	 * @property-read int $state @see \Bitrix\Main\ORM\Objectify\State
	 * @property-read \Bitrix\Main\Type\Dictionary $customData
	 * @property \Bitrix\Main\Authentication\Context $authContext
	 * @method mixed get($fieldName)
	 * @method mixed remindActual($fieldName)
	 * @method mixed require($fieldName)
	 * @method bool has($fieldName)
	 * @method bool isFilled($fieldName)
	 * @method bool isChanged($fieldName)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty16 set($fieldName, $value)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty16 reset($fieldName)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty16 unset($fieldName)
	 * @method void addTo($fieldName, $value)
	 * @method void removeFrom($fieldName, $value)
	 * @method void removeAll($fieldName)
	 * @method \Bitrix\Main\ORM\Data\Result delete()
	 * @method mixed fill($fields = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL) flag or array of field names
	 * @method mixed[] collectValues($valuesType = \Bitrix\Main\ORM\Objectify\Values::ALL, $fieldsMask = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL)
	 * @method \Bitrix\Main\ORM\Data\AddResult|\Bitrix\Main\ORM\Data\UpdateResult|\Bitrix\Main\ORM\Data\Result save()
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty16 wakeUp($data)
	 */
	class EO_IblockProperty16 {
		/* @var \Bitrix\Iblock\Elements\IblockProperty16Table */
		static public $dataClass = '\Bitrix\Iblock\Elements\IblockProperty16Table';
		/**
		 * @param bool|array $setDefaultValues
		 */
		public function __construct($setDefaultValues = true) {}
	}
}
namespace Bitrix\Iblock\Elements {
	/**
	 * EO_IblockProperty16_Collection
	 *
	 * Custom methods:
	 * ---------------
	 *
	 * @method \int[] getIblockElementIdList()
	 * @method \string[] getValueList()
	 * @method \string[] fillValue()
	 *
	 * Common methods:
	 * ---------------
	 *
	 * @property-read \Bitrix\Main\ORM\Entity $entity
	 * @method void add(\Bitrix\Iblock\Elements\EO_IblockProperty16 $object)
	 * @method bool has(\Bitrix\Iblock\Elements\EO_IblockProperty16 $object)
	 * @method bool hasByPrimary($primary)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty16 getByPrimary($primary)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty16[] getAll()
	 * @method bool remove(\Bitrix\Iblock\Elements\EO_IblockProperty16 $object)
	 * @method void removeByPrimary($primary)
	 * @method array|\Bitrix\Main\ORM\Objectify\Collection|null fill($fields = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL) flag or array of field names
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty16_Collection wakeUp($data)
	 * @method \Bitrix\Main\ORM\Data\Result save($ignoreEvents = false)
	 * @method void offsetSet() ArrayAccess
	 * @method void offsetExists() ArrayAccess
	 * @method void offsetUnset() ArrayAccess
	 * @method void offsetGet() ArrayAccess
	 * @method void rewind() Iterator
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty16 current() Iterator
	 * @method mixed key() Iterator
	 * @method void next() Iterator
	 * @method bool valid() Iterator
	 * @method int count() Countable
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty16_Collection merge(?\Bitrix\Iblock\Elements\EO_IblockProperty16_Collection $collection)
	 * @method bool isEmpty()
	 * @method array collectValues(int $valuesType = \Bitrix\Main\ORM\Objectify\Values::ALL, int $fieldsMask = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL, bool $recursive = false)
	 */
	class EO_IblockProperty16_Collection implements \ArrayAccess, \Iterator, \Countable {
		/* @var \Bitrix\Iblock\Elements\IblockProperty16Table */
		static public $dataClass = '\Bitrix\Iblock\Elements\IblockProperty16Table';
	}
}
namespace Bitrix\Iblock\Elements {
	/**
	 * @method static EO_IblockProperty16_Query query()
	 * @method static EO_IblockProperty16_Result getByPrimary($primary, array $parameters = [])
	 * @method static EO_IblockProperty16_Result getById($id)
	 * @method static EO_IblockProperty16_Result getList(array $parameters = [])
	 * @method static EO_IblockProperty16_Entity getEntity()
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty16 createObject($setDefaultValues = true)
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty16_Collection createCollection()
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty16 wakeUpObject($row)
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty16_Collection wakeUpCollection($rows)
	 */
	class IblockProperty16Table extends \Bitrix\Main\ORM\Data\DataManager {}
	/**
	 * Common methods:
	 * ---------------
	 *
	 * @method EO_IblockProperty16_Result exec()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty16 fetchObject()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty16_Collection fetchCollection()
	 */
	class EO_IblockProperty16_Query extends \Bitrix\Main\ORM\Query\Query {}
	/**
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty16 fetchObject()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty16_Collection fetchCollection()
	 */
	class EO_IblockProperty16_Result extends \Bitrix\Main\ORM\Query\Result {}
	/**
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty16 createObject($setDefaultValues = true)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty16_Collection createCollection()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty16 wakeUpObject($row)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty16_Collection wakeUpCollection($rows)
	 */
	class EO_IblockProperty16_Entity extends \Bitrix\Main\ORM\Entity {}
}
/* ORMENTITYANNOTATION:Bitrix\Iblock\Elements\ElementIndicatorsTable */
namespace Bitrix\Iblock\Elements {
	/**
	 * EO_ElementIndicators
	 * @see \Bitrix\Iblock\Elements\ElementIndicatorsTable
	 *
	 * Custom methods:
	 * ---------------
	 *
	 * @method \int getId()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicators setId(\int|\Bitrix\Main\DB\SqlExpression $id)
	 * @method bool hasId()
	 * @method bool isIdFilled()
	 * @method bool isIdChanged()
	 * @method \Bitrix\Main\Type\DateTime getTimestampX()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicators setTimestampX(\Bitrix\Main\Type\DateTime|\Bitrix\Main\DB\SqlExpression $timestampX)
	 * @method bool hasTimestampX()
	 * @method bool isTimestampXFilled()
	 * @method bool isTimestampXChanged()
	 * @method \Bitrix\Main\Type\DateTime remindActualTimestampX()
	 * @method \Bitrix\Main\Type\DateTime requireTimestampX()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicators resetTimestampX()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicators unsetTimestampX()
	 * @method \Bitrix\Main\Type\DateTime fillTimestampX()
	 * @method \int getModifiedBy()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicators setModifiedBy(\int|\Bitrix\Main\DB\SqlExpression $modifiedBy)
	 * @method bool hasModifiedBy()
	 * @method bool isModifiedByFilled()
	 * @method bool isModifiedByChanged()
	 * @method \int remindActualModifiedBy()
	 * @method \int requireModifiedBy()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicators resetModifiedBy()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicators unsetModifiedBy()
	 * @method \int fillModifiedBy()
	 * @method \Bitrix\Main\Type\DateTime getDateCreate()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicators setDateCreate(\Bitrix\Main\Type\DateTime|\Bitrix\Main\DB\SqlExpression $dateCreate)
	 * @method bool hasDateCreate()
	 * @method bool isDateCreateFilled()
	 * @method bool isDateCreateChanged()
	 * @method \Bitrix\Main\Type\DateTime remindActualDateCreate()
	 * @method \Bitrix\Main\Type\DateTime requireDateCreate()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicators resetDateCreate()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicators unsetDateCreate()
	 * @method \Bitrix\Main\Type\DateTime fillDateCreate()
	 * @method \int getCreatedBy()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicators setCreatedBy(\int|\Bitrix\Main\DB\SqlExpression $createdBy)
	 * @method bool hasCreatedBy()
	 * @method bool isCreatedByFilled()
	 * @method bool isCreatedByChanged()
	 * @method \int remindActualCreatedBy()
	 * @method \int requireCreatedBy()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicators resetCreatedBy()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicators unsetCreatedBy()
	 * @method \int fillCreatedBy()
	 * @method \int getIblockId()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicators setIblockId(\int|\Bitrix\Main\DB\SqlExpression $iblockId)
	 * @method bool hasIblockId()
	 * @method bool isIblockIdFilled()
	 * @method bool isIblockIdChanged()
	 * @method \int remindActualIblockId()
	 * @method \int requireIblockId()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicators resetIblockId()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicators unsetIblockId()
	 * @method \int fillIblockId()
	 * @method \int getIblockSectionId()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicators setIblockSectionId(\int|\Bitrix\Main\DB\SqlExpression $iblockSectionId)
	 * @method bool hasIblockSectionId()
	 * @method bool isIblockSectionIdFilled()
	 * @method bool isIblockSectionIdChanged()
	 * @method \int remindActualIblockSectionId()
	 * @method \int requireIblockSectionId()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicators resetIblockSectionId()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicators unsetIblockSectionId()
	 * @method \int fillIblockSectionId()
	 * @method \boolean getActive()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicators setActive(\boolean|\Bitrix\Main\DB\SqlExpression $active)
	 * @method bool hasActive()
	 * @method bool isActiveFilled()
	 * @method bool isActiveChanged()
	 * @method \boolean remindActualActive()
	 * @method \boolean requireActive()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicators resetActive()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicators unsetActive()
	 * @method \boolean fillActive()
	 * @method \Bitrix\Main\Type\DateTime getActiveFrom()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicators setActiveFrom(\Bitrix\Main\Type\DateTime|\Bitrix\Main\DB\SqlExpression $activeFrom)
	 * @method bool hasActiveFrom()
	 * @method bool isActiveFromFilled()
	 * @method bool isActiveFromChanged()
	 * @method \Bitrix\Main\Type\DateTime remindActualActiveFrom()
	 * @method \Bitrix\Main\Type\DateTime requireActiveFrom()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicators resetActiveFrom()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicators unsetActiveFrom()
	 * @method \Bitrix\Main\Type\DateTime fillActiveFrom()
	 * @method \Bitrix\Main\Type\DateTime getActiveTo()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicators setActiveTo(\Bitrix\Main\Type\DateTime|\Bitrix\Main\DB\SqlExpression $activeTo)
	 * @method bool hasActiveTo()
	 * @method bool isActiveToFilled()
	 * @method bool isActiveToChanged()
	 * @method \Bitrix\Main\Type\DateTime remindActualActiveTo()
	 * @method \Bitrix\Main\Type\DateTime requireActiveTo()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicators resetActiveTo()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicators unsetActiveTo()
	 * @method \Bitrix\Main\Type\DateTime fillActiveTo()
	 * @method \int getSort()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicators setSort(\int|\Bitrix\Main\DB\SqlExpression $sort)
	 * @method bool hasSort()
	 * @method bool isSortFilled()
	 * @method bool isSortChanged()
	 * @method \int remindActualSort()
	 * @method \int requireSort()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicators resetSort()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicators unsetSort()
	 * @method \int fillSort()
	 * @method \string getName()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicators setName(\string|\Bitrix\Main\DB\SqlExpression $name)
	 * @method bool hasName()
	 * @method bool isNameFilled()
	 * @method bool isNameChanged()
	 * @method \string remindActualName()
	 * @method \string requireName()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicators resetName()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicators unsetName()
	 * @method \string fillName()
	 * @method \int getPreviewPicture()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicators setPreviewPicture(\int|\Bitrix\Main\DB\SqlExpression $previewPicture)
	 * @method bool hasPreviewPicture()
	 * @method bool isPreviewPictureFilled()
	 * @method bool isPreviewPictureChanged()
	 * @method \int remindActualPreviewPicture()
	 * @method \int requirePreviewPicture()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicators resetPreviewPicture()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicators unsetPreviewPicture()
	 * @method \int fillPreviewPicture()
	 * @method \string getPreviewText()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicators setPreviewText(\string|\Bitrix\Main\DB\SqlExpression $previewText)
	 * @method bool hasPreviewText()
	 * @method bool isPreviewTextFilled()
	 * @method bool isPreviewTextChanged()
	 * @method \string remindActualPreviewText()
	 * @method \string requirePreviewText()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicators resetPreviewText()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicators unsetPreviewText()
	 * @method \string fillPreviewText()
	 * @method \string getPreviewTextType()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicators setPreviewTextType(\string|\Bitrix\Main\DB\SqlExpression $previewTextType)
	 * @method bool hasPreviewTextType()
	 * @method bool isPreviewTextTypeFilled()
	 * @method bool isPreviewTextTypeChanged()
	 * @method \string remindActualPreviewTextType()
	 * @method \string requirePreviewTextType()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicators resetPreviewTextType()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicators unsetPreviewTextType()
	 * @method \string fillPreviewTextType()
	 * @method \int getDetailPicture()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicators setDetailPicture(\int|\Bitrix\Main\DB\SqlExpression $detailPicture)
	 * @method bool hasDetailPicture()
	 * @method bool isDetailPictureFilled()
	 * @method bool isDetailPictureChanged()
	 * @method \int remindActualDetailPicture()
	 * @method \int requireDetailPicture()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicators resetDetailPicture()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicators unsetDetailPicture()
	 * @method \int fillDetailPicture()
	 * @method \string getDetailText()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicators setDetailText(\string|\Bitrix\Main\DB\SqlExpression $detailText)
	 * @method bool hasDetailText()
	 * @method bool isDetailTextFilled()
	 * @method bool isDetailTextChanged()
	 * @method \string remindActualDetailText()
	 * @method \string requireDetailText()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicators resetDetailText()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicators unsetDetailText()
	 * @method \string fillDetailText()
	 * @method \string getDetailTextType()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicators setDetailTextType(\string|\Bitrix\Main\DB\SqlExpression $detailTextType)
	 * @method bool hasDetailTextType()
	 * @method bool isDetailTextTypeFilled()
	 * @method bool isDetailTextTypeChanged()
	 * @method \string remindActualDetailTextType()
	 * @method \string requireDetailTextType()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicators resetDetailTextType()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicators unsetDetailTextType()
	 * @method \string fillDetailTextType()
	 * @method \string getSearchableContent()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicators setSearchableContent(\string|\Bitrix\Main\DB\SqlExpression $searchableContent)
	 * @method bool hasSearchableContent()
	 * @method bool isSearchableContentFilled()
	 * @method bool isSearchableContentChanged()
	 * @method \string remindActualSearchableContent()
	 * @method \string requireSearchableContent()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicators resetSearchableContent()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicators unsetSearchableContent()
	 * @method \string fillSearchableContent()
	 * @method \int getWfStatusId()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicators setWfStatusId(\int|\Bitrix\Main\DB\SqlExpression $wfStatusId)
	 * @method bool hasWfStatusId()
	 * @method bool isWfStatusIdFilled()
	 * @method bool isWfStatusIdChanged()
	 * @method \int remindActualWfStatusId()
	 * @method \int requireWfStatusId()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicators resetWfStatusId()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicators unsetWfStatusId()
	 * @method \int fillWfStatusId()
	 * @method \int getWfParentElementId()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicators setWfParentElementId(\int|\Bitrix\Main\DB\SqlExpression $wfParentElementId)
	 * @method bool hasWfParentElementId()
	 * @method bool isWfParentElementIdFilled()
	 * @method bool isWfParentElementIdChanged()
	 * @method \int remindActualWfParentElementId()
	 * @method \int requireWfParentElementId()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicators resetWfParentElementId()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicators unsetWfParentElementId()
	 * @method \int fillWfParentElementId()
	 * @method \string getWfNew()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicators setWfNew(\string|\Bitrix\Main\DB\SqlExpression $wfNew)
	 * @method bool hasWfNew()
	 * @method bool isWfNewFilled()
	 * @method bool isWfNewChanged()
	 * @method \string remindActualWfNew()
	 * @method \string requireWfNew()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicators resetWfNew()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicators unsetWfNew()
	 * @method \string fillWfNew()
	 * @method \int getWfLockedBy()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicators setWfLockedBy(\int|\Bitrix\Main\DB\SqlExpression $wfLockedBy)
	 * @method bool hasWfLockedBy()
	 * @method bool isWfLockedByFilled()
	 * @method bool isWfLockedByChanged()
	 * @method \int remindActualWfLockedBy()
	 * @method \int requireWfLockedBy()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicators resetWfLockedBy()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicators unsetWfLockedBy()
	 * @method \int fillWfLockedBy()
	 * @method \Bitrix\Main\Type\DateTime getWfDateLock()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicators setWfDateLock(\Bitrix\Main\Type\DateTime|\Bitrix\Main\DB\SqlExpression $wfDateLock)
	 * @method bool hasWfDateLock()
	 * @method bool isWfDateLockFilled()
	 * @method bool isWfDateLockChanged()
	 * @method \Bitrix\Main\Type\DateTime remindActualWfDateLock()
	 * @method \Bitrix\Main\Type\DateTime requireWfDateLock()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicators resetWfDateLock()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicators unsetWfDateLock()
	 * @method \Bitrix\Main\Type\DateTime fillWfDateLock()
	 * @method \string getWfComments()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicators setWfComments(\string|\Bitrix\Main\DB\SqlExpression $wfComments)
	 * @method bool hasWfComments()
	 * @method bool isWfCommentsFilled()
	 * @method bool isWfCommentsChanged()
	 * @method \string remindActualWfComments()
	 * @method \string requireWfComments()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicators resetWfComments()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicators unsetWfComments()
	 * @method \string fillWfComments()
	 * @method \boolean getInSections()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicators setInSections(\boolean|\Bitrix\Main\DB\SqlExpression $inSections)
	 * @method bool hasInSections()
	 * @method bool isInSectionsFilled()
	 * @method bool isInSectionsChanged()
	 * @method \boolean remindActualInSections()
	 * @method \boolean requireInSections()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicators resetInSections()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicators unsetInSections()
	 * @method \boolean fillInSections()
	 * @method \string getXmlId()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicators setXmlId(\string|\Bitrix\Main\DB\SqlExpression $xmlId)
	 * @method bool hasXmlId()
	 * @method bool isXmlIdFilled()
	 * @method bool isXmlIdChanged()
	 * @method \string remindActualXmlId()
	 * @method \string requireXmlId()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicators resetXmlId()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicators unsetXmlId()
	 * @method \string fillXmlId()
	 * @method \string getCode()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicators setCode(\string|\Bitrix\Main\DB\SqlExpression $code)
	 * @method bool hasCode()
	 * @method bool isCodeFilled()
	 * @method bool isCodeChanged()
	 * @method \string remindActualCode()
	 * @method \string requireCode()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicators resetCode()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicators unsetCode()
	 * @method \string fillCode()
	 * @method \string getTags()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicators setTags(\string|\Bitrix\Main\DB\SqlExpression $tags)
	 * @method bool hasTags()
	 * @method bool isTagsFilled()
	 * @method bool isTagsChanged()
	 * @method \string remindActualTags()
	 * @method \string requireTags()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicators resetTags()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicators unsetTags()
	 * @method \string fillTags()
	 * @method \string getTmpId()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicators setTmpId(\string|\Bitrix\Main\DB\SqlExpression $tmpId)
	 * @method bool hasTmpId()
	 * @method bool isTmpIdFilled()
	 * @method bool isTmpIdChanged()
	 * @method \string remindActualTmpId()
	 * @method \string requireTmpId()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicators resetTmpId()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicators unsetTmpId()
	 * @method \string fillTmpId()
	 * @method \int getShowCounter()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicators setShowCounter(\int|\Bitrix\Main\DB\SqlExpression $showCounter)
	 * @method bool hasShowCounter()
	 * @method bool isShowCounterFilled()
	 * @method bool isShowCounterChanged()
	 * @method \int remindActualShowCounter()
	 * @method \int requireShowCounter()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicators resetShowCounter()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicators unsetShowCounter()
	 * @method \int fillShowCounter()
	 * @method \Bitrix\Main\Type\DateTime getShowCounterStart()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicators setShowCounterStart(\Bitrix\Main\Type\DateTime|\Bitrix\Main\DB\SqlExpression $showCounterStart)
	 * @method bool hasShowCounterStart()
	 * @method bool isShowCounterStartFilled()
	 * @method bool isShowCounterStartChanged()
	 * @method \Bitrix\Main\Type\DateTime remindActualShowCounterStart()
	 * @method \Bitrix\Main\Type\DateTime requireShowCounterStart()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicators resetShowCounterStart()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicators unsetShowCounterStart()
	 * @method \Bitrix\Main\Type\DateTime fillShowCounterStart()
	 * @method \Bitrix\Iblock\Iblock getIblock()
	 * @method \Bitrix\Iblock\Iblock remindActualIblock()
	 * @method \Bitrix\Iblock\Iblock requireIblock()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicators setIblock(\Bitrix\Iblock\Iblock $object)
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicators resetIblock()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicators unsetIblock()
	 * @method bool hasIblock()
	 * @method bool isIblockFilled()
	 * @method bool isIblockChanged()
	 * @method \Bitrix\Iblock\Iblock fillIblock()
	 * @method \Bitrix\Iblock\EO_Element getWfParentElement()
	 * @method \Bitrix\Iblock\EO_Element remindActualWfParentElement()
	 * @method \Bitrix\Iblock\EO_Element requireWfParentElement()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicators setWfParentElement(\Bitrix\Iblock\EO_Element $object)
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicators resetWfParentElement()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicators unsetWfParentElement()
	 * @method bool hasWfParentElement()
	 * @method bool isWfParentElementFilled()
	 * @method bool isWfParentElementChanged()
	 * @method \Bitrix\Iblock\EO_Element fillWfParentElement()
	 * @method \Bitrix\Iblock\EO_Section getIblockSection()
	 * @method \Bitrix\Iblock\EO_Section remindActualIblockSection()
	 * @method \Bitrix\Iblock\EO_Section requireIblockSection()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicators setIblockSection(\Bitrix\Iblock\EO_Section $object)
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicators resetIblockSection()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicators unsetIblockSection()
	 * @method bool hasIblockSection()
	 * @method bool isIblockSectionFilled()
	 * @method bool isIblockSectionChanged()
	 * @method \Bitrix\Iblock\EO_Section fillIblockSection()
	 * @method \Bitrix\Main\EO_User getModifiedByUser()
	 * @method \Bitrix\Main\EO_User remindActualModifiedByUser()
	 * @method \Bitrix\Main\EO_User requireModifiedByUser()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicators setModifiedByUser(\Bitrix\Main\EO_User $object)
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicators resetModifiedByUser()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicators unsetModifiedByUser()
	 * @method bool hasModifiedByUser()
	 * @method bool isModifiedByUserFilled()
	 * @method bool isModifiedByUserChanged()
	 * @method \Bitrix\Main\EO_User fillModifiedByUser()
	 * @method \Bitrix\Main\EO_User getCreatedByUser()
	 * @method \Bitrix\Main\EO_User remindActualCreatedByUser()
	 * @method \Bitrix\Main\EO_User requireCreatedByUser()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicators setCreatedByUser(\Bitrix\Main\EO_User $object)
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicators resetCreatedByUser()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicators unsetCreatedByUser()
	 * @method bool hasCreatedByUser()
	 * @method bool isCreatedByUserFilled()
	 * @method bool isCreatedByUserChanged()
	 * @method \Bitrix\Main\EO_User fillCreatedByUser()
	 * @method \Bitrix\Main\EO_User getWfLockedByUser()
	 * @method \Bitrix\Main\EO_User remindActualWfLockedByUser()
	 * @method \Bitrix\Main\EO_User requireWfLockedByUser()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicators setWfLockedByUser(\Bitrix\Main\EO_User $object)
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicators resetWfLockedByUser()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicators unsetWfLockedByUser()
	 * @method bool hasWfLockedByUser()
	 * @method bool isWfLockedByUserFilled()
	 * @method bool isWfLockedByUserChanged()
	 * @method \Bitrix\Main\EO_User fillWfLockedByUser()
	 * @method \Bitrix\Iblock\EO_Section_Collection getSections()
	 * @method \Bitrix\Iblock\EO_Section_Collection requireSections()
	 * @method \Bitrix\Iblock\EO_Section_Collection fillSections()
	 * @method bool hasSections()
	 * @method bool isSectionsFilled()
	 * @method bool isSectionsChanged()
	 * @method void addToSections(\Bitrix\Iblock\EO_Section $section)
	 * @method void removeFromSections(\Bitrix\Iblock\EO_Section $section)
	 * @method void removeAllSections()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicators resetSections()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicators unsetSections()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty18 getClass()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty18 remindActualClass()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty18 requireClass()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicators setClass(\Bitrix\Iblock\Elements\EO_IblockProperty18|\Bitrix\Iblock\ORM\PropertyValue|\string $object)
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicators resetClass()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicators unsetClass()
	 * @method bool hasClass()
	 * @method bool isClassFilled()
	 * @method bool isClassChanged()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty18 fillClass()
	 *
	 * Common methods:
	 * ---------------
	 *
	 * @property-read \Bitrix\Main\ORM\Entity $entity
	 * @property-read array $primary
	 * @property-read int $state @see \Bitrix\Main\ORM\Objectify\State
	 * @property-read \Bitrix\Main\Type\Dictionary $customData
	 * @property \Bitrix\Main\Authentication\Context $authContext
	 * @method mixed get($fieldName)
	 * @method mixed remindActual($fieldName)
	 * @method mixed require($fieldName)
	 * @method bool has($fieldName)
	 * @method bool isFilled($fieldName)
	 * @method bool isChanged($fieldName)
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicators set($fieldName, $value)
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicators reset($fieldName)
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicators unset($fieldName)
	 * @method void addTo($fieldName, $value)
	 * @method void removeFrom($fieldName, $value)
	 * @method void removeAll($fieldName)
	 * @method \Bitrix\Main\ORM\Data\Result delete()
	 * @method mixed fill($fields = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL) flag or array of field names
	 * @method mixed[] collectValues($valuesType = \Bitrix\Main\ORM\Objectify\Values::ALL, $fieldsMask = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL)
	 * @method \Bitrix\Main\ORM\Data\AddResult|\Bitrix\Main\ORM\Data\UpdateResult|\Bitrix\Main\ORM\Data\Result save()
	 * @method static \Bitrix\Iblock\Elements\EO_ElementIndicators wakeUp($data)
	 */
	class EO_ElementIndicators {
		/* @var \Bitrix\Iblock\Elements\ElementIndicatorsTable */
		static public $dataClass = '\Bitrix\Iblock\Elements\ElementIndicatorsTable';
		/**
		 * @param bool|array $setDefaultValues
		 */
		public function __construct($setDefaultValues = true) {}
	}
}
namespace Bitrix\Iblock\Elements {
	/**
	 * EO_ElementIndicators_Collection
	 *
	 * Custom methods:
	 * ---------------
	 *
	 * @method \int[] getIdList()
	 * @method \Bitrix\Main\Type\DateTime[] getTimestampXList()
	 * @method \Bitrix\Main\Type\DateTime[] fillTimestampX()
	 * @method \int[] getModifiedByList()
	 * @method \int[] fillModifiedBy()
	 * @method \Bitrix\Main\Type\DateTime[] getDateCreateList()
	 * @method \Bitrix\Main\Type\DateTime[] fillDateCreate()
	 * @method \int[] getCreatedByList()
	 * @method \int[] fillCreatedBy()
	 * @method \int[] getIblockIdList()
	 * @method \int[] fillIblockId()
	 * @method \int[] getIblockSectionIdList()
	 * @method \int[] fillIblockSectionId()
	 * @method \boolean[] getActiveList()
	 * @method \boolean[] fillActive()
	 * @method \Bitrix\Main\Type\DateTime[] getActiveFromList()
	 * @method \Bitrix\Main\Type\DateTime[] fillActiveFrom()
	 * @method \Bitrix\Main\Type\DateTime[] getActiveToList()
	 * @method \Bitrix\Main\Type\DateTime[] fillActiveTo()
	 * @method \int[] getSortList()
	 * @method \int[] fillSort()
	 * @method \string[] getNameList()
	 * @method \string[] fillName()
	 * @method \int[] getPreviewPictureList()
	 * @method \int[] fillPreviewPicture()
	 * @method \string[] getPreviewTextList()
	 * @method \string[] fillPreviewText()
	 * @method \string[] getPreviewTextTypeList()
	 * @method \string[] fillPreviewTextType()
	 * @method \int[] getDetailPictureList()
	 * @method \int[] fillDetailPicture()
	 * @method \string[] getDetailTextList()
	 * @method \string[] fillDetailText()
	 * @method \string[] getDetailTextTypeList()
	 * @method \string[] fillDetailTextType()
	 * @method \string[] getSearchableContentList()
	 * @method \string[] fillSearchableContent()
	 * @method \int[] getWfStatusIdList()
	 * @method \int[] fillWfStatusId()
	 * @method \int[] getWfParentElementIdList()
	 * @method \int[] fillWfParentElementId()
	 * @method \string[] getWfNewList()
	 * @method \string[] fillWfNew()
	 * @method \int[] getWfLockedByList()
	 * @method \int[] fillWfLockedBy()
	 * @method \Bitrix\Main\Type\DateTime[] getWfDateLockList()
	 * @method \Bitrix\Main\Type\DateTime[] fillWfDateLock()
	 * @method \string[] getWfCommentsList()
	 * @method \string[] fillWfComments()
	 * @method \boolean[] getInSectionsList()
	 * @method \boolean[] fillInSections()
	 * @method \string[] getXmlIdList()
	 * @method \string[] fillXmlId()
	 * @method \string[] getCodeList()
	 * @method \string[] fillCode()
	 * @method \string[] getTagsList()
	 * @method \string[] fillTags()
	 * @method \string[] getTmpIdList()
	 * @method \string[] fillTmpId()
	 * @method \int[] getShowCounterList()
	 * @method \int[] fillShowCounter()
	 * @method \Bitrix\Main\Type\DateTime[] getShowCounterStartList()
	 * @method \Bitrix\Main\Type\DateTime[] fillShowCounterStart()
	 * @method \Bitrix\Iblock\Iblock[] getIblockList()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicators_Collection getIblockCollection()
	 * @method \Bitrix\Iblock\EO_Iblock_Collection fillIblock()
	 * @method \Bitrix\Iblock\EO_Element[] getWfParentElementList()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicators_Collection getWfParentElementCollection()
	 * @method \Bitrix\Iblock\EO_Element_Collection fillWfParentElement()
	 * @method \Bitrix\Iblock\EO_Section[] getIblockSectionList()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicators_Collection getIblockSectionCollection()
	 * @method \Bitrix\Iblock\EO_Section_Collection fillIblockSection()
	 * @method \Bitrix\Main\EO_User[] getModifiedByUserList()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicators_Collection getModifiedByUserCollection()
	 * @method \Bitrix\Main\EO_User_Collection fillModifiedByUser()
	 * @method \Bitrix\Main\EO_User[] getCreatedByUserList()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicators_Collection getCreatedByUserCollection()
	 * @method \Bitrix\Main\EO_User_Collection fillCreatedByUser()
	 * @method \Bitrix\Main\EO_User[] getWfLockedByUserList()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicators_Collection getWfLockedByUserCollection()
	 * @method \Bitrix\Main\EO_User_Collection fillWfLockedByUser()
	 * @method \Bitrix\Iblock\EO_Section_Collection[] getSectionsList()
	 * @method \Bitrix\Iblock\EO_Section_Collection getSectionsCollection()
	 * @method \Bitrix\Iblock\EO_Section_Collection fillSections()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty18[] getClassList()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicators_Collection getClassCollection()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty18_Collection fillClass()
	 *
	 * Common methods:
	 * ---------------
	 *
	 * @property-read \Bitrix\Main\ORM\Entity $entity
	 * @method void add(\Bitrix\Iblock\Elements\EO_ElementIndicators $object)
	 * @method bool has(\Bitrix\Iblock\Elements\EO_ElementIndicators $object)
	 * @method bool hasByPrimary($primary)
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicators getByPrimary($primary)
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicators[] getAll()
	 * @method bool remove(\Bitrix\Iblock\Elements\EO_ElementIndicators $object)
	 * @method void removeByPrimary($primary)
	 * @method array|\Bitrix\Main\ORM\Objectify\Collection|null fill($fields = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL) flag or array of field names
	 * @method static \Bitrix\Iblock\Elements\EO_ElementIndicators_Collection wakeUp($data)
	 * @method \Bitrix\Main\ORM\Data\Result save($ignoreEvents = false)
	 * @method void offsetSet() ArrayAccess
	 * @method void offsetExists() ArrayAccess
	 * @method void offsetUnset() ArrayAccess
	 * @method void offsetGet() ArrayAccess
	 * @method void rewind() Iterator
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicators current() Iterator
	 * @method mixed key() Iterator
	 * @method void next() Iterator
	 * @method bool valid() Iterator
	 * @method int count() Countable
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicators_Collection merge(?\Bitrix\Iblock\Elements\EO_ElementIndicators_Collection $collection)
	 * @method bool isEmpty()
	 * @method array collectValues(int $valuesType = \Bitrix\Main\ORM\Objectify\Values::ALL, int $fieldsMask = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL, bool $recursive = false)
	 */
	class EO_ElementIndicators_Collection implements \ArrayAccess, \Iterator, \Countable {
		/* @var \Bitrix\Iblock\Elements\ElementIndicatorsTable */
		static public $dataClass = '\Bitrix\Iblock\Elements\ElementIndicatorsTable';
	}
}
namespace Bitrix\Iblock\Elements {
	/**
	 * @method static \Bitrix\Iblock\ORM\Query query()
	 * @method static EO_ElementIndicators_Result getByPrimary($primary, array $parameters = [])
	 * @method static EO_ElementIndicators_Result getById($id)
	 * @method static EO_ElementIndicators_Result getList(array $parameters = [])
	 * @method static EO_ElementIndicators_Entity getEntity()
	 * @method static \Bitrix\Iblock\Elements\EO_ElementIndicators createObject($setDefaultValues = true)
	 * @method static \Bitrix\Iblock\Elements\EO_ElementIndicators_Collection createCollection()
	 * @method static \Bitrix\Iblock\Elements\EO_ElementIndicators wakeUpObject($row)
	 * @method static \Bitrix\Iblock\Elements\EO_ElementIndicators_Collection wakeUpCollection($rows)
	 */
	class ElementIndicatorsTable extends \Bitrix\Main\ORM\Data\DataManager {}
	/**
	 * Common methods:
	 * ---------------
	 *
	 * @method EO_ElementIndicators_Result exec()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicators fetchObject()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicators_Collection fetchCollection()
	 */
	class EO_ElementIndicators_Query extends \Bitrix\Main\ORM\Query\Query {}
	/**
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicators fetchObject()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicators_Collection fetchCollection()
	 */
	class EO_ElementIndicators_Result extends \Bitrix\Main\ORM\Query\Result {}
	/**
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicators createObject($setDefaultValues = true)
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicators_Collection createCollection()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicators wakeUpObject($row)
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicators_Collection wakeUpCollection($rows)
	 */
	class EO_ElementIndicators_Entity extends \Bitrix\Main\ORM\Entity {}
}
/* ORMENTITYANNOTATION:Bitrix\Iblock\Elements\IblockProperty18Table */
namespace Bitrix\Iblock\Elements {
	/**
	 * EO_IblockProperty18
	 * @see \Bitrix\Iblock\Elements\IblockProperty18Table
	 *
	 * Custom methods:
	 * ---------------
	 *
	 * @method \int getIblockElementId()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty18 setIblockElementId(\int|\Bitrix\Main\DB\SqlExpression $iblockElementId)
	 * @method bool hasIblockElementId()
	 * @method bool isIblockElementIdFilled()
	 * @method bool isIblockElementIdChanged()
	 * @method \string getValue()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty18 setValue(\string|\Bitrix\Main\DB\SqlExpression $value)
	 * @method bool hasValue()
	 * @method bool isValueFilled()
	 * @method bool isValueChanged()
	 * @method \string remindActualValue()
	 * @method \string requireValue()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty18 resetValue()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty18 unsetValue()
	 * @method \string fillValue()
	 *
	 * Common methods:
	 * ---------------
	 *
	 * @property-read \Bitrix\Main\ORM\Entity $entity
	 * @property-read array $primary
	 * @property-read int $state @see \Bitrix\Main\ORM\Objectify\State
	 * @property-read \Bitrix\Main\Type\Dictionary $customData
	 * @property \Bitrix\Main\Authentication\Context $authContext
	 * @method mixed get($fieldName)
	 * @method mixed remindActual($fieldName)
	 * @method mixed require($fieldName)
	 * @method bool has($fieldName)
	 * @method bool isFilled($fieldName)
	 * @method bool isChanged($fieldName)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty18 set($fieldName, $value)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty18 reset($fieldName)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty18 unset($fieldName)
	 * @method void addTo($fieldName, $value)
	 * @method void removeFrom($fieldName, $value)
	 * @method void removeAll($fieldName)
	 * @method \Bitrix\Main\ORM\Data\Result delete()
	 * @method mixed fill($fields = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL) flag or array of field names
	 * @method mixed[] collectValues($valuesType = \Bitrix\Main\ORM\Objectify\Values::ALL, $fieldsMask = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL)
	 * @method \Bitrix\Main\ORM\Data\AddResult|\Bitrix\Main\ORM\Data\UpdateResult|\Bitrix\Main\ORM\Data\Result save()
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty18 wakeUp($data)
	 */
	class EO_IblockProperty18 {
		/* @var \Bitrix\Iblock\Elements\IblockProperty18Table */
		static public $dataClass = '\Bitrix\Iblock\Elements\IblockProperty18Table';
		/**
		 * @param bool|array $setDefaultValues
		 */
		public function __construct($setDefaultValues = true) {}
	}
}
namespace Bitrix\Iblock\Elements {
	/**
	 * EO_IblockProperty18_Collection
	 *
	 * Custom methods:
	 * ---------------
	 *
	 * @method \int[] getIblockElementIdList()
	 * @method \string[] getValueList()
	 * @method \string[] fillValue()
	 *
	 * Common methods:
	 * ---------------
	 *
	 * @property-read \Bitrix\Main\ORM\Entity $entity
	 * @method void add(\Bitrix\Iblock\Elements\EO_IblockProperty18 $object)
	 * @method bool has(\Bitrix\Iblock\Elements\EO_IblockProperty18 $object)
	 * @method bool hasByPrimary($primary)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty18 getByPrimary($primary)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty18[] getAll()
	 * @method bool remove(\Bitrix\Iblock\Elements\EO_IblockProperty18 $object)
	 * @method void removeByPrimary($primary)
	 * @method array|\Bitrix\Main\ORM\Objectify\Collection|null fill($fields = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL) flag or array of field names
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty18_Collection wakeUp($data)
	 * @method \Bitrix\Main\ORM\Data\Result save($ignoreEvents = false)
	 * @method void offsetSet() ArrayAccess
	 * @method void offsetExists() ArrayAccess
	 * @method void offsetUnset() ArrayAccess
	 * @method void offsetGet() ArrayAccess
	 * @method void rewind() Iterator
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty18 current() Iterator
	 * @method mixed key() Iterator
	 * @method void next() Iterator
	 * @method bool valid() Iterator
	 * @method int count() Countable
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty18_Collection merge(?\Bitrix\Iblock\Elements\EO_IblockProperty18_Collection $collection)
	 * @method bool isEmpty()
	 * @method array collectValues(int $valuesType = \Bitrix\Main\ORM\Objectify\Values::ALL, int $fieldsMask = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL, bool $recursive = false)
	 */
	class EO_IblockProperty18_Collection implements \ArrayAccess, \Iterator, \Countable {
		/* @var \Bitrix\Iblock\Elements\IblockProperty18Table */
		static public $dataClass = '\Bitrix\Iblock\Elements\IblockProperty18Table';
	}
}
namespace Bitrix\Iblock\Elements {
	/**
	 * @method static EO_IblockProperty18_Query query()
	 * @method static EO_IblockProperty18_Result getByPrimary($primary, array $parameters = [])
	 * @method static EO_IblockProperty18_Result getById($id)
	 * @method static EO_IblockProperty18_Result getList(array $parameters = [])
	 * @method static EO_IblockProperty18_Entity getEntity()
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty18 createObject($setDefaultValues = true)
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty18_Collection createCollection()
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty18 wakeUpObject($row)
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty18_Collection wakeUpCollection($rows)
	 */
	class IblockProperty18Table extends \Bitrix\Main\ORM\Data\DataManager {}
	/**
	 * Common methods:
	 * ---------------
	 *
	 * @method EO_IblockProperty18_Result exec()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty18 fetchObject()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty18_Collection fetchCollection()
	 */
	class EO_IblockProperty18_Query extends \Bitrix\Main\ORM\Query\Query {}
	/**
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty18 fetchObject()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty18_Collection fetchCollection()
	 */
	class EO_IblockProperty18_Result extends \Bitrix\Main\ORM\Query\Result {}
	/**
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty18 createObject($setDefaultValues = true)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty18_Collection createCollection()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty18 wakeUpObject($row)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty18_Collection wakeUpCollection($rows)
	 */
	class EO_IblockProperty18_Entity extends \Bitrix\Main\ORM\Entity {}
}
/* ORMENTITYANNOTATION:Bitrix\Iblock\Elements\IblockProperty17Table */
namespace Bitrix\Iblock\Elements {
	/**
	 * EO_IblockProperty17
	 * @see \Bitrix\Iblock\Elements\IblockProperty17Table
	 *
	 * Custom methods:
	 * ---------------
	 *
	 * @method \int getIblockElementId()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty17 setIblockElementId(\int|\Bitrix\Main\DB\SqlExpression $iblockElementId)
	 * @method bool hasIblockElementId()
	 * @method bool isIblockElementIdFilled()
	 * @method bool isIblockElementIdChanged()
	 * @method \int getValue()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty17 setValue(\int|\Bitrix\Main\DB\SqlExpression $value)
	 * @method bool hasValue()
	 * @method bool isValueFilled()
	 * @method bool isValueChanged()
	 * @method \int remindActualValue()
	 * @method \int requireValue()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty17 resetValue()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty17 unsetValue()
	 * @method \int fillValue()
	 * @method \Bitrix\Iblock\EO_PropertyEnumeration getItem()
	 * @method \Bitrix\Iblock\EO_PropertyEnumeration remindActualItem()
	 * @method \Bitrix\Iblock\EO_PropertyEnumeration requireItem()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty17 setItem(\Bitrix\Iblock\EO_PropertyEnumeration $object)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty17 resetItem()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty17 unsetItem()
	 * @method bool hasItem()
	 * @method bool isItemFilled()
	 * @method bool isItemChanged()
	 * @method \Bitrix\Iblock\EO_PropertyEnumeration fillItem()
	 *
	 * Common methods:
	 * ---------------
	 *
	 * @property-read \Bitrix\Main\ORM\Entity $entity
	 * @property-read array $primary
	 * @property-read int $state @see \Bitrix\Main\ORM\Objectify\State
	 * @property-read \Bitrix\Main\Type\Dictionary $customData
	 * @property \Bitrix\Main\Authentication\Context $authContext
	 * @method mixed get($fieldName)
	 * @method mixed remindActual($fieldName)
	 * @method mixed require($fieldName)
	 * @method bool has($fieldName)
	 * @method bool isFilled($fieldName)
	 * @method bool isChanged($fieldName)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty17 set($fieldName, $value)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty17 reset($fieldName)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty17 unset($fieldName)
	 * @method void addTo($fieldName, $value)
	 * @method void removeFrom($fieldName, $value)
	 * @method void removeAll($fieldName)
	 * @method \Bitrix\Main\ORM\Data\Result delete()
	 * @method mixed fill($fields = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL) flag or array of field names
	 * @method mixed[] collectValues($valuesType = \Bitrix\Main\ORM\Objectify\Values::ALL, $fieldsMask = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL)
	 * @method \Bitrix\Main\ORM\Data\AddResult|\Bitrix\Main\ORM\Data\UpdateResult|\Bitrix\Main\ORM\Data\Result save()
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty17 wakeUp($data)
	 */
	class EO_IblockProperty17 {
		/* @var \Bitrix\Iblock\Elements\IblockProperty17Table */
		static public $dataClass = '\Bitrix\Iblock\Elements\IblockProperty17Table';
		/**
		 * @param bool|array $setDefaultValues
		 */
		public function __construct($setDefaultValues = true) {}
	}
}
namespace Bitrix\Iblock\Elements {
	/**
	 * EO_IblockProperty17_Collection
	 *
	 * Custom methods:
	 * ---------------
	 *
	 * @method \int[] getIblockElementIdList()
	 * @method \int[] getValueList()
	 * @method \int[] fillValue()
	 * @method \Bitrix\Iblock\EO_PropertyEnumeration[] getItemList()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty17_Collection getItemCollection()
	 * @method \Bitrix\Iblock\EO_PropertyEnumeration_Collection fillItem()
	 *
	 * Common methods:
	 * ---------------
	 *
	 * @property-read \Bitrix\Main\ORM\Entity $entity
	 * @method void add(\Bitrix\Iblock\Elements\EO_IblockProperty17 $object)
	 * @method bool has(\Bitrix\Iblock\Elements\EO_IblockProperty17 $object)
	 * @method bool hasByPrimary($primary)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty17 getByPrimary($primary)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty17[] getAll()
	 * @method bool remove(\Bitrix\Iblock\Elements\EO_IblockProperty17 $object)
	 * @method void removeByPrimary($primary)
	 * @method array|\Bitrix\Main\ORM\Objectify\Collection|null fill($fields = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL) flag or array of field names
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty17_Collection wakeUp($data)
	 * @method \Bitrix\Main\ORM\Data\Result save($ignoreEvents = false)
	 * @method void offsetSet() ArrayAccess
	 * @method void offsetExists() ArrayAccess
	 * @method void offsetUnset() ArrayAccess
	 * @method void offsetGet() ArrayAccess
	 * @method void rewind() Iterator
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty17 current() Iterator
	 * @method mixed key() Iterator
	 * @method void next() Iterator
	 * @method bool valid() Iterator
	 * @method int count() Countable
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty17_Collection merge(?\Bitrix\Iblock\Elements\EO_IblockProperty17_Collection $collection)
	 * @method bool isEmpty()
	 * @method array collectValues(int $valuesType = \Bitrix\Main\ORM\Objectify\Values::ALL, int $fieldsMask = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL, bool $recursive = false)
	 */
	class EO_IblockProperty17_Collection implements \ArrayAccess, \Iterator, \Countable {
		/* @var \Bitrix\Iblock\Elements\IblockProperty17Table */
		static public $dataClass = '\Bitrix\Iblock\Elements\IblockProperty17Table';
	}
}
namespace Bitrix\Iblock\Elements {
	/**
	 * @method static EO_IblockProperty17_Query query()
	 * @method static EO_IblockProperty17_Result getByPrimary($primary, array $parameters = [])
	 * @method static EO_IblockProperty17_Result getById($id)
	 * @method static EO_IblockProperty17_Result getList(array $parameters = [])
	 * @method static EO_IblockProperty17_Entity getEntity()
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty17 createObject($setDefaultValues = true)
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty17_Collection createCollection()
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty17 wakeUpObject($row)
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty17_Collection wakeUpCollection($rows)
	 */
	class IblockProperty17Table extends \Bitrix\Main\ORM\Data\DataManager {}
	/**
	 * Common methods:
	 * ---------------
	 *
	 * @method EO_IblockProperty17_Result exec()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty17 fetchObject()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty17_Collection fetchCollection()
	 */
	class EO_IblockProperty17_Query extends \Bitrix\Main\ORM\Query\Query {}
	/**
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty17 fetchObject()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty17_Collection fetchCollection()
	 */
	class EO_IblockProperty17_Result extends \Bitrix\Main\ORM\Query\Result {}
	/**
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty17 createObject($setDefaultValues = true)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty17_Collection createCollection()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty17 wakeUpObject($row)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty17_Collection wakeUpCollection($rows)
	 */
	class EO_IblockProperty17_Entity extends \Bitrix\Main\ORM\Entity {}
}
/* ORMENTITYANNOTATION:Bitrix\Iblock\Elements\ElementIndicatorVariantsTable */
namespace Bitrix\Iblock\Elements {
	/**
	 * EO_ElementIndicatorVariants
	 * @see \Bitrix\Iblock\Elements\ElementIndicatorVariantsTable
	 *
	 * Custom methods:
	 * ---------------
	 *
	 * @method \int getId()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicatorVariants setId(\int|\Bitrix\Main\DB\SqlExpression $id)
	 * @method bool hasId()
	 * @method bool isIdFilled()
	 * @method bool isIdChanged()
	 * @method \Bitrix\Main\Type\DateTime getTimestampX()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicatorVariants setTimestampX(\Bitrix\Main\Type\DateTime|\Bitrix\Main\DB\SqlExpression $timestampX)
	 * @method bool hasTimestampX()
	 * @method bool isTimestampXFilled()
	 * @method bool isTimestampXChanged()
	 * @method \Bitrix\Main\Type\DateTime remindActualTimestampX()
	 * @method \Bitrix\Main\Type\DateTime requireTimestampX()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicatorVariants resetTimestampX()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicatorVariants unsetTimestampX()
	 * @method \Bitrix\Main\Type\DateTime fillTimestampX()
	 * @method \int getModifiedBy()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicatorVariants setModifiedBy(\int|\Bitrix\Main\DB\SqlExpression $modifiedBy)
	 * @method bool hasModifiedBy()
	 * @method bool isModifiedByFilled()
	 * @method bool isModifiedByChanged()
	 * @method \int remindActualModifiedBy()
	 * @method \int requireModifiedBy()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicatorVariants resetModifiedBy()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicatorVariants unsetModifiedBy()
	 * @method \int fillModifiedBy()
	 * @method \Bitrix\Main\Type\DateTime getDateCreate()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicatorVariants setDateCreate(\Bitrix\Main\Type\DateTime|\Bitrix\Main\DB\SqlExpression $dateCreate)
	 * @method bool hasDateCreate()
	 * @method bool isDateCreateFilled()
	 * @method bool isDateCreateChanged()
	 * @method \Bitrix\Main\Type\DateTime remindActualDateCreate()
	 * @method \Bitrix\Main\Type\DateTime requireDateCreate()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicatorVariants resetDateCreate()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicatorVariants unsetDateCreate()
	 * @method \Bitrix\Main\Type\DateTime fillDateCreate()
	 * @method \int getCreatedBy()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicatorVariants setCreatedBy(\int|\Bitrix\Main\DB\SqlExpression $createdBy)
	 * @method bool hasCreatedBy()
	 * @method bool isCreatedByFilled()
	 * @method bool isCreatedByChanged()
	 * @method \int remindActualCreatedBy()
	 * @method \int requireCreatedBy()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicatorVariants resetCreatedBy()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicatorVariants unsetCreatedBy()
	 * @method \int fillCreatedBy()
	 * @method \int getIblockId()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicatorVariants setIblockId(\int|\Bitrix\Main\DB\SqlExpression $iblockId)
	 * @method bool hasIblockId()
	 * @method bool isIblockIdFilled()
	 * @method bool isIblockIdChanged()
	 * @method \int remindActualIblockId()
	 * @method \int requireIblockId()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicatorVariants resetIblockId()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicatorVariants unsetIblockId()
	 * @method \int fillIblockId()
	 * @method \int getIblockSectionId()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicatorVariants setIblockSectionId(\int|\Bitrix\Main\DB\SqlExpression $iblockSectionId)
	 * @method bool hasIblockSectionId()
	 * @method bool isIblockSectionIdFilled()
	 * @method bool isIblockSectionIdChanged()
	 * @method \int remindActualIblockSectionId()
	 * @method \int requireIblockSectionId()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicatorVariants resetIblockSectionId()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicatorVariants unsetIblockSectionId()
	 * @method \int fillIblockSectionId()
	 * @method \boolean getActive()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicatorVariants setActive(\boolean|\Bitrix\Main\DB\SqlExpression $active)
	 * @method bool hasActive()
	 * @method bool isActiveFilled()
	 * @method bool isActiveChanged()
	 * @method \boolean remindActualActive()
	 * @method \boolean requireActive()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicatorVariants resetActive()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicatorVariants unsetActive()
	 * @method \boolean fillActive()
	 * @method \Bitrix\Main\Type\DateTime getActiveFrom()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicatorVariants setActiveFrom(\Bitrix\Main\Type\DateTime|\Bitrix\Main\DB\SqlExpression $activeFrom)
	 * @method bool hasActiveFrom()
	 * @method bool isActiveFromFilled()
	 * @method bool isActiveFromChanged()
	 * @method \Bitrix\Main\Type\DateTime remindActualActiveFrom()
	 * @method \Bitrix\Main\Type\DateTime requireActiveFrom()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicatorVariants resetActiveFrom()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicatorVariants unsetActiveFrom()
	 * @method \Bitrix\Main\Type\DateTime fillActiveFrom()
	 * @method \Bitrix\Main\Type\DateTime getActiveTo()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicatorVariants setActiveTo(\Bitrix\Main\Type\DateTime|\Bitrix\Main\DB\SqlExpression $activeTo)
	 * @method bool hasActiveTo()
	 * @method bool isActiveToFilled()
	 * @method bool isActiveToChanged()
	 * @method \Bitrix\Main\Type\DateTime remindActualActiveTo()
	 * @method \Bitrix\Main\Type\DateTime requireActiveTo()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicatorVariants resetActiveTo()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicatorVariants unsetActiveTo()
	 * @method \Bitrix\Main\Type\DateTime fillActiveTo()
	 * @method \int getSort()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicatorVariants setSort(\int|\Bitrix\Main\DB\SqlExpression $sort)
	 * @method bool hasSort()
	 * @method bool isSortFilled()
	 * @method bool isSortChanged()
	 * @method \int remindActualSort()
	 * @method \int requireSort()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicatorVariants resetSort()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicatorVariants unsetSort()
	 * @method \int fillSort()
	 * @method \string getName()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicatorVariants setName(\string|\Bitrix\Main\DB\SqlExpression $name)
	 * @method bool hasName()
	 * @method bool isNameFilled()
	 * @method bool isNameChanged()
	 * @method \string remindActualName()
	 * @method \string requireName()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicatorVariants resetName()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicatorVariants unsetName()
	 * @method \string fillName()
	 * @method \int getPreviewPicture()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicatorVariants setPreviewPicture(\int|\Bitrix\Main\DB\SqlExpression $previewPicture)
	 * @method bool hasPreviewPicture()
	 * @method bool isPreviewPictureFilled()
	 * @method bool isPreviewPictureChanged()
	 * @method \int remindActualPreviewPicture()
	 * @method \int requirePreviewPicture()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicatorVariants resetPreviewPicture()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicatorVariants unsetPreviewPicture()
	 * @method \int fillPreviewPicture()
	 * @method \string getPreviewText()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicatorVariants setPreviewText(\string|\Bitrix\Main\DB\SqlExpression $previewText)
	 * @method bool hasPreviewText()
	 * @method bool isPreviewTextFilled()
	 * @method bool isPreviewTextChanged()
	 * @method \string remindActualPreviewText()
	 * @method \string requirePreviewText()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicatorVariants resetPreviewText()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicatorVariants unsetPreviewText()
	 * @method \string fillPreviewText()
	 * @method \string getPreviewTextType()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicatorVariants setPreviewTextType(\string|\Bitrix\Main\DB\SqlExpression $previewTextType)
	 * @method bool hasPreviewTextType()
	 * @method bool isPreviewTextTypeFilled()
	 * @method bool isPreviewTextTypeChanged()
	 * @method \string remindActualPreviewTextType()
	 * @method \string requirePreviewTextType()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicatorVariants resetPreviewTextType()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicatorVariants unsetPreviewTextType()
	 * @method \string fillPreviewTextType()
	 * @method \int getDetailPicture()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicatorVariants setDetailPicture(\int|\Bitrix\Main\DB\SqlExpression $detailPicture)
	 * @method bool hasDetailPicture()
	 * @method bool isDetailPictureFilled()
	 * @method bool isDetailPictureChanged()
	 * @method \int remindActualDetailPicture()
	 * @method \int requireDetailPicture()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicatorVariants resetDetailPicture()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicatorVariants unsetDetailPicture()
	 * @method \int fillDetailPicture()
	 * @method \string getDetailText()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicatorVariants setDetailText(\string|\Bitrix\Main\DB\SqlExpression $detailText)
	 * @method bool hasDetailText()
	 * @method bool isDetailTextFilled()
	 * @method bool isDetailTextChanged()
	 * @method \string remindActualDetailText()
	 * @method \string requireDetailText()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicatorVariants resetDetailText()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicatorVariants unsetDetailText()
	 * @method \string fillDetailText()
	 * @method \string getDetailTextType()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicatorVariants setDetailTextType(\string|\Bitrix\Main\DB\SqlExpression $detailTextType)
	 * @method bool hasDetailTextType()
	 * @method bool isDetailTextTypeFilled()
	 * @method bool isDetailTextTypeChanged()
	 * @method \string remindActualDetailTextType()
	 * @method \string requireDetailTextType()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicatorVariants resetDetailTextType()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicatorVariants unsetDetailTextType()
	 * @method \string fillDetailTextType()
	 * @method \string getSearchableContent()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicatorVariants setSearchableContent(\string|\Bitrix\Main\DB\SqlExpression $searchableContent)
	 * @method bool hasSearchableContent()
	 * @method bool isSearchableContentFilled()
	 * @method bool isSearchableContentChanged()
	 * @method \string remindActualSearchableContent()
	 * @method \string requireSearchableContent()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicatorVariants resetSearchableContent()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicatorVariants unsetSearchableContent()
	 * @method \string fillSearchableContent()
	 * @method \int getWfStatusId()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicatorVariants setWfStatusId(\int|\Bitrix\Main\DB\SqlExpression $wfStatusId)
	 * @method bool hasWfStatusId()
	 * @method bool isWfStatusIdFilled()
	 * @method bool isWfStatusIdChanged()
	 * @method \int remindActualWfStatusId()
	 * @method \int requireWfStatusId()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicatorVariants resetWfStatusId()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicatorVariants unsetWfStatusId()
	 * @method \int fillWfStatusId()
	 * @method \int getWfParentElementId()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicatorVariants setWfParentElementId(\int|\Bitrix\Main\DB\SqlExpression $wfParentElementId)
	 * @method bool hasWfParentElementId()
	 * @method bool isWfParentElementIdFilled()
	 * @method bool isWfParentElementIdChanged()
	 * @method \int remindActualWfParentElementId()
	 * @method \int requireWfParentElementId()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicatorVariants resetWfParentElementId()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicatorVariants unsetWfParentElementId()
	 * @method \int fillWfParentElementId()
	 * @method \string getWfNew()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicatorVariants setWfNew(\string|\Bitrix\Main\DB\SqlExpression $wfNew)
	 * @method bool hasWfNew()
	 * @method bool isWfNewFilled()
	 * @method bool isWfNewChanged()
	 * @method \string remindActualWfNew()
	 * @method \string requireWfNew()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicatorVariants resetWfNew()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicatorVariants unsetWfNew()
	 * @method \string fillWfNew()
	 * @method \int getWfLockedBy()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicatorVariants setWfLockedBy(\int|\Bitrix\Main\DB\SqlExpression $wfLockedBy)
	 * @method bool hasWfLockedBy()
	 * @method bool isWfLockedByFilled()
	 * @method bool isWfLockedByChanged()
	 * @method \int remindActualWfLockedBy()
	 * @method \int requireWfLockedBy()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicatorVariants resetWfLockedBy()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicatorVariants unsetWfLockedBy()
	 * @method \int fillWfLockedBy()
	 * @method \Bitrix\Main\Type\DateTime getWfDateLock()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicatorVariants setWfDateLock(\Bitrix\Main\Type\DateTime|\Bitrix\Main\DB\SqlExpression $wfDateLock)
	 * @method bool hasWfDateLock()
	 * @method bool isWfDateLockFilled()
	 * @method bool isWfDateLockChanged()
	 * @method \Bitrix\Main\Type\DateTime remindActualWfDateLock()
	 * @method \Bitrix\Main\Type\DateTime requireWfDateLock()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicatorVariants resetWfDateLock()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicatorVariants unsetWfDateLock()
	 * @method \Bitrix\Main\Type\DateTime fillWfDateLock()
	 * @method \string getWfComments()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicatorVariants setWfComments(\string|\Bitrix\Main\DB\SqlExpression $wfComments)
	 * @method bool hasWfComments()
	 * @method bool isWfCommentsFilled()
	 * @method bool isWfCommentsChanged()
	 * @method \string remindActualWfComments()
	 * @method \string requireWfComments()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicatorVariants resetWfComments()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicatorVariants unsetWfComments()
	 * @method \string fillWfComments()
	 * @method \boolean getInSections()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicatorVariants setInSections(\boolean|\Bitrix\Main\DB\SqlExpression $inSections)
	 * @method bool hasInSections()
	 * @method bool isInSectionsFilled()
	 * @method bool isInSectionsChanged()
	 * @method \boolean remindActualInSections()
	 * @method \boolean requireInSections()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicatorVariants resetInSections()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicatorVariants unsetInSections()
	 * @method \boolean fillInSections()
	 * @method \string getXmlId()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicatorVariants setXmlId(\string|\Bitrix\Main\DB\SqlExpression $xmlId)
	 * @method bool hasXmlId()
	 * @method bool isXmlIdFilled()
	 * @method bool isXmlIdChanged()
	 * @method \string remindActualXmlId()
	 * @method \string requireXmlId()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicatorVariants resetXmlId()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicatorVariants unsetXmlId()
	 * @method \string fillXmlId()
	 * @method \string getCode()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicatorVariants setCode(\string|\Bitrix\Main\DB\SqlExpression $code)
	 * @method bool hasCode()
	 * @method bool isCodeFilled()
	 * @method bool isCodeChanged()
	 * @method \string remindActualCode()
	 * @method \string requireCode()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicatorVariants resetCode()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicatorVariants unsetCode()
	 * @method \string fillCode()
	 * @method \string getTags()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicatorVariants setTags(\string|\Bitrix\Main\DB\SqlExpression $tags)
	 * @method bool hasTags()
	 * @method bool isTagsFilled()
	 * @method bool isTagsChanged()
	 * @method \string remindActualTags()
	 * @method \string requireTags()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicatorVariants resetTags()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicatorVariants unsetTags()
	 * @method \string fillTags()
	 * @method \string getTmpId()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicatorVariants setTmpId(\string|\Bitrix\Main\DB\SqlExpression $tmpId)
	 * @method bool hasTmpId()
	 * @method bool isTmpIdFilled()
	 * @method bool isTmpIdChanged()
	 * @method \string remindActualTmpId()
	 * @method \string requireTmpId()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicatorVariants resetTmpId()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicatorVariants unsetTmpId()
	 * @method \string fillTmpId()
	 * @method \int getShowCounter()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicatorVariants setShowCounter(\int|\Bitrix\Main\DB\SqlExpression $showCounter)
	 * @method bool hasShowCounter()
	 * @method bool isShowCounterFilled()
	 * @method bool isShowCounterChanged()
	 * @method \int remindActualShowCounter()
	 * @method \int requireShowCounter()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicatorVariants resetShowCounter()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicatorVariants unsetShowCounter()
	 * @method \int fillShowCounter()
	 * @method \Bitrix\Main\Type\DateTime getShowCounterStart()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicatorVariants setShowCounterStart(\Bitrix\Main\Type\DateTime|\Bitrix\Main\DB\SqlExpression $showCounterStart)
	 * @method bool hasShowCounterStart()
	 * @method bool isShowCounterStartFilled()
	 * @method bool isShowCounterStartChanged()
	 * @method \Bitrix\Main\Type\DateTime remindActualShowCounterStart()
	 * @method \Bitrix\Main\Type\DateTime requireShowCounterStart()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicatorVariants resetShowCounterStart()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicatorVariants unsetShowCounterStart()
	 * @method \Bitrix\Main\Type\DateTime fillShowCounterStart()
	 * @method \Bitrix\Iblock\Iblock getIblock()
	 * @method \Bitrix\Iblock\Iblock remindActualIblock()
	 * @method \Bitrix\Iblock\Iblock requireIblock()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicatorVariants setIblock(\Bitrix\Iblock\Iblock $object)
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicatorVariants resetIblock()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicatorVariants unsetIblock()
	 * @method bool hasIblock()
	 * @method bool isIblockFilled()
	 * @method bool isIblockChanged()
	 * @method \Bitrix\Iblock\Iblock fillIblock()
	 * @method \Bitrix\Iblock\EO_Element getWfParentElement()
	 * @method \Bitrix\Iblock\EO_Element remindActualWfParentElement()
	 * @method \Bitrix\Iblock\EO_Element requireWfParentElement()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicatorVariants setWfParentElement(\Bitrix\Iblock\EO_Element $object)
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicatorVariants resetWfParentElement()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicatorVariants unsetWfParentElement()
	 * @method bool hasWfParentElement()
	 * @method bool isWfParentElementFilled()
	 * @method bool isWfParentElementChanged()
	 * @method \Bitrix\Iblock\EO_Element fillWfParentElement()
	 * @method \Bitrix\Iblock\EO_Section getIblockSection()
	 * @method \Bitrix\Iblock\EO_Section remindActualIblockSection()
	 * @method \Bitrix\Iblock\EO_Section requireIblockSection()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicatorVariants setIblockSection(\Bitrix\Iblock\EO_Section $object)
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicatorVariants resetIblockSection()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicatorVariants unsetIblockSection()
	 * @method bool hasIblockSection()
	 * @method bool isIblockSectionFilled()
	 * @method bool isIblockSectionChanged()
	 * @method \Bitrix\Iblock\EO_Section fillIblockSection()
	 * @method \Bitrix\Main\EO_User getModifiedByUser()
	 * @method \Bitrix\Main\EO_User remindActualModifiedByUser()
	 * @method \Bitrix\Main\EO_User requireModifiedByUser()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicatorVariants setModifiedByUser(\Bitrix\Main\EO_User $object)
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicatorVariants resetModifiedByUser()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicatorVariants unsetModifiedByUser()
	 * @method bool hasModifiedByUser()
	 * @method bool isModifiedByUserFilled()
	 * @method bool isModifiedByUserChanged()
	 * @method \Bitrix\Main\EO_User fillModifiedByUser()
	 * @method \Bitrix\Main\EO_User getCreatedByUser()
	 * @method \Bitrix\Main\EO_User remindActualCreatedByUser()
	 * @method \Bitrix\Main\EO_User requireCreatedByUser()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicatorVariants setCreatedByUser(\Bitrix\Main\EO_User $object)
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicatorVariants resetCreatedByUser()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicatorVariants unsetCreatedByUser()
	 * @method bool hasCreatedByUser()
	 * @method bool isCreatedByUserFilled()
	 * @method bool isCreatedByUserChanged()
	 * @method \Bitrix\Main\EO_User fillCreatedByUser()
	 * @method \Bitrix\Main\EO_User getWfLockedByUser()
	 * @method \Bitrix\Main\EO_User remindActualWfLockedByUser()
	 * @method \Bitrix\Main\EO_User requireWfLockedByUser()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicatorVariants setWfLockedByUser(\Bitrix\Main\EO_User $object)
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicatorVariants resetWfLockedByUser()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicatorVariants unsetWfLockedByUser()
	 * @method bool hasWfLockedByUser()
	 * @method bool isWfLockedByUserFilled()
	 * @method bool isWfLockedByUserChanged()
	 * @method \Bitrix\Main\EO_User fillWfLockedByUser()
	 * @method \Bitrix\Iblock\EO_Section_Collection getSections()
	 * @method \Bitrix\Iblock\EO_Section_Collection requireSections()
	 * @method \Bitrix\Iblock\EO_Section_Collection fillSections()
	 * @method bool hasSections()
	 * @method bool isSectionsFilled()
	 * @method bool isSectionsChanged()
	 * @method void addToSections(\Bitrix\Iblock\EO_Section $section)
	 * @method void removeFromSections(\Bitrix\Iblock\EO_Section $section)
	 * @method void removeAllSections()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicatorVariants resetSections()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicatorVariants unsetSections()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty19 getIndicator()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty19 remindActualIndicator()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty19 requireIndicator()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicatorVariants setIndicator(\Bitrix\Iblock\Elements\EO_IblockProperty19|\Bitrix\Iblock\ORM\PropertyValue|\int $object)
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicatorVariants resetIndicator()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicatorVariants unsetIndicator()
	 * @method bool hasIndicator()
	 * @method bool isIndicatorFilled()
	 * @method bool isIndicatorChanged()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty19 fillIndicator()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty20 getTicker()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty20 remindActualTicker()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty20 requireTicker()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicatorVariants setTicker(\Bitrix\Iblock\Elements\EO_IblockProperty20|\Bitrix\Iblock\ORM\PropertyValue|\int $object)
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicatorVariants resetTicker()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicatorVariants unsetTicker()
	 * @method bool hasTicker()
	 * @method bool isTickerFilled()
	 * @method bool isTickerChanged()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty20 fillTicker()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty21_Collection getParams()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty21_Collection requireParams()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty21_Collection fillParams()
	 * @method bool hasParams()
	 * @method bool isParamsFilled()
	 * @method bool isParamsChanged()
	 * @method void addToParams(\Bitrix\Iblock\Elements\EO_IblockProperty21|\Bitrix\Iblock\ORM\PropertyValue|\string $iblockProperty21)
	 * @method void removeFromParams(\Bitrix\Iblock\Elements\EO_IblockProperty21|\Bitrix\Iblock\ORM\PropertyValue|\string $iblockProperty21)
	 * @method void removeAllParams()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicatorVariants resetParams()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicatorVariants unsetParams()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty22 getUpdatePeriod()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty22 remindActualUpdatePeriod()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty22 requireUpdatePeriod()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicatorVariants setUpdatePeriod(\Bitrix\Iblock\Elements\EO_IblockProperty22|\Bitrix\Iblock\ORM\PropertyValue|\float $object)
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicatorVariants resetUpdatePeriod()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicatorVariants unsetUpdatePeriod()
	 * @method bool hasUpdatePeriod()
	 * @method bool isUpdatePeriodFilled()
	 * @method bool isUpdatePeriodChanged()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty22 fillUpdatePeriod()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty23 getUpdatedDatatime()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty23 remindActualUpdatedDatatime()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty23 requireUpdatedDatatime()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicatorVariants setUpdatedDatatime(\Bitrix\Iblock\Elements\EO_IblockProperty23|\Bitrix\Iblock\ORM\PropertyValue|\string $object)
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicatorVariants resetUpdatedDatatime()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicatorVariants unsetUpdatedDatatime()
	 * @method bool hasUpdatedDatatime()
	 * @method bool isUpdatedDatatimeFilled()
	 * @method bool isUpdatedDatatimeChanged()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty23 fillUpdatedDatatime()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty33 getUpdatePeriodMinutes()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty33 remindActualUpdatePeriodMinutes()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty33 requireUpdatePeriodMinutes()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicatorVariants setUpdatePeriodMinutes(\Bitrix\Iblock\Elements\EO_IblockProperty33|\Bitrix\Iblock\ORM\PropertyValue|\string $object)
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicatorVariants resetUpdatePeriodMinutes()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicatorVariants unsetUpdatePeriodMinutes()
	 * @method bool hasUpdatePeriodMinutes()
	 * @method bool isUpdatePeriodMinutesFilled()
	 * @method bool isUpdatePeriodMinutesChanged()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty33 fillUpdatePeriodMinutes()
	 *
	 * Common methods:
	 * ---------------
	 *
	 * @property-read \Bitrix\Main\ORM\Entity $entity
	 * @property-read array $primary
	 * @property-read int $state @see \Bitrix\Main\ORM\Objectify\State
	 * @property-read \Bitrix\Main\Type\Dictionary $customData
	 * @property \Bitrix\Main\Authentication\Context $authContext
	 * @method mixed get($fieldName)
	 * @method mixed remindActual($fieldName)
	 * @method mixed require($fieldName)
	 * @method bool has($fieldName)
	 * @method bool isFilled($fieldName)
	 * @method bool isChanged($fieldName)
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicatorVariants set($fieldName, $value)
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicatorVariants reset($fieldName)
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicatorVariants unset($fieldName)
	 * @method void addTo($fieldName, $value)
	 * @method void removeFrom($fieldName, $value)
	 * @method void removeAll($fieldName)
	 * @method \Bitrix\Main\ORM\Data\Result delete()
	 * @method mixed fill($fields = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL) flag or array of field names
	 * @method mixed[] collectValues($valuesType = \Bitrix\Main\ORM\Objectify\Values::ALL, $fieldsMask = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL)
	 * @method \Bitrix\Main\ORM\Data\AddResult|\Bitrix\Main\ORM\Data\UpdateResult|\Bitrix\Main\ORM\Data\Result save()
	 * @method static \Bitrix\Iblock\Elements\EO_ElementIndicatorVariants wakeUp($data)
	 */
	class EO_ElementIndicatorVariants {
		/* @var \Bitrix\Iblock\Elements\ElementIndicatorVariantsTable */
		static public $dataClass = '\Bitrix\Iblock\Elements\ElementIndicatorVariantsTable';
		/**
		 * @param bool|array $setDefaultValues
		 */
		public function __construct($setDefaultValues = true) {}
	}
}
namespace Bitrix\Iblock\Elements {
	/**
	 * EO_ElementIndicatorVariants_Collection
	 *
	 * Custom methods:
	 * ---------------
	 *
	 * @method \int[] getIdList()
	 * @method \Bitrix\Main\Type\DateTime[] getTimestampXList()
	 * @method \Bitrix\Main\Type\DateTime[] fillTimestampX()
	 * @method \int[] getModifiedByList()
	 * @method \int[] fillModifiedBy()
	 * @method \Bitrix\Main\Type\DateTime[] getDateCreateList()
	 * @method \Bitrix\Main\Type\DateTime[] fillDateCreate()
	 * @method \int[] getCreatedByList()
	 * @method \int[] fillCreatedBy()
	 * @method \int[] getIblockIdList()
	 * @method \int[] fillIblockId()
	 * @method \int[] getIblockSectionIdList()
	 * @method \int[] fillIblockSectionId()
	 * @method \boolean[] getActiveList()
	 * @method \boolean[] fillActive()
	 * @method \Bitrix\Main\Type\DateTime[] getActiveFromList()
	 * @method \Bitrix\Main\Type\DateTime[] fillActiveFrom()
	 * @method \Bitrix\Main\Type\DateTime[] getActiveToList()
	 * @method \Bitrix\Main\Type\DateTime[] fillActiveTo()
	 * @method \int[] getSortList()
	 * @method \int[] fillSort()
	 * @method \string[] getNameList()
	 * @method \string[] fillName()
	 * @method \int[] getPreviewPictureList()
	 * @method \int[] fillPreviewPicture()
	 * @method \string[] getPreviewTextList()
	 * @method \string[] fillPreviewText()
	 * @method \string[] getPreviewTextTypeList()
	 * @method \string[] fillPreviewTextType()
	 * @method \int[] getDetailPictureList()
	 * @method \int[] fillDetailPicture()
	 * @method \string[] getDetailTextList()
	 * @method \string[] fillDetailText()
	 * @method \string[] getDetailTextTypeList()
	 * @method \string[] fillDetailTextType()
	 * @method \string[] getSearchableContentList()
	 * @method \string[] fillSearchableContent()
	 * @method \int[] getWfStatusIdList()
	 * @method \int[] fillWfStatusId()
	 * @method \int[] getWfParentElementIdList()
	 * @method \int[] fillWfParentElementId()
	 * @method \string[] getWfNewList()
	 * @method \string[] fillWfNew()
	 * @method \int[] getWfLockedByList()
	 * @method \int[] fillWfLockedBy()
	 * @method \Bitrix\Main\Type\DateTime[] getWfDateLockList()
	 * @method \Bitrix\Main\Type\DateTime[] fillWfDateLock()
	 * @method \string[] getWfCommentsList()
	 * @method \string[] fillWfComments()
	 * @method \boolean[] getInSectionsList()
	 * @method \boolean[] fillInSections()
	 * @method \string[] getXmlIdList()
	 * @method \string[] fillXmlId()
	 * @method \string[] getCodeList()
	 * @method \string[] fillCode()
	 * @method \string[] getTagsList()
	 * @method \string[] fillTags()
	 * @method \string[] getTmpIdList()
	 * @method \string[] fillTmpId()
	 * @method \int[] getShowCounterList()
	 * @method \int[] fillShowCounter()
	 * @method \Bitrix\Main\Type\DateTime[] getShowCounterStartList()
	 * @method \Bitrix\Main\Type\DateTime[] fillShowCounterStart()
	 * @method \Bitrix\Iblock\Iblock[] getIblockList()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicatorVariants_Collection getIblockCollection()
	 * @method \Bitrix\Iblock\EO_Iblock_Collection fillIblock()
	 * @method \Bitrix\Iblock\EO_Element[] getWfParentElementList()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicatorVariants_Collection getWfParentElementCollection()
	 * @method \Bitrix\Iblock\EO_Element_Collection fillWfParentElement()
	 * @method \Bitrix\Iblock\EO_Section[] getIblockSectionList()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicatorVariants_Collection getIblockSectionCollection()
	 * @method \Bitrix\Iblock\EO_Section_Collection fillIblockSection()
	 * @method \Bitrix\Main\EO_User[] getModifiedByUserList()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicatorVariants_Collection getModifiedByUserCollection()
	 * @method \Bitrix\Main\EO_User_Collection fillModifiedByUser()
	 * @method \Bitrix\Main\EO_User[] getCreatedByUserList()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicatorVariants_Collection getCreatedByUserCollection()
	 * @method \Bitrix\Main\EO_User_Collection fillCreatedByUser()
	 * @method \Bitrix\Main\EO_User[] getWfLockedByUserList()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicatorVariants_Collection getWfLockedByUserCollection()
	 * @method \Bitrix\Main\EO_User_Collection fillWfLockedByUser()
	 * @method \Bitrix\Iblock\EO_Section_Collection[] getSectionsList()
	 * @method \Bitrix\Iblock\EO_Section_Collection getSectionsCollection()
	 * @method \Bitrix\Iblock\EO_Section_Collection fillSections()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty19[] getIndicatorList()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicatorVariants_Collection getIndicatorCollection()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty19_Collection fillIndicator()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty20[] getTickerList()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicatorVariants_Collection getTickerCollection()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty20_Collection fillTicker()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty21_Collection[] getParamsList()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty21_Collection getParamsCollection()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty21_Collection fillParams()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty22[] getUpdatePeriodList()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicatorVariants_Collection getUpdatePeriodCollection()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty22_Collection fillUpdatePeriod()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty23[] getUpdatedDatatimeList()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicatorVariants_Collection getUpdatedDatatimeCollection()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty23_Collection fillUpdatedDatatime()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty33[] getUpdatePeriodMinutesList()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicatorVariants_Collection getUpdatePeriodMinutesCollection()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty33_Collection fillUpdatePeriodMinutes()
	 *
	 * Common methods:
	 * ---------------
	 *
	 * @property-read \Bitrix\Main\ORM\Entity $entity
	 * @method void add(\Bitrix\Iblock\Elements\EO_ElementIndicatorVariants $object)
	 * @method bool has(\Bitrix\Iblock\Elements\EO_ElementIndicatorVariants $object)
	 * @method bool hasByPrimary($primary)
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicatorVariants getByPrimary($primary)
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicatorVariants[] getAll()
	 * @method bool remove(\Bitrix\Iblock\Elements\EO_ElementIndicatorVariants $object)
	 * @method void removeByPrimary($primary)
	 * @method array|\Bitrix\Main\ORM\Objectify\Collection|null fill($fields = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL) flag or array of field names
	 * @method static \Bitrix\Iblock\Elements\EO_ElementIndicatorVariants_Collection wakeUp($data)
	 * @method \Bitrix\Main\ORM\Data\Result save($ignoreEvents = false)
	 * @method void offsetSet() ArrayAccess
	 * @method void offsetExists() ArrayAccess
	 * @method void offsetUnset() ArrayAccess
	 * @method void offsetGet() ArrayAccess
	 * @method void rewind() Iterator
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicatorVariants current() Iterator
	 * @method mixed key() Iterator
	 * @method void next() Iterator
	 * @method bool valid() Iterator
	 * @method int count() Countable
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicatorVariants_Collection merge(?\Bitrix\Iblock\Elements\EO_ElementIndicatorVariants_Collection $collection)
	 * @method bool isEmpty()
	 * @method array collectValues(int $valuesType = \Bitrix\Main\ORM\Objectify\Values::ALL, int $fieldsMask = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL, bool $recursive = false)
	 */
	class EO_ElementIndicatorVariants_Collection implements \ArrayAccess, \Iterator, \Countable {
		/* @var \Bitrix\Iblock\Elements\ElementIndicatorVariantsTable */
		static public $dataClass = '\Bitrix\Iblock\Elements\ElementIndicatorVariantsTable';
	}
}
namespace Bitrix\Iblock\Elements {
	/**
	 * @method static \Bitrix\Iblock\ORM\Query query()
	 * @method static EO_ElementIndicatorVariants_Result getByPrimary($primary, array $parameters = [])
	 * @method static EO_ElementIndicatorVariants_Result getById($id)
	 * @method static EO_ElementIndicatorVariants_Result getList(array $parameters = [])
	 * @method static EO_ElementIndicatorVariants_Entity getEntity()
	 * @method static \Bitrix\Iblock\Elements\EO_ElementIndicatorVariants createObject($setDefaultValues = true)
	 * @method static \Bitrix\Iblock\Elements\EO_ElementIndicatorVariants_Collection createCollection()
	 * @method static \Bitrix\Iblock\Elements\EO_ElementIndicatorVariants wakeUpObject($row)
	 * @method static \Bitrix\Iblock\Elements\EO_ElementIndicatorVariants_Collection wakeUpCollection($rows)
	 */
	class ElementIndicatorVariantsTable extends \Bitrix\Main\ORM\Data\DataManager {}
	/**
	 * Common methods:
	 * ---------------
	 *
	 * @method EO_ElementIndicatorVariants_Result exec()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicatorVariants fetchObject()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicatorVariants_Collection fetchCollection()
	 */
	class EO_ElementIndicatorVariants_Query extends \Bitrix\Main\ORM\Query\Query {}
	/**
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicatorVariants fetchObject()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicatorVariants_Collection fetchCollection()
	 */
	class EO_ElementIndicatorVariants_Result extends \Bitrix\Main\ORM\Query\Result {}
	/**
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicatorVariants createObject($setDefaultValues = true)
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicatorVariants_Collection createCollection()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicatorVariants wakeUpObject($row)
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicatorVariants_Collection wakeUpCollection($rows)
	 */
	class EO_ElementIndicatorVariants_Entity extends \Bitrix\Main\ORM\Entity {}
}
/* ORMENTITYANNOTATION:Bitrix\Iblock\Elements\IblockProperty19Table */
namespace Bitrix\Iblock\Elements {
	/**
	 * EO_IblockProperty19
	 * @see \Bitrix\Iblock\Elements\IblockProperty19Table
	 *
	 * Custom methods:
	 * ---------------
	 *
	 * @method \int getIblockElementId()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty19 setIblockElementId(\int|\Bitrix\Main\DB\SqlExpression $iblockElementId)
	 * @method bool hasIblockElementId()
	 * @method bool isIblockElementIdFilled()
	 * @method bool isIblockElementIdChanged()
	 * @method \int getValue()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty19 setValue(\int|\Bitrix\Main\DB\SqlExpression $value)
	 * @method bool hasValue()
	 * @method bool isValueFilled()
	 * @method bool isValueChanged()
	 * @method \int remindActualValue()
	 * @method \int requireValue()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty19 resetValue()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty19 unsetValue()
	 * @method \int fillValue()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicators getElement()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicators remindActualElement()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicators requireElement()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty19 setElement(\Bitrix\Iblock\Elements\EO_ElementIndicators $object)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty19 resetElement()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty19 unsetElement()
	 * @method bool hasElement()
	 * @method bool isElementFilled()
	 * @method bool isElementChanged()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicators fillElement()
	 *
	 * Common methods:
	 * ---------------
	 *
	 * @property-read \Bitrix\Main\ORM\Entity $entity
	 * @property-read array $primary
	 * @property-read int $state @see \Bitrix\Main\ORM\Objectify\State
	 * @property-read \Bitrix\Main\Type\Dictionary $customData
	 * @property \Bitrix\Main\Authentication\Context $authContext
	 * @method mixed get($fieldName)
	 * @method mixed remindActual($fieldName)
	 * @method mixed require($fieldName)
	 * @method bool has($fieldName)
	 * @method bool isFilled($fieldName)
	 * @method bool isChanged($fieldName)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty19 set($fieldName, $value)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty19 reset($fieldName)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty19 unset($fieldName)
	 * @method void addTo($fieldName, $value)
	 * @method void removeFrom($fieldName, $value)
	 * @method void removeAll($fieldName)
	 * @method \Bitrix\Main\ORM\Data\Result delete()
	 * @method mixed fill($fields = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL) flag or array of field names
	 * @method mixed[] collectValues($valuesType = \Bitrix\Main\ORM\Objectify\Values::ALL, $fieldsMask = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL)
	 * @method \Bitrix\Main\ORM\Data\AddResult|\Bitrix\Main\ORM\Data\UpdateResult|\Bitrix\Main\ORM\Data\Result save()
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty19 wakeUp($data)
	 */
	class EO_IblockProperty19 {
		/* @var \Bitrix\Iblock\Elements\IblockProperty19Table */
		static public $dataClass = '\Bitrix\Iblock\Elements\IblockProperty19Table';
		/**
		 * @param bool|array $setDefaultValues
		 */
		public function __construct($setDefaultValues = true) {}
	}
}
namespace Bitrix\Iblock\Elements {
	/**
	 * EO_IblockProperty19_Collection
	 *
	 * Custom methods:
	 * ---------------
	 *
	 * @method \int[] getIblockElementIdList()
	 * @method \int[] getValueList()
	 * @method \int[] fillValue()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicators[] getElementList()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty19_Collection getElementCollection()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicators_Collection fillElement()
	 *
	 * Common methods:
	 * ---------------
	 *
	 * @property-read \Bitrix\Main\ORM\Entity $entity
	 * @method void add(\Bitrix\Iblock\Elements\EO_IblockProperty19 $object)
	 * @method bool has(\Bitrix\Iblock\Elements\EO_IblockProperty19 $object)
	 * @method bool hasByPrimary($primary)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty19 getByPrimary($primary)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty19[] getAll()
	 * @method bool remove(\Bitrix\Iblock\Elements\EO_IblockProperty19 $object)
	 * @method void removeByPrimary($primary)
	 * @method array|\Bitrix\Main\ORM\Objectify\Collection|null fill($fields = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL) flag or array of field names
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty19_Collection wakeUp($data)
	 * @method \Bitrix\Main\ORM\Data\Result save($ignoreEvents = false)
	 * @method void offsetSet() ArrayAccess
	 * @method void offsetExists() ArrayAccess
	 * @method void offsetUnset() ArrayAccess
	 * @method void offsetGet() ArrayAccess
	 * @method void rewind() Iterator
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty19 current() Iterator
	 * @method mixed key() Iterator
	 * @method void next() Iterator
	 * @method bool valid() Iterator
	 * @method int count() Countable
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty19_Collection merge(?\Bitrix\Iblock\Elements\EO_IblockProperty19_Collection $collection)
	 * @method bool isEmpty()
	 * @method array collectValues(int $valuesType = \Bitrix\Main\ORM\Objectify\Values::ALL, int $fieldsMask = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL, bool $recursive = false)
	 */
	class EO_IblockProperty19_Collection implements \ArrayAccess, \Iterator, \Countable {
		/* @var \Bitrix\Iblock\Elements\IblockProperty19Table */
		static public $dataClass = '\Bitrix\Iblock\Elements\IblockProperty19Table';
	}
}
namespace Bitrix\Iblock\Elements {
	/**
	 * @method static EO_IblockProperty19_Query query()
	 * @method static EO_IblockProperty19_Result getByPrimary($primary, array $parameters = [])
	 * @method static EO_IblockProperty19_Result getById($id)
	 * @method static EO_IblockProperty19_Result getList(array $parameters = [])
	 * @method static EO_IblockProperty19_Entity getEntity()
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty19 createObject($setDefaultValues = true)
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty19_Collection createCollection()
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty19 wakeUpObject($row)
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty19_Collection wakeUpCollection($rows)
	 */
	class IblockProperty19Table extends \Bitrix\Main\ORM\Data\DataManager {}
	/**
	 * Common methods:
	 * ---------------
	 *
	 * @method EO_IblockProperty19_Result exec()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty19 fetchObject()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty19_Collection fetchCollection()
	 */
	class EO_IblockProperty19_Query extends \Bitrix\Main\ORM\Query\Query {}
	/**
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty19 fetchObject()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty19_Collection fetchCollection()
	 */
	class EO_IblockProperty19_Result extends \Bitrix\Main\ORM\Query\Result {}
	/**
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty19 createObject($setDefaultValues = true)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty19_Collection createCollection()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty19 wakeUpObject($row)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty19_Collection wakeUpCollection($rows)
	 */
	class EO_IblockProperty19_Entity extends \Bitrix\Main\ORM\Entity {}
}
/* ORMENTITYANNOTATION:Bitrix\Iblock\Elements\IblockProperty20Table */
namespace Bitrix\Iblock\Elements {
	/**
	 * EO_IblockProperty20
	 * @see \Bitrix\Iblock\Elements\IblockProperty20Table
	 *
	 * Custom methods:
	 * ---------------
	 *
	 * @method \int getIblockElementId()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty20 setIblockElementId(\int|\Bitrix\Main\DB\SqlExpression $iblockElementId)
	 * @method bool hasIblockElementId()
	 * @method bool isIblockElementIdFilled()
	 * @method bool isIblockElementIdChanged()
	 * @method \int getValue()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty20 setValue(\int|\Bitrix\Main\DB\SqlExpression $value)
	 * @method bool hasValue()
	 * @method bool isValueFilled()
	 * @method bool isValueChanged()
	 * @method \int remindActualValue()
	 * @method \int requireValue()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty20 resetValue()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty20 unsetValue()
	 * @method \int fillValue()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTickers getElement()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTickers remindActualElement()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTickers requireElement()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty20 setElement(\Bitrix\Iblock\Elements\EO_ElementTickers $object)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty20 resetElement()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty20 unsetElement()
	 * @method bool hasElement()
	 * @method bool isElementFilled()
	 * @method bool isElementChanged()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTickers fillElement()
	 *
	 * Common methods:
	 * ---------------
	 *
	 * @property-read \Bitrix\Main\ORM\Entity $entity
	 * @property-read array $primary
	 * @property-read int $state @see \Bitrix\Main\ORM\Objectify\State
	 * @property-read \Bitrix\Main\Type\Dictionary $customData
	 * @property \Bitrix\Main\Authentication\Context $authContext
	 * @method mixed get($fieldName)
	 * @method mixed remindActual($fieldName)
	 * @method mixed require($fieldName)
	 * @method bool has($fieldName)
	 * @method bool isFilled($fieldName)
	 * @method bool isChanged($fieldName)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty20 set($fieldName, $value)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty20 reset($fieldName)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty20 unset($fieldName)
	 * @method void addTo($fieldName, $value)
	 * @method void removeFrom($fieldName, $value)
	 * @method void removeAll($fieldName)
	 * @method \Bitrix\Main\ORM\Data\Result delete()
	 * @method mixed fill($fields = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL) flag or array of field names
	 * @method mixed[] collectValues($valuesType = \Bitrix\Main\ORM\Objectify\Values::ALL, $fieldsMask = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL)
	 * @method \Bitrix\Main\ORM\Data\AddResult|\Bitrix\Main\ORM\Data\UpdateResult|\Bitrix\Main\ORM\Data\Result save()
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty20 wakeUp($data)
	 */
	class EO_IblockProperty20 {
		/* @var \Bitrix\Iblock\Elements\IblockProperty20Table */
		static public $dataClass = '\Bitrix\Iblock\Elements\IblockProperty20Table';
		/**
		 * @param bool|array $setDefaultValues
		 */
		public function __construct($setDefaultValues = true) {}
	}
}
namespace Bitrix\Iblock\Elements {
	/**
	 * EO_IblockProperty20_Collection
	 *
	 * Custom methods:
	 * ---------------
	 *
	 * @method \int[] getIblockElementIdList()
	 * @method \int[] getValueList()
	 * @method \int[] fillValue()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTickers[] getElementList()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty20_Collection getElementCollection()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTickers_Collection fillElement()
	 *
	 * Common methods:
	 * ---------------
	 *
	 * @property-read \Bitrix\Main\ORM\Entity $entity
	 * @method void add(\Bitrix\Iblock\Elements\EO_IblockProperty20 $object)
	 * @method bool has(\Bitrix\Iblock\Elements\EO_IblockProperty20 $object)
	 * @method bool hasByPrimary($primary)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty20 getByPrimary($primary)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty20[] getAll()
	 * @method bool remove(\Bitrix\Iblock\Elements\EO_IblockProperty20 $object)
	 * @method void removeByPrimary($primary)
	 * @method array|\Bitrix\Main\ORM\Objectify\Collection|null fill($fields = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL) flag or array of field names
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty20_Collection wakeUp($data)
	 * @method \Bitrix\Main\ORM\Data\Result save($ignoreEvents = false)
	 * @method void offsetSet() ArrayAccess
	 * @method void offsetExists() ArrayAccess
	 * @method void offsetUnset() ArrayAccess
	 * @method void offsetGet() ArrayAccess
	 * @method void rewind() Iterator
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty20 current() Iterator
	 * @method mixed key() Iterator
	 * @method void next() Iterator
	 * @method bool valid() Iterator
	 * @method int count() Countable
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty20_Collection merge(?\Bitrix\Iblock\Elements\EO_IblockProperty20_Collection $collection)
	 * @method bool isEmpty()
	 * @method array collectValues(int $valuesType = \Bitrix\Main\ORM\Objectify\Values::ALL, int $fieldsMask = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL, bool $recursive = false)
	 */
	class EO_IblockProperty20_Collection implements \ArrayAccess, \Iterator, \Countable {
		/* @var \Bitrix\Iblock\Elements\IblockProperty20Table */
		static public $dataClass = '\Bitrix\Iblock\Elements\IblockProperty20Table';
	}
}
namespace Bitrix\Iblock\Elements {
	/**
	 * @method static EO_IblockProperty20_Query query()
	 * @method static EO_IblockProperty20_Result getByPrimary($primary, array $parameters = [])
	 * @method static EO_IblockProperty20_Result getById($id)
	 * @method static EO_IblockProperty20_Result getList(array $parameters = [])
	 * @method static EO_IblockProperty20_Entity getEntity()
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty20 createObject($setDefaultValues = true)
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty20_Collection createCollection()
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty20 wakeUpObject($row)
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty20_Collection wakeUpCollection($rows)
	 */
	class IblockProperty20Table extends \Bitrix\Main\ORM\Data\DataManager {}
	/**
	 * Common methods:
	 * ---------------
	 *
	 * @method EO_IblockProperty20_Result exec()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty20 fetchObject()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty20_Collection fetchCollection()
	 */
	class EO_IblockProperty20_Query extends \Bitrix\Main\ORM\Query\Query {}
	/**
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty20 fetchObject()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty20_Collection fetchCollection()
	 */
	class EO_IblockProperty20_Result extends \Bitrix\Main\ORM\Query\Result {}
	/**
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty20 createObject($setDefaultValues = true)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty20_Collection createCollection()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty20 wakeUpObject($row)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty20_Collection wakeUpCollection($rows)
	 */
	class EO_IblockProperty20_Entity extends \Bitrix\Main\ORM\Entity {}
}
/* ORMENTITYANNOTATION:Bitrix\Iblock\Elements\IblockProperty21Table */
namespace Bitrix\Iblock\Elements {
	/**
	 * EO_IblockProperty21
	 * @see \Bitrix\Iblock\Elements\IblockProperty21Table
	 *
	 * Custom methods:
	 * ---------------
	 *
	 * @method \int getId()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty21 setId(\int|\Bitrix\Main\DB\SqlExpression $id)
	 * @method bool hasId()
	 * @method bool isIdFilled()
	 * @method bool isIdChanged()
	 * @method \int getIblockElementId()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty21 setIblockElementId(\int|\Bitrix\Main\DB\SqlExpression $iblockElementId)
	 * @method bool hasIblockElementId()
	 * @method bool isIblockElementIdFilled()
	 * @method bool isIblockElementIdChanged()
	 * @method \int remindActualIblockElementId()
	 * @method \int requireIblockElementId()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty21 resetIblockElementId()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty21 unsetIblockElementId()
	 * @method \int fillIblockElementId()
	 * @method \int getIblockPropertyId()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty21 setIblockPropertyId(\int|\Bitrix\Main\DB\SqlExpression $iblockPropertyId)
	 * @method bool hasIblockPropertyId()
	 * @method bool isIblockPropertyIdFilled()
	 * @method bool isIblockPropertyIdChanged()
	 * @method \int remindActualIblockPropertyId()
	 * @method \int requireIblockPropertyId()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty21 resetIblockPropertyId()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty21 unsetIblockPropertyId()
	 * @method \int fillIblockPropertyId()
	 * @method \string getValue()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty21 setValue(\string|\Bitrix\Main\DB\SqlExpression $value)
	 * @method bool hasValue()
	 * @method bool isValueFilled()
	 * @method bool isValueChanged()
	 * @method \string remindActualValue()
	 * @method \string requireValue()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty21 resetValue()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty21 unsetValue()
	 * @method \string fillValue()
	 * @method \string getDescription()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty21 setDescription(\string|\Bitrix\Main\DB\SqlExpression $description)
	 * @method bool hasDescription()
	 * @method bool isDescriptionFilled()
	 * @method bool isDescriptionChanged()
	 * @method \string remindActualDescription()
	 * @method \string requireDescription()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty21 resetDescription()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty21 unsetDescription()
	 * @method \string fillDescription()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicatorVariants getSrcElement()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicatorVariants remindActualSrcElement()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicatorVariants requireSrcElement()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty21 setSrcElement(\Bitrix\Iblock\Elements\EO_ElementIndicatorVariants $object)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty21 resetSrcElement()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty21 unsetSrcElement()
	 * @method bool hasSrcElement()
	 * @method bool isSrcElementFilled()
	 * @method bool isSrcElementChanged()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicatorVariants fillSrcElement()
	 *
	 * Common methods:
	 * ---------------
	 *
	 * @property-read \Bitrix\Main\ORM\Entity $entity
	 * @property-read array $primary
	 * @property-read int $state @see \Bitrix\Main\ORM\Objectify\State
	 * @property-read \Bitrix\Main\Type\Dictionary $customData
	 * @property \Bitrix\Main\Authentication\Context $authContext
	 * @method mixed get($fieldName)
	 * @method mixed remindActual($fieldName)
	 * @method mixed require($fieldName)
	 * @method bool has($fieldName)
	 * @method bool isFilled($fieldName)
	 * @method bool isChanged($fieldName)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty21 set($fieldName, $value)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty21 reset($fieldName)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty21 unset($fieldName)
	 * @method void addTo($fieldName, $value)
	 * @method void removeFrom($fieldName, $value)
	 * @method void removeAll($fieldName)
	 * @method \Bitrix\Main\ORM\Data\Result delete()
	 * @method mixed fill($fields = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL) flag or array of field names
	 * @method mixed[] collectValues($valuesType = \Bitrix\Main\ORM\Objectify\Values::ALL, $fieldsMask = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL)
	 * @method \Bitrix\Main\ORM\Data\AddResult|\Bitrix\Main\ORM\Data\UpdateResult|\Bitrix\Main\ORM\Data\Result save()
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty21 wakeUp($data)
	 */
	class EO_IblockProperty21 {
		/* @var \Bitrix\Iblock\Elements\IblockProperty21Table */
		static public $dataClass = '\Bitrix\Iblock\Elements\IblockProperty21Table';
		/**
		 * @param bool|array $setDefaultValues
		 */
		public function __construct($setDefaultValues = true) {}
	}
}
namespace Bitrix\Iblock\Elements {
	/**
	 * EO_IblockProperty21_Collection
	 *
	 * Custom methods:
	 * ---------------
	 *
	 * @method \int[] getIdList()
	 * @method \int[] getIblockElementIdList()
	 * @method \int[] fillIblockElementId()
	 * @method \int[] getIblockPropertyIdList()
	 * @method \int[] fillIblockPropertyId()
	 * @method \string[] getValueList()
	 * @method \string[] fillValue()
	 * @method \string[] getDescriptionList()
	 * @method \string[] fillDescription()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicatorVariants[] getSrcElementList()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty21_Collection getSrcElementCollection()
	 * @method \Bitrix\Iblock\Elements\EO_ElementIndicatorVariants_Collection fillSrcElement()
	 *
	 * Common methods:
	 * ---------------
	 *
	 * @property-read \Bitrix\Main\ORM\Entity $entity
	 * @method void add(\Bitrix\Iblock\Elements\EO_IblockProperty21 $object)
	 * @method bool has(\Bitrix\Iblock\Elements\EO_IblockProperty21 $object)
	 * @method bool hasByPrimary($primary)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty21 getByPrimary($primary)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty21[] getAll()
	 * @method bool remove(\Bitrix\Iblock\Elements\EO_IblockProperty21 $object)
	 * @method void removeByPrimary($primary)
	 * @method array|\Bitrix\Main\ORM\Objectify\Collection|null fill($fields = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL) flag or array of field names
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty21_Collection wakeUp($data)
	 * @method \Bitrix\Main\ORM\Data\Result save($ignoreEvents = false)
	 * @method void offsetSet() ArrayAccess
	 * @method void offsetExists() ArrayAccess
	 * @method void offsetUnset() ArrayAccess
	 * @method void offsetGet() ArrayAccess
	 * @method void rewind() Iterator
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty21 current() Iterator
	 * @method mixed key() Iterator
	 * @method void next() Iterator
	 * @method bool valid() Iterator
	 * @method int count() Countable
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty21_Collection merge(?\Bitrix\Iblock\Elements\EO_IblockProperty21_Collection $collection)
	 * @method bool isEmpty()
	 * @method array collectValues(int $valuesType = \Bitrix\Main\ORM\Objectify\Values::ALL, int $fieldsMask = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL, bool $recursive = false)
	 */
	class EO_IblockProperty21_Collection implements \ArrayAccess, \Iterator, \Countable {
		/* @var \Bitrix\Iblock\Elements\IblockProperty21Table */
		static public $dataClass = '\Bitrix\Iblock\Elements\IblockProperty21Table';
	}
}
namespace Bitrix\Iblock\Elements {
	/**
	 * @method static EO_IblockProperty21_Query query()
	 * @method static EO_IblockProperty21_Result getByPrimary($primary, array $parameters = [])
	 * @method static EO_IblockProperty21_Result getById($id)
	 * @method static EO_IblockProperty21_Result getList(array $parameters = [])
	 * @method static EO_IblockProperty21_Entity getEntity()
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty21 createObject($setDefaultValues = true)
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty21_Collection createCollection()
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty21 wakeUpObject($row)
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty21_Collection wakeUpCollection($rows)
	 */
	class IblockProperty21Table extends \Bitrix\Main\ORM\Data\DataManager {}
	/**
	 * Common methods:
	 * ---------------
	 *
	 * @method EO_IblockProperty21_Result exec()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty21 fetchObject()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty21_Collection fetchCollection()
	 */
	class EO_IblockProperty21_Query extends \Bitrix\Main\ORM\Query\Query {}
	/**
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty21 fetchObject()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty21_Collection fetchCollection()
	 */
	class EO_IblockProperty21_Result extends \Bitrix\Main\ORM\Query\Result {}
	/**
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty21 createObject($setDefaultValues = true)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty21_Collection createCollection()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty21 wakeUpObject($row)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty21_Collection wakeUpCollection($rows)
	 */
	class EO_IblockProperty21_Entity extends \Bitrix\Main\ORM\Entity {}
}
/* ORMENTITYANNOTATION:Bitrix\Iblock\Elements\IblockProperty22Table */
namespace Bitrix\Iblock\Elements {
	/**
	 * EO_IblockProperty22
	 * @see \Bitrix\Iblock\Elements\IblockProperty22Table
	 *
	 * Custom methods:
	 * ---------------
	 *
	 * @method \int getIblockElementId()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty22 setIblockElementId(\int|\Bitrix\Main\DB\SqlExpression $iblockElementId)
	 * @method bool hasIblockElementId()
	 * @method bool isIblockElementIdFilled()
	 * @method bool isIblockElementIdChanged()
	 * @method \float getValue()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty22 setValue(\float|\Bitrix\Main\DB\SqlExpression $value)
	 * @method bool hasValue()
	 * @method bool isValueFilled()
	 * @method bool isValueChanged()
	 * @method \float remindActualValue()
	 * @method \float requireValue()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty22 resetValue()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty22 unsetValue()
	 * @method \float fillValue()
	 *
	 * Common methods:
	 * ---------------
	 *
	 * @property-read \Bitrix\Main\ORM\Entity $entity
	 * @property-read array $primary
	 * @property-read int $state @see \Bitrix\Main\ORM\Objectify\State
	 * @property-read \Bitrix\Main\Type\Dictionary $customData
	 * @property \Bitrix\Main\Authentication\Context $authContext
	 * @method mixed get($fieldName)
	 * @method mixed remindActual($fieldName)
	 * @method mixed require($fieldName)
	 * @method bool has($fieldName)
	 * @method bool isFilled($fieldName)
	 * @method bool isChanged($fieldName)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty22 set($fieldName, $value)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty22 reset($fieldName)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty22 unset($fieldName)
	 * @method void addTo($fieldName, $value)
	 * @method void removeFrom($fieldName, $value)
	 * @method void removeAll($fieldName)
	 * @method \Bitrix\Main\ORM\Data\Result delete()
	 * @method mixed fill($fields = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL) flag or array of field names
	 * @method mixed[] collectValues($valuesType = \Bitrix\Main\ORM\Objectify\Values::ALL, $fieldsMask = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL)
	 * @method \Bitrix\Main\ORM\Data\AddResult|\Bitrix\Main\ORM\Data\UpdateResult|\Bitrix\Main\ORM\Data\Result save()
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty22 wakeUp($data)
	 */
	class EO_IblockProperty22 {
		/* @var \Bitrix\Iblock\Elements\IblockProperty22Table */
		static public $dataClass = '\Bitrix\Iblock\Elements\IblockProperty22Table';
		/**
		 * @param bool|array $setDefaultValues
		 */
		public function __construct($setDefaultValues = true) {}
	}
}
namespace Bitrix\Iblock\Elements {
	/**
	 * EO_IblockProperty22_Collection
	 *
	 * Custom methods:
	 * ---------------
	 *
	 * @method \int[] getIblockElementIdList()
	 * @method \float[] getValueList()
	 * @method \float[] fillValue()
	 *
	 * Common methods:
	 * ---------------
	 *
	 * @property-read \Bitrix\Main\ORM\Entity $entity
	 * @method void add(\Bitrix\Iblock\Elements\EO_IblockProperty22 $object)
	 * @method bool has(\Bitrix\Iblock\Elements\EO_IblockProperty22 $object)
	 * @method bool hasByPrimary($primary)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty22 getByPrimary($primary)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty22[] getAll()
	 * @method bool remove(\Bitrix\Iblock\Elements\EO_IblockProperty22 $object)
	 * @method void removeByPrimary($primary)
	 * @method array|\Bitrix\Main\ORM\Objectify\Collection|null fill($fields = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL) flag or array of field names
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty22_Collection wakeUp($data)
	 * @method \Bitrix\Main\ORM\Data\Result save($ignoreEvents = false)
	 * @method void offsetSet() ArrayAccess
	 * @method void offsetExists() ArrayAccess
	 * @method void offsetUnset() ArrayAccess
	 * @method void offsetGet() ArrayAccess
	 * @method void rewind() Iterator
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty22 current() Iterator
	 * @method mixed key() Iterator
	 * @method void next() Iterator
	 * @method bool valid() Iterator
	 * @method int count() Countable
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty22_Collection merge(?\Bitrix\Iblock\Elements\EO_IblockProperty22_Collection $collection)
	 * @method bool isEmpty()
	 * @method array collectValues(int $valuesType = \Bitrix\Main\ORM\Objectify\Values::ALL, int $fieldsMask = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL, bool $recursive = false)
	 */
	class EO_IblockProperty22_Collection implements \ArrayAccess, \Iterator, \Countable {
		/* @var \Bitrix\Iblock\Elements\IblockProperty22Table */
		static public $dataClass = '\Bitrix\Iblock\Elements\IblockProperty22Table';
	}
}
namespace Bitrix\Iblock\Elements {
	/**
	 * @method static EO_IblockProperty22_Query query()
	 * @method static EO_IblockProperty22_Result getByPrimary($primary, array $parameters = [])
	 * @method static EO_IblockProperty22_Result getById($id)
	 * @method static EO_IblockProperty22_Result getList(array $parameters = [])
	 * @method static EO_IblockProperty22_Entity getEntity()
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty22 createObject($setDefaultValues = true)
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty22_Collection createCollection()
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty22 wakeUpObject($row)
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty22_Collection wakeUpCollection($rows)
	 */
	class IblockProperty22Table extends \Bitrix\Main\ORM\Data\DataManager {}
	/**
	 * Common methods:
	 * ---------------
	 *
	 * @method EO_IblockProperty22_Result exec()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty22 fetchObject()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty22_Collection fetchCollection()
	 */
	class EO_IblockProperty22_Query extends \Bitrix\Main\ORM\Query\Query {}
	/**
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty22 fetchObject()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty22_Collection fetchCollection()
	 */
	class EO_IblockProperty22_Result extends \Bitrix\Main\ORM\Query\Result {}
	/**
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty22 createObject($setDefaultValues = true)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty22_Collection createCollection()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty22 wakeUpObject($row)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty22_Collection wakeUpCollection($rows)
	 */
	class EO_IblockProperty22_Entity extends \Bitrix\Main\ORM\Entity {}
}
/* ORMENTITYANNOTATION:Bitrix\Iblock\Elements\IblockProperty23Table */
namespace Bitrix\Iblock\Elements {
	/**
	 * EO_IblockProperty23
	 * @see \Bitrix\Iblock\Elements\IblockProperty23Table
	 *
	 * Custom methods:
	 * ---------------
	 *
	 * @method \int getIblockElementId()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty23 setIblockElementId(\int|\Bitrix\Main\DB\SqlExpression $iblockElementId)
	 * @method bool hasIblockElementId()
	 * @method bool isIblockElementIdFilled()
	 * @method bool isIblockElementIdChanged()
	 * @method \string getValue()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty23 setValue(\string|\Bitrix\Main\DB\SqlExpression $value)
	 * @method bool hasValue()
	 * @method bool isValueFilled()
	 * @method bool isValueChanged()
	 * @method \string remindActualValue()
	 * @method \string requireValue()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty23 resetValue()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty23 unsetValue()
	 * @method \string fillValue()
	 *
	 * Common methods:
	 * ---------------
	 *
	 * @property-read \Bitrix\Main\ORM\Entity $entity
	 * @property-read array $primary
	 * @property-read int $state @see \Bitrix\Main\ORM\Objectify\State
	 * @property-read \Bitrix\Main\Type\Dictionary $customData
	 * @property \Bitrix\Main\Authentication\Context $authContext
	 * @method mixed get($fieldName)
	 * @method mixed remindActual($fieldName)
	 * @method mixed require($fieldName)
	 * @method bool has($fieldName)
	 * @method bool isFilled($fieldName)
	 * @method bool isChanged($fieldName)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty23 set($fieldName, $value)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty23 reset($fieldName)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty23 unset($fieldName)
	 * @method void addTo($fieldName, $value)
	 * @method void removeFrom($fieldName, $value)
	 * @method void removeAll($fieldName)
	 * @method \Bitrix\Main\ORM\Data\Result delete()
	 * @method mixed fill($fields = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL) flag or array of field names
	 * @method mixed[] collectValues($valuesType = \Bitrix\Main\ORM\Objectify\Values::ALL, $fieldsMask = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL)
	 * @method \Bitrix\Main\ORM\Data\AddResult|\Bitrix\Main\ORM\Data\UpdateResult|\Bitrix\Main\ORM\Data\Result save()
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty23 wakeUp($data)
	 */
	class EO_IblockProperty23 {
		/* @var \Bitrix\Iblock\Elements\IblockProperty23Table */
		static public $dataClass = '\Bitrix\Iblock\Elements\IblockProperty23Table';
		/**
		 * @param bool|array $setDefaultValues
		 */
		public function __construct($setDefaultValues = true) {}
	}
}
namespace Bitrix\Iblock\Elements {
	/**
	 * EO_IblockProperty23_Collection
	 *
	 * Custom methods:
	 * ---------------
	 *
	 * @method \int[] getIblockElementIdList()
	 * @method \string[] getValueList()
	 * @method \string[] fillValue()
	 *
	 * Common methods:
	 * ---------------
	 *
	 * @property-read \Bitrix\Main\ORM\Entity $entity
	 * @method void add(\Bitrix\Iblock\Elements\EO_IblockProperty23 $object)
	 * @method bool has(\Bitrix\Iblock\Elements\EO_IblockProperty23 $object)
	 * @method bool hasByPrimary($primary)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty23 getByPrimary($primary)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty23[] getAll()
	 * @method bool remove(\Bitrix\Iblock\Elements\EO_IblockProperty23 $object)
	 * @method void removeByPrimary($primary)
	 * @method array|\Bitrix\Main\ORM\Objectify\Collection|null fill($fields = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL) flag or array of field names
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty23_Collection wakeUp($data)
	 * @method \Bitrix\Main\ORM\Data\Result save($ignoreEvents = false)
	 * @method void offsetSet() ArrayAccess
	 * @method void offsetExists() ArrayAccess
	 * @method void offsetUnset() ArrayAccess
	 * @method void offsetGet() ArrayAccess
	 * @method void rewind() Iterator
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty23 current() Iterator
	 * @method mixed key() Iterator
	 * @method void next() Iterator
	 * @method bool valid() Iterator
	 * @method int count() Countable
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty23_Collection merge(?\Bitrix\Iblock\Elements\EO_IblockProperty23_Collection $collection)
	 * @method bool isEmpty()
	 * @method array collectValues(int $valuesType = \Bitrix\Main\ORM\Objectify\Values::ALL, int $fieldsMask = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL, bool $recursive = false)
	 */
	class EO_IblockProperty23_Collection implements \ArrayAccess, \Iterator, \Countable {
		/* @var \Bitrix\Iblock\Elements\IblockProperty23Table */
		static public $dataClass = '\Bitrix\Iblock\Elements\IblockProperty23Table';
	}
}
namespace Bitrix\Iblock\Elements {
	/**
	 * @method static EO_IblockProperty23_Query query()
	 * @method static EO_IblockProperty23_Result getByPrimary($primary, array $parameters = [])
	 * @method static EO_IblockProperty23_Result getById($id)
	 * @method static EO_IblockProperty23_Result getList(array $parameters = [])
	 * @method static EO_IblockProperty23_Entity getEntity()
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty23 createObject($setDefaultValues = true)
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty23_Collection createCollection()
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty23 wakeUpObject($row)
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty23_Collection wakeUpCollection($rows)
	 */
	class IblockProperty23Table extends \Bitrix\Main\ORM\Data\DataManager {}
	/**
	 * Common methods:
	 * ---------------
	 *
	 * @method EO_IblockProperty23_Result exec()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty23 fetchObject()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty23_Collection fetchCollection()
	 */
	class EO_IblockProperty23_Query extends \Bitrix\Main\ORM\Query\Query {}
	/**
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty23 fetchObject()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty23_Collection fetchCollection()
	 */
	class EO_IblockProperty23_Result extends \Bitrix\Main\ORM\Query\Result {}
	/**
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty23 createObject($setDefaultValues = true)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty23_Collection createCollection()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty23 wakeUpObject($row)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty23_Collection wakeUpCollection($rows)
	 */
	class EO_IblockProperty23_Entity extends \Bitrix\Main\ORM\Entity {}
}
/* ORMENTITYANNOTATION:Bitrix\Iblock\Elements\ElementProductsTable */
namespace Bitrix\Iblock\Elements {
	/**
	 * EO_ElementProducts
	 * @see \Bitrix\Iblock\Elements\ElementProductsTable
	 *
	 * Custom methods:
	 * ---------------
	 *
	 * @method \int getId()
	 * @method \Bitrix\Iblock\Elements\EO_ElementProducts setId(\int|\Bitrix\Main\DB\SqlExpression $id)
	 * @method bool hasId()
	 * @method bool isIdFilled()
	 * @method bool isIdChanged()
	 * @method \Bitrix\Main\Type\DateTime getTimestampX()
	 * @method \Bitrix\Iblock\Elements\EO_ElementProducts setTimestampX(\Bitrix\Main\Type\DateTime|\Bitrix\Main\DB\SqlExpression $timestampX)
	 * @method bool hasTimestampX()
	 * @method bool isTimestampXFilled()
	 * @method bool isTimestampXChanged()
	 * @method \Bitrix\Main\Type\DateTime remindActualTimestampX()
	 * @method \Bitrix\Main\Type\DateTime requireTimestampX()
	 * @method \Bitrix\Iblock\Elements\EO_ElementProducts resetTimestampX()
	 * @method \Bitrix\Iblock\Elements\EO_ElementProducts unsetTimestampX()
	 * @method \Bitrix\Main\Type\DateTime fillTimestampX()
	 * @method \int getModifiedBy()
	 * @method \Bitrix\Iblock\Elements\EO_ElementProducts setModifiedBy(\int|\Bitrix\Main\DB\SqlExpression $modifiedBy)
	 * @method bool hasModifiedBy()
	 * @method bool isModifiedByFilled()
	 * @method bool isModifiedByChanged()
	 * @method \int remindActualModifiedBy()
	 * @method \int requireModifiedBy()
	 * @method \Bitrix\Iblock\Elements\EO_ElementProducts resetModifiedBy()
	 * @method \Bitrix\Iblock\Elements\EO_ElementProducts unsetModifiedBy()
	 * @method \int fillModifiedBy()
	 * @method \Bitrix\Main\Type\DateTime getDateCreate()
	 * @method \Bitrix\Iblock\Elements\EO_ElementProducts setDateCreate(\Bitrix\Main\Type\DateTime|\Bitrix\Main\DB\SqlExpression $dateCreate)
	 * @method bool hasDateCreate()
	 * @method bool isDateCreateFilled()
	 * @method bool isDateCreateChanged()
	 * @method \Bitrix\Main\Type\DateTime remindActualDateCreate()
	 * @method \Bitrix\Main\Type\DateTime requireDateCreate()
	 * @method \Bitrix\Iblock\Elements\EO_ElementProducts resetDateCreate()
	 * @method \Bitrix\Iblock\Elements\EO_ElementProducts unsetDateCreate()
	 * @method \Bitrix\Main\Type\DateTime fillDateCreate()
	 * @method \int getCreatedBy()
	 * @method \Bitrix\Iblock\Elements\EO_ElementProducts setCreatedBy(\int|\Bitrix\Main\DB\SqlExpression $createdBy)
	 * @method bool hasCreatedBy()
	 * @method bool isCreatedByFilled()
	 * @method bool isCreatedByChanged()
	 * @method \int remindActualCreatedBy()
	 * @method \int requireCreatedBy()
	 * @method \Bitrix\Iblock\Elements\EO_ElementProducts resetCreatedBy()
	 * @method \Bitrix\Iblock\Elements\EO_ElementProducts unsetCreatedBy()
	 * @method \int fillCreatedBy()
	 * @method \int getIblockId()
	 * @method \Bitrix\Iblock\Elements\EO_ElementProducts setIblockId(\int|\Bitrix\Main\DB\SqlExpression $iblockId)
	 * @method bool hasIblockId()
	 * @method bool isIblockIdFilled()
	 * @method bool isIblockIdChanged()
	 * @method \int remindActualIblockId()
	 * @method \int requireIblockId()
	 * @method \Bitrix\Iblock\Elements\EO_ElementProducts resetIblockId()
	 * @method \Bitrix\Iblock\Elements\EO_ElementProducts unsetIblockId()
	 * @method \int fillIblockId()
	 * @method \int getIblockSectionId()
	 * @method \Bitrix\Iblock\Elements\EO_ElementProducts setIblockSectionId(\int|\Bitrix\Main\DB\SqlExpression $iblockSectionId)
	 * @method bool hasIblockSectionId()
	 * @method bool isIblockSectionIdFilled()
	 * @method bool isIblockSectionIdChanged()
	 * @method \int remindActualIblockSectionId()
	 * @method \int requireIblockSectionId()
	 * @method \Bitrix\Iblock\Elements\EO_ElementProducts resetIblockSectionId()
	 * @method \Bitrix\Iblock\Elements\EO_ElementProducts unsetIblockSectionId()
	 * @method \int fillIblockSectionId()
	 * @method \boolean getActive()
	 * @method \Bitrix\Iblock\Elements\EO_ElementProducts setActive(\boolean|\Bitrix\Main\DB\SqlExpression $active)
	 * @method bool hasActive()
	 * @method bool isActiveFilled()
	 * @method bool isActiveChanged()
	 * @method \boolean remindActualActive()
	 * @method \boolean requireActive()
	 * @method \Bitrix\Iblock\Elements\EO_ElementProducts resetActive()
	 * @method \Bitrix\Iblock\Elements\EO_ElementProducts unsetActive()
	 * @method \boolean fillActive()
	 * @method \Bitrix\Main\Type\DateTime getActiveFrom()
	 * @method \Bitrix\Iblock\Elements\EO_ElementProducts setActiveFrom(\Bitrix\Main\Type\DateTime|\Bitrix\Main\DB\SqlExpression $activeFrom)
	 * @method bool hasActiveFrom()
	 * @method bool isActiveFromFilled()
	 * @method bool isActiveFromChanged()
	 * @method \Bitrix\Main\Type\DateTime remindActualActiveFrom()
	 * @method \Bitrix\Main\Type\DateTime requireActiveFrom()
	 * @method \Bitrix\Iblock\Elements\EO_ElementProducts resetActiveFrom()
	 * @method \Bitrix\Iblock\Elements\EO_ElementProducts unsetActiveFrom()
	 * @method \Bitrix\Main\Type\DateTime fillActiveFrom()
	 * @method \Bitrix\Main\Type\DateTime getActiveTo()
	 * @method \Bitrix\Iblock\Elements\EO_ElementProducts setActiveTo(\Bitrix\Main\Type\DateTime|\Bitrix\Main\DB\SqlExpression $activeTo)
	 * @method bool hasActiveTo()
	 * @method bool isActiveToFilled()
	 * @method bool isActiveToChanged()
	 * @method \Bitrix\Main\Type\DateTime remindActualActiveTo()
	 * @method \Bitrix\Main\Type\DateTime requireActiveTo()
	 * @method \Bitrix\Iblock\Elements\EO_ElementProducts resetActiveTo()
	 * @method \Bitrix\Iblock\Elements\EO_ElementProducts unsetActiveTo()
	 * @method \Bitrix\Main\Type\DateTime fillActiveTo()
	 * @method \int getSort()
	 * @method \Bitrix\Iblock\Elements\EO_ElementProducts setSort(\int|\Bitrix\Main\DB\SqlExpression $sort)
	 * @method bool hasSort()
	 * @method bool isSortFilled()
	 * @method bool isSortChanged()
	 * @method \int remindActualSort()
	 * @method \int requireSort()
	 * @method \Bitrix\Iblock\Elements\EO_ElementProducts resetSort()
	 * @method \Bitrix\Iblock\Elements\EO_ElementProducts unsetSort()
	 * @method \int fillSort()
	 * @method \string getName()
	 * @method \Bitrix\Iblock\Elements\EO_ElementProducts setName(\string|\Bitrix\Main\DB\SqlExpression $name)
	 * @method bool hasName()
	 * @method bool isNameFilled()
	 * @method bool isNameChanged()
	 * @method \string remindActualName()
	 * @method \string requireName()
	 * @method \Bitrix\Iblock\Elements\EO_ElementProducts resetName()
	 * @method \Bitrix\Iblock\Elements\EO_ElementProducts unsetName()
	 * @method \string fillName()
	 * @method \int getPreviewPicture()
	 * @method \Bitrix\Iblock\Elements\EO_ElementProducts setPreviewPicture(\int|\Bitrix\Main\DB\SqlExpression $previewPicture)
	 * @method bool hasPreviewPicture()
	 * @method bool isPreviewPictureFilled()
	 * @method bool isPreviewPictureChanged()
	 * @method \int remindActualPreviewPicture()
	 * @method \int requirePreviewPicture()
	 * @method \Bitrix\Iblock\Elements\EO_ElementProducts resetPreviewPicture()
	 * @method \Bitrix\Iblock\Elements\EO_ElementProducts unsetPreviewPicture()
	 * @method \int fillPreviewPicture()
	 * @method \string getPreviewText()
	 * @method \Bitrix\Iblock\Elements\EO_ElementProducts setPreviewText(\string|\Bitrix\Main\DB\SqlExpression $previewText)
	 * @method bool hasPreviewText()
	 * @method bool isPreviewTextFilled()
	 * @method bool isPreviewTextChanged()
	 * @method \string remindActualPreviewText()
	 * @method \string requirePreviewText()
	 * @method \Bitrix\Iblock\Elements\EO_ElementProducts resetPreviewText()
	 * @method \Bitrix\Iblock\Elements\EO_ElementProducts unsetPreviewText()
	 * @method \string fillPreviewText()
	 * @method \string getPreviewTextType()
	 * @method \Bitrix\Iblock\Elements\EO_ElementProducts setPreviewTextType(\string|\Bitrix\Main\DB\SqlExpression $previewTextType)
	 * @method bool hasPreviewTextType()
	 * @method bool isPreviewTextTypeFilled()
	 * @method bool isPreviewTextTypeChanged()
	 * @method \string remindActualPreviewTextType()
	 * @method \string requirePreviewTextType()
	 * @method \Bitrix\Iblock\Elements\EO_ElementProducts resetPreviewTextType()
	 * @method \Bitrix\Iblock\Elements\EO_ElementProducts unsetPreviewTextType()
	 * @method \string fillPreviewTextType()
	 * @method \int getDetailPicture()
	 * @method \Bitrix\Iblock\Elements\EO_ElementProducts setDetailPicture(\int|\Bitrix\Main\DB\SqlExpression $detailPicture)
	 * @method bool hasDetailPicture()
	 * @method bool isDetailPictureFilled()
	 * @method bool isDetailPictureChanged()
	 * @method \int remindActualDetailPicture()
	 * @method \int requireDetailPicture()
	 * @method \Bitrix\Iblock\Elements\EO_ElementProducts resetDetailPicture()
	 * @method \Bitrix\Iblock\Elements\EO_ElementProducts unsetDetailPicture()
	 * @method \int fillDetailPicture()
	 * @method \string getDetailText()
	 * @method \Bitrix\Iblock\Elements\EO_ElementProducts setDetailText(\string|\Bitrix\Main\DB\SqlExpression $detailText)
	 * @method bool hasDetailText()
	 * @method bool isDetailTextFilled()
	 * @method bool isDetailTextChanged()
	 * @method \string remindActualDetailText()
	 * @method \string requireDetailText()
	 * @method \Bitrix\Iblock\Elements\EO_ElementProducts resetDetailText()
	 * @method \Bitrix\Iblock\Elements\EO_ElementProducts unsetDetailText()
	 * @method \string fillDetailText()
	 * @method \string getDetailTextType()
	 * @method \Bitrix\Iblock\Elements\EO_ElementProducts setDetailTextType(\string|\Bitrix\Main\DB\SqlExpression $detailTextType)
	 * @method bool hasDetailTextType()
	 * @method bool isDetailTextTypeFilled()
	 * @method bool isDetailTextTypeChanged()
	 * @method \string remindActualDetailTextType()
	 * @method \string requireDetailTextType()
	 * @method \Bitrix\Iblock\Elements\EO_ElementProducts resetDetailTextType()
	 * @method \Bitrix\Iblock\Elements\EO_ElementProducts unsetDetailTextType()
	 * @method \string fillDetailTextType()
	 * @method \string getSearchableContent()
	 * @method \Bitrix\Iblock\Elements\EO_ElementProducts setSearchableContent(\string|\Bitrix\Main\DB\SqlExpression $searchableContent)
	 * @method bool hasSearchableContent()
	 * @method bool isSearchableContentFilled()
	 * @method bool isSearchableContentChanged()
	 * @method \string remindActualSearchableContent()
	 * @method \string requireSearchableContent()
	 * @method \Bitrix\Iblock\Elements\EO_ElementProducts resetSearchableContent()
	 * @method \Bitrix\Iblock\Elements\EO_ElementProducts unsetSearchableContent()
	 * @method \string fillSearchableContent()
	 * @method \int getWfStatusId()
	 * @method \Bitrix\Iblock\Elements\EO_ElementProducts setWfStatusId(\int|\Bitrix\Main\DB\SqlExpression $wfStatusId)
	 * @method bool hasWfStatusId()
	 * @method bool isWfStatusIdFilled()
	 * @method bool isWfStatusIdChanged()
	 * @method \int remindActualWfStatusId()
	 * @method \int requireWfStatusId()
	 * @method \Bitrix\Iblock\Elements\EO_ElementProducts resetWfStatusId()
	 * @method \Bitrix\Iblock\Elements\EO_ElementProducts unsetWfStatusId()
	 * @method \int fillWfStatusId()
	 * @method \int getWfParentElementId()
	 * @method \Bitrix\Iblock\Elements\EO_ElementProducts setWfParentElementId(\int|\Bitrix\Main\DB\SqlExpression $wfParentElementId)
	 * @method bool hasWfParentElementId()
	 * @method bool isWfParentElementIdFilled()
	 * @method bool isWfParentElementIdChanged()
	 * @method \int remindActualWfParentElementId()
	 * @method \int requireWfParentElementId()
	 * @method \Bitrix\Iblock\Elements\EO_ElementProducts resetWfParentElementId()
	 * @method \Bitrix\Iblock\Elements\EO_ElementProducts unsetWfParentElementId()
	 * @method \int fillWfParentElementId()
	 * @method \string getWfNew()
	 * @method \Bitrix\Iblock\Elements\EO_ElementProducts setWfNew(\string|\Bitrix\Main\DB\SqlExpression $wfNew)
	 * @method bool hasWfNew()
	 * @method bool isWfNewFilled()
	 * @method bool isWfNewChanged()
	 * @method \string remindActualWfNew()
	 * @method \string requireWfNew()
	 * @method \Bitrix\Iblock\Elements\EO_ElementProducts resetWfNew()
	 * @method \Bitrix\Iblock\Elements\EO_ElementProducts unsetWfNew()
	 * @method \string fillWfNew()
	 * @method \int getWfLockedBy()
	 * @method \Bitrix\Iblock\Elements\EO_ElementProducts setWfLockedBy(\int|\Bitrix\Main\DB\SqlExpression $wfLockedBy)
	 * @method bool hasWfLockedBy()
	 * @method bool isWfLockedByFilled()
	 * @method bool isWfLockedByChanged()
	 * @method \int remindActualWfLockedBy()
	 * @method \int requireWfLockedBy()
	 * @method \Bitrix\Iblock\Elements\EO_ElementProducts resetWfLockedBy()
	 * @method \Bitrix\Iblock\Elements\EO_ElementProducts unsetWfLockedBy()
	 * @method \int fillWfLockedBy()
	 * @method \Bitrix\Main\Type\DateTime getWfDateLock()
	 * @method \Bitrix\Iblock\Elements\EO_ElementProducts setWfDateLock(\Bitrix\Main\Type\DateTime|\Bitrix\Main\DB\SqlExpression $wfDateLock)
	 * @method bool hasWfDateLock()
	 * @method bool isWfDateLockFilled()
	 * @method bool isWfDateLockChanged()
	 * @method \Bitrix\Main\Type\DateTime remindActualWfDateLock()
	 * @method \Bitrix\Main\Type\DateTime requireWfDateLock()
	 * @method \Bitrix\Iblock\Elements\EO_ElementProducts resetWfDateLock()
	 * @method \Bitrix\Iblock\Elements\EO_ElementProducts unsetWfDateLock()
	 * @method \Bitrix\Main\Type\DateTime fillWfDateLock()
	 * @method \string getWfComments()
	 * @method \Bitrix\Iblock\Elements\EO_ElementProducts setWfComments(\string|\Bitrix\Main\DB\SqlExpression $wfComments)
	 * @method bool hasWfComments()
	 * @method bool isWfCommentsFilled()
	 * @method bool isWfCommentsChanged()
	 * @method \string remindActualWfComments()
	 * @method \string requireWfComments()
	 * @method \Bitrix\Iblock\Elements\EO_ElementProducts resetWfComments()
	 * @method \Bitrix\Iblock\Elements\EO_ElementProducts unsetWfComments()
	 * @method \string fillWfComments()
	 * @method \boolean getInSections()
	 * @method \Bitrix\Iblock\Elements\EO_ElementProducts setInSections(\boolean|\Bitrix\Main\DB\SqlExpression $inSections)
	 * @method bool hasInSections()
	 * @method bool isInSectionsFilled()
	 * @method bool isInSectionsChanged()
	 * @method \boolean remindActualInSections()
	 * @method \boolean requireInSections()
	 * @method \Bitrix\Iblock\Elements\EO_ElementProducts resetInSections()
	 * @method \Bitrix\Iblock\Elements\EO_ElementProducts unsetInSections()
	 * @method \boolean fillInSections()
	 * @method \string getXmlId()
	 * @method \Bitrix\Iblock\Elements\EO_ElementProducts setXmlId(\string|\Bitrix\Main\DB\SqlExpression $xmlId)
	 * @method bool hasXmlId()
	 * @method bool isXmlIdFilled()
	 * @method bool isXmlIdChanged()
	 * @method \string remindActualXmlId()
	 * @method \string requireXmlId()
	 * @method \Bitrix\Iblock\Elements\EO_ElementProducts resetXmlId()
	 * @method \Bitrix\Iblock\Elements\EO_ElementProducts unsetXmlId()
	 * @method \string fillXmlId()
	 * @method \string getCode()
	 * @method \Bitrix\Iblock\Elements\EO_ElementProducts setCode(\string|\Bitrix\Main\DB\SqlExpression $code)
	 * @method bool hasCode()
	 * @method bool isCodeFilled()
	 * @method bool isCodeChanged()
	 * @method \string remindActualCode()
	 * @method \string requireCode()
	 * @method \Bitrix\Iblock\Elements\EO_ElementProducts resetCode()
	 * @method \Bitrix\Iblock\Elements\EO_ElementProducts unsetCode()
	 * @method \string fillCode()
	 * @method \string getTags()
	 * @method \Bitrix\Iblock\Elements\EO_ElementProducts setTags(\string|\Bitrix\Main\DB\SqlExpression $tags)
	 * @method bool hasTags()
	 * @method bool isTagsFilled()
	 * @method bool isTagsChanged()
	 * @method \string remindActualTags()
	 * @method \string requireTags()
	 * @method \Bitrix\Iblock\Elements\EO_ElementProducts resetTags()
	 * @method \Bitrix\Iblock\Elements\EO_ElementProducts unsetTags()
	 * @method \string fillTags()
	 * @method \string getTmpId()
	 * @method \Bitrix\Iblock\Elements\EO_ElementProducts setTmpId(\string|\Bitrix\Main\DB\SqlExpression $tmpId)
	 * @method bool hasTmpId()
	 * @method bool isTmpIdFilled()
	 * @method bool isTmpIdChanged()
	 * @method \string remindActualTmpId()
	 * @method \string requireTmpId()
	 * @method \Bitrix\Iblock\Elements\EO_ElementProducts resetTmpId()
	 * @method \Bitrix\Iblock\Elements\EO_ElementProducts unsetTmpId()
	 * @method \string fillTmpId()
	 * @method \int getShowCounter()
	 * @method \Bitrix\Iblock\Elements\EO_ElementProducts setShowCounter(\int|\Bitrix\Main\DB\SqlExpression $showCounter)
	 * @method bool hasShowCounter()
	 * @method bool isShowCounterFilled()
	 * @method bool isShowCounterChanged()
	 * @method \int remindActualShowCounter()
	 * @method \int requireShowCounter()
	 * @method \Bitrix\Iblock\Elements\EO_ElementProducts resetShowCounter()
	 * @method \Bitrix\Iblock\Elements\EO_ElementProducts unsetShowCounter()
	 * @method \int fillShowCounter()
	 * @method \Bitrix\Main\Type\DateTime getShowCounterStart()
	 * @method \Bitrix\Iblock\Elements\EO_ElementProducts setShowCounterStart(\Bitrix\Main\Type\DateTime|\Bitrix\Main\DB\SqlExpression $showCounterStart)
	 * @method bool hasShowCounterStart()
	 * @method bool isShowCounterStartFilled()
	 * @method bool isShowCounterStartChanged()
	 * @method \Bitrix\Main\Type\DateTime remindActualShowCounterStart()
	 * @method \Bitrix\Main\Type\DateTime requireShowCounterStart()
	 * @method \Bitrix\Iblock\Elements\EO_ElementProducts resetShowCounterStart()
	 * @method \Bitrix\Iblock\Elements\EO_ElementProducts unsetShowCounterStart()
	 * @method \Bitrix\Main\Type\DateTime fillShowCounterStart()
	 * @method \Bitrix\Iblock\Iblock getIblock()
	 * @method \Bitrix\Iblock\Iblock remindActualIblock()
	 * @method \Bitrix\Iblock\Iblock requireIblock()
	 * @method \Bitrix\Iblock\Elements\EO_ElementProducts setIblock(\Bitrix\Iblock\Iblock $object)
	 * @method \Bitrix\Iblock\Elements\EO_ElementProducts resetIblock()
	 * @method \Bitrix\Iblock\Elements\EO_ElementProducts unsetIblock()
	 * @method bool hasIblock()
	 * @method bool isIblockFilled()
	 * @method bool isIblockChanged()
	 * @method \Bitrix\Iblock\Iblock fillIblock()
	 * @method \Bitrix\Iblock\EO_Element getWfParentElement()
	 * @method \Bitrix\Iblock\EO_Element remindActualWfParentElement()
	 * @method \Bitrix\Iblock\EO_Element requireWfParentElement()
	 * @method \Bitrix\Iblock\Elements\EO_ElementProducts setWfParentElement(\Bitrix\Iblock\EO_Element $object)
	 * @method \Bitrix\Iblock\Elements\EO_ElementProducts resetWfParentElement()
	 * @method \Bitrix\Iblock\Elements\EO_ElementProducts unsetWfParentElement()
	 * @method bool hasWfParentElement()
	 * @method bool isWfParentElementFilled()
	 * @method bool isWfParentElementChanged()
	 * @method \Bitrix\Iblock\EO_Element fillWfParentElement()
	 * @method \Bitrix\Iblock\EO_Section getIblockSection()
	 * @method \Bitrix\Iblock\EO_Section remindActualIblockSection()
	 * @method \Bitrix\Iblock\EO_Section requireIblockSection()
	 * @method \Bitrix\Iblock\Elements\EO_ElementProducts setIblockSection(\Bitrix\Iblock\EO_Section $object)
	 * @method \Bitrix\Iblock\Elements\EO_ElementProducts resetIblockSection()
	 * @method \Bitrix\Iblock\Elements\EO_ElementProducts unsetIblockSection()
	 * @method bool hasIblockSection()
	 * @method bool isIblockSectionFilled()
	 * @method bool isIblockSectionChanged()
	 * @method \Bitrix\Iblock\EO_Section fillIblockSection()
	 * @method \Bitrix\Main\EO_User getModifiedByUser()
	 * @method \Bitrix\Main\EO_User remindActualModifiedByUser()
	 * @method \Bitrix\Main\EO_User requireModifiedByUser()
	 * @method \Bitrix\Iblock\Elements\EO_ElementProducts setModifiedByUser(\Bitrix\Main\EO_User $object)
	 * @method \Bitrix\Iblock\Elements\EO_ElementProducts resetModifiedByUser()
	 * @method \Bitrix\Iblock\Elements\EO_ElementProducts unsetModifiedByUser()
	 * @method bool hasModifiedByUser()
	 * @method bool isModifiedByUserFilled()
	 * @method bool isModifiedByUserChanged()
	 * @method \Bitrix\Main\EO_User fillModifiedByUser()
	 * @method \Bitrix\Main\EO_User getCreatedByUser()
	 * @method \Bitrix\Main\EO_User remindActualCreatedByUser()
	 * @method \Bitrix\Main\EO_User requireCreatedByUser()
	 * @method \Bitrix\Iblock\Elements\EO_ElementProducts setCreatedByUser(\Bitrix\Main\EO_User $object)
	 * @method \Bitrix\Iblock\Elements\EO_ElementProducts resetCreatedByUser()
	 * @method \Bitrix\Iblock\Elements\EO_ElementProducts unsetCreatedByUser()
	 * @method bool hasCreatedByUser()
	 * @method bool isCreatedByUserFilled()
	 * @method bool isCreatedByUserChanged()
	 * @method \Bitrix\Main\EO_User fillCreatedByUser()
	 * @method \Bitrix\Main\EO_User getWfLockedByUser()
	 * @method \Bitrix\Main\EO_User remindActualWfLockedByUser()
	 * @method \Bitrix\Main\EO_User requireWfLockedByUser()
	 * @method \Bitrix\Iblock\Elements\EO_ElementProducts setWfLockedByUser(\Bitrix\Main\EO_User $object)
	 * @method \Bitrix\Iblock\Elements\EO_ElementProducts resetWfLockedByUser()
	 * @method \Bitrix\Iblock\Elements\EO_ElementProducts unsetWfLockedByUser()
	 * @method bool hasWfLockedByUser()
	 * @method bool isWfLockedByUserFilled()
	 * @method bool isWfLockedByUserChanged()
	 * @method \Bitrix\Main\EO_User fillWfLockedByUser()
	 * @method \Bitrix\Iblock\EO_Section_Collection getSections()
	 * @method \Bitrix\Iblock\EO_Section_Collection requireSections()
	 * @method \Bitrix\Iblock\EO_Section_Collection fillSections()
	 * @method bool hasSections()
	 * @method bool isSectionsFilled()
	 * @method bool isSectionsChanged()
	 * @method void addToSections(\Bitrix\Iblock\EO_Section $section)
	 * @method void removeFromSections(\Bitrix\Iblock\EO_Section $section)
	 * @method void removeAllSections()
	 * @method \Bitrix\Iblock\Elements\EO_ElementProducts resetSections()
	 * @method \Bitrix\Iblock\Elements\EO_ElementProducts unsetSections()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty24 getUrl()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty24 remindActualUrl()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty24 requireUrl()
	 * @method \Bitrix\Iblock\Elements\EO_ElementProducts setUrl(\Bitrix\Iblock\Elements\EO_IblockProperty24|\Bitrix\Iblock\ORM\PropertyValue|\string $object)
	 * @method \Bitrix\Iblock\Elements\EO_ElementProducts resetUrl()
	 * @method \Bitrix\Iblock\Elements\EO_ElementProducts unsetUrl()
	 * @method bool hasUrl()
	 * @method bool isUrlFilled()
	 * @method bool isUrlChanged()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty24 fillUrl()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty25 getPrice()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty25 remindActualPrice()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty25 requirePrice()
	 * @method \Bitrix\Iblock\Elements\EO_ElementProducts setPrice(\Bitrix\Iblock\Elements\EO_IblockProperty25|\Bitrix\Iblock\ORM\PropertyValue|\float $object)
	 * @method \Bitrix\Iblock\Elements\EO_ElementProducts resetPrice()
	 * @method \Bitrix\Iblock\Elements\EO_ElementProducts unsetPrice()
	 * @method bool hasPrice()
	 * @method bool isPriceFilled()
	 * @method bool isPriceChanged()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty25 fillPrice()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty26 getQuantity()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty26 remindActualQuantity()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty26 requireQuantity()
	 * @method \Bitrix\Iblock\Elements\EO_ElementProducts setQuantity(\Bitrix\Iblock\Elements\EO_IblockProperty26|\Bitrix\Iblock\ORM\PropertyValue|\float $object)
	 * @method \Bitrix\Iblock\Elements\EO_ElementProducts resetQuantity()
	 * @method \Bitrix\Iblock\Elements\EO_ElementProducts unsetQuantity()
	 * @method bool hasQuantity()
	 * @method bool isQuantityFilled()
	 * @method bool isQuantityChanged()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty26 fillQuantity()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty27 getUnit()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty27 remindActualUnit()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty27 requireUnit()
	 * @method \Bitrix\Iblock\Elements\EO_ElementProducts setUnit(\Bitrix\Iblock\Elements\EO_IblockProperty27|\Bitrix\Iblock\ORM\PropertyValue|\int $object)
	 * @method \Bitrix\Iblock\Elements\EO_ElementProducts resetUnit()
	 * @method \Bitrix\Iblock\Elements\EO_ElementProducts unsetUnit()
	 * @method bool hasUnit()
	 * @method bool isUnitFilled()
	 * @method bool isUnitChanged()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty27 fillUnit()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty28 getDateUpdated()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty28 remindActualDateUpdated()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty28 requireDateUpdated()
	 * @method \Bitrix\Iblock\Elements\EO_ElementProducts setDateUpdated(\Bitrix\Iblock\Elements\EO_IblockProperty28|\Bitrix\Iblock\ORM\PropertyValue|\string $object)
	 * @method \Bitrix\Iblock\Elements\EO_ElementProducts resetDateUpdated()
	 * @method \Bitrix\Iblock\Elements\EO_ElementProducts unsetDateUpdated()
	 * @method bool hasDateUpdated()
	 * @method bool isDateUpdatedFilled()
	 * @method bool isDateUpdatedChanged()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty28 fillDateUpdated()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty29 getMultiplicity()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty29 remindActualMultiplicity()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty29 requireMultiplicity()
	 * @method \Bitrix\Iblock\Elements\EO_ElementProducts setMultiplicity(\Bitrix\Iblock\Elements\EO_IblockProperty29|\Bitrix\Iblock\ORM\PropertyValue|\float $object)
	 * @method \Bitrix\Iblock\Elements\EO_ElementProducts resetMultiplicity()
	 * @method \Bitrix\Iblock\Elements\EO_ElementProducts unsetMultiplicity()
	 * @method bool hasMultiplicity()
	 * @method bool isMultiplicityFilled()
	 * @method bool isMultiplicityChanged()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty29 fillMultiplicity()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty30 getPriceTotal()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty30 remindActualPriceTotal()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty30 requirePriceTotal()
	 * @method \Bitrix\Iblock\Elements\EO_ElementProducts setPriceTotal(\Bitrix\Iblock\Elements\EO_IblockProperty30|\Bitrix\Iblock\ORM\PropertyValue|\float $object)
	 * @method \Bitrix\Iblock\Elements\EO_ElementProducts resetPriceTotal()
	 * @method \Bitrix\Iblock\Elements\EO_ElementProducts unsetPriceTotal()
	 * @method bool hasPriceTotal()
	 * @method bool isPriceTotalFilled()
	 * @method bool isPriceTotalChanged()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty30 fillPriceTotal()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty31 getParser()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty31 remindActualParser()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty31 requireParser()
	 * @method \Bitrix\Iblock\Elements\EO_ElementProducts setParser(\Bitrix\Iblock\Elements\EO_IblockProperty31|\Bitrix\Iblock\ORM\PropertyValue|\int $object)
	 * @method \Bitrix\Iblock\Elements\EO_ElementProducts resetParser()
	 * @method \Bitrix\Iblock\Elements\EO_ElementProducts unsetParser()
	 * @method bool hasParser()
	 * @method bool isParserFilled()
	 * @method bool isParserChanged()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty31 fillParser()
	 *
	 * Common methods:
	 * ---------------
	 *
	 * @property-read \Bitrix\Main\ORM\Entity $entity
	 * @property-read array $primary
	 * @property-read int $state @see \Bitrix\Main\ORM\Objectify\State
	 * @property-read \Bitrix\Main\Type\Dictionary $customData
	 * @property \Bitrix\Main\Authentication\Context $authContext
	 * @method mixed get($fieldName)
	 * @method mixed remindActual($fieldName)
	 * @method mixed require($fieldName)
	 * @method bool has($fieldName)
	 * @method bool isFilled($fieldName)
	 * @method bool isChanged($fieldName)
	 * @method \Bitrix\Iblock\Elements\EO_ElementProducts set($fieldName, $value)
	 * @method \Bitrix\Iblock\Elements\EO_ElementProducts reset($fieldName)
	 * @method \Bitrix\Iblock\Elements\EO_ElementProducts unset($fieldName)
	 * @method void addTo($fieldName, $value)
	 * @method void removeFrom($fieldName, $value)
	 * @method void removeAll($fieldName)
	 * @method \Bitrix\Main\ORM\Data\Result delete()
	 * @method mixed fill($fields = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL) flag or array of field names
	 * @method mixed[] collectValues($valuesType = \Bitrix\Main\ORM\Objectify\Values::ALL, $fieldsMask = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL)
	 * @method \Bitrix\Main\ORM\Data\AddResult|\Bitrix\Main\ORM\Data\UpdateResult|\Bitrix\Main\ORM\Data\Result save()
	 * @method static \Bitrix\Iblock\Elements\EO_ElementProducts wakeUp($data)
	 */
	class EO_ElementProducts {
		/* @var \Bitrix\Iblock\Elements\ElementProductsTable */
		static public $dataClass = '\Bitrix\Iblock\Elements\ElementProductsTable';
		/**
		 * @param bool|array $setDefaultValues
		 */
		public function __construct($setDefaultValues = true) {}
	}
}
namespace Bitrix\Iblock\Elements {
	/**
	 * EO_ElementProducts_Collection
	 *
	 * Custom methods:
	 * ---------------
	 *
	 * @method \int[] getIdList()
	 * @method \Bitrix\Main\Type\DateTime[] getTimestampXList()
	 * @method \Bitrix\Main\Type\DateTime[] fillTimestampX()
	 * @method \int[] getModifiedByList()
	 * @method \int[] fillModifiedBy()
	 * @method \Bitrix\Main\Type\DateTime[] getDateCreateList()
	 * @method \Bitrix\Main\Type\DateTime[] fillDateCreate()
	 * @method \int[] getCreatedByList()
	 * @method \int[] fillCreatedBy()
	 * @method \int[] getIblockIdList()
	 * @method \int[] fillIblockId()
	 * @method \int[] getIblockSectionIdList()
	 * @method \int[] fillIblockSectionId()
	 * @method \boolean[] getActiveList()
	 * @method \boolean[] fillActive()
	 * @method \Bitrix\Main\Type\DateTime[] getActiveFromList()
	 * @method \Bitrix\Main\Type\DateTime[] fillActiveFrom()
	 * @method \Bitrix\Main\Type\DateTime[] getActiveToList()
	 * @method \Bitrix\Main\Type\DateTime[] fillActiveTo()
	 * @method \int[] getSortList()
	 * @method \int[] fillSort()
	 * @method \string[] getNameList()
	 * @method \string[] fillName()
	 * @method \int[] getPreviewPictureList()
	 * @method \int[] fillPreviewPicture()
	 * @method \string[] getPreviewTextList()
	 * @method \string[] fillPreviewText()
	 * @method \string[] getPreviewTextTypeList()
	 * @method \string[] fillPreviewTextType()
	 * @method \int[] getDetailPictureList()
	 * @method \int[] fillDetailPicture()
	 * @method \string[] getDetailTextList()
	 * @method \string[] fillDetailText()
	 * @method \string[] getDetailTextTypeList()
	 * @method \string[] fillDetailTextType()
	 * @method \string[] getSearchableContentList()
	 * @method \string[] fillSearchableContent()
	 * @method \int[] getWfStatusIdList()
	 * @method \int[] fillWfStatusId()
	 * @method \int[] getWfParentElementIdList()
	 * @method \int[] fillWfParentElementId()
	 * @method \string[] getWfNewList()
	 * @method \string[] fillWfNew()
	 * @method \int[] getWfLockedByList()
	 * @method \int[] fillWfLockedBy()
	 * @method \Bitrix\Main\Type\DateTime[] getWfDateLockList()
	 * @method \Bitrix\Main\Type\DateTime[] fillWfDateLock()
	 * @method \string[] getWfCommentsList()
	 * @method \string[] fillWfComments()
	 * @method \boolean[] getInSectionsList()
	 * @method \boolean[] fillInSections()
	 * @method \string[] getXmlIdList()
	 * @method \string[] fillXmlId()
	 * @method \string[] getCodeList()
	 * @method \string[] fillCode()
	 * @method \string[] getTagsList()
	 * @method \string[] fillTags()
	 * @method \string[] getTmpIdList()
	 * @method \string[] fillTmpId()
	 * @method \int[] getShowCounterList()
	 * @method \int[] fillShowCounter()
	 * @method \Bitrix\Main\Type\DateTime[] getShowCounterStartList()
	 * @method \Bitrix\Main\Type\DateTime[] fillShowCounterStart()
	 * @method \Bitrix\Iblock\Iblock[] getIblockList()
	 * @method \Bitrix\Iblock\Elements\EO_ElementProducts_Collection getIblockCollection()
	 * @method \Bitrix\Iblock\EO_Iblock_Collection fillIblock()
	 * @method \Bitrix\Iblock\EO_Element[] getWfParentElementList()
	 * @method \Bitrix\Iblock\Elements\EO_ElementProducts_Collection getWfParentElementCollection()
	 * @method \Bitrix\Iblock\EO_Element_Collection fillWfParentElement()
	 * @method \Bitrix\Iblock\EO_Section[] getIblockSectionList()
	 * @method \Bitrix\Iblock\Elements\EO_ElementProducts_Collection getIblockSectionCollection()
	 * @method \Bitrix\Iblock\EO_Section_Collection fillIblockSection()
	 * @method \Bitrix\Main\EO_User[] getModifiedByUserList()
	 * @method \Bitrix\Iblock\Elements\EO_ElementProducts_Collection getModifiedByUserCollection()
	 * @method \Bitrix\Main\EO_User_Collection fillModifiedByUser()
	 * @method \Bitrix\Main\EO_User[] getCreatedByUserList()
	 * @method \Bitrix\Iblock\Elements\EO_ElementProducts_Collection getCreatedByUserCollection()
	 * @method \Bitrix\Main\EO_User_Collection fillCreatedByUser()
	 * @method \Bitrix\Main\EO_User[] getWfLockedByUserList()
	 * @method \Bitrix\Iblock\Elements\EO_ElementProducts_Collection getWfLockedByUserCollection()
	 * @method \Bitrix\Main\EO_User_Collection fillWfLockedByUser()
	 * @method \Bitrix\Iblock\EO_Section_Collection[] getSectionsList()
	 * @method \Bitrix\Iblock\EO_Section_Collection getSectionsCollection()
	 * @method \Bitrix\Iblock\EO_Section_Collection fillSections()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty24[] getUrlList()
	 * @method \Bitrix\Iblock\Elements\EO_ElementProducts_Collection getUrlCollection()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty24_Collection fillUrl()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty25[] getPriceList()
	 * @method \Bitrix\Iblock\Elements\EO_ElementProducts_Collection getPriceCollection()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty25_Collection fillPrice()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty26[] getQuantityList()
	 * @method \Bitrix\Iblock\Elements\EO_ElementProducts_Collection getQuantityCollection()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty26_Collection fillQuantity()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty27[] getUnitList()
	 * @method \Bitrix\Iblock\Elements\EO_ElementProducts_Collection getUnitCollection()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty27_Collection fillUnit()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty28[] getDateUpdatedList()
	 * @method \Bitrix\Iblock\Elements\EO_ElementProducts_Collection getDateUpdatedCollection()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty28_Collection fillDateUpdated()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty29[] getMultiplicityList()
	 * @method \Bitrix\Iblock\Elements\EO_ElementProducts_Collection getMultiplicityCollection()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty29_Collection fillMultiplicity()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty30[] getPriceTotalList()
	 * @method \Bitrix\Iblock\Elements\EO_ElementProducts_Collection getPriceTotalCollection()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty30_Collection fillPriceTotal()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty31[] getParserList()
	 * @method \Bitrix\Iblock\Elements\EO_ElementProducts_Collection getParserCollection()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty31_Collection fillParser()
	 *
	 * Common methods:
	 * ---------------
	 *
	 * @property-read \Bitrix\Main\ORM\Entity $entity
	 * @method void add(\Bitrix\Iblock\Elements\EO_ElementProducts $object)
	 * @method bool has(\Bitrix\Iblock\Elements\EO_ElementProducts $object)
	 * @method bool hasByPrimary($primary)
	 * @method \Bitrix\Iblock\Elements\EO_ElementProducts getByPrimary($primary)
	 * @method \Bitrix\Iblock\Elements\EO_ElementProducts[] getAll()
	 * @method bool remove(\Bitrix\Iblock\Elements\EO_ElementProducts $object)
	 * @method void removeByPrimary($primary)
	 * @method array|\Bitrix\Main\ORM\Objectify\Collection|null fill($fields = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL) flag or array of field names
	 * @method static \Bitrix\Iblock\Elements\EO_ElementProducts_Collection wakeUp($data)
	 * @method \Bitrix\Main\ORM\Data\Result save($ignoreEvents = false)
	 * @method void offsetSet() ArrayAccess
	 * @method void offsetExists() ArrayAccess
	 * @method void offsetUnset() ArrayAccess
	 * @method void offsetGet() ArrayAccess
	 * @method void rewind() Iterator
	 * @method \Bitrix\Iblock\Elements\EO_ElementProducts current() Iterator
	 * @method mixed key() Iterator
	 * @method void next() Iterator
	 * @method bool valid() Iterator
	 * @method int count() Countable
	 * @method \Bitrix\Iblock\Elements\EO_ElementProducts_Collection merge(?\Bitrix\Iblock\Elements\EO_ElementProducts_Collection $collection)
	 * @method bool isEmpty()
	 * @method array collectValues(int $valuesType = \Bitrix\Main\ORM\Objectify\Values::ALL, int $fieldsMask = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL, bool $recursive = false)
	 */
	class EO_ElementProducts_Collection implements \ArrayAccess, \Iterator, \Countable {
		/* @var \Bitrix\Iblock\Elements\ElementProductsTable */
		static public $dataClass = '\Bitrix\Iblock\Elements\ElementProductsTable';
	}
}
namespace Bitrix\Iblock\Elements {
	/**
	 * @method static \Bitrix\Iblock\ORM\Query query()
	 * @method static EO_ElementProducts_Result getByPrimary($primary, array $parameters = [])
	 * @method static EO_ElementProducts_Result getById($id)
	 * @method static EO_ElementProducts_Result getList(array $parameters = [])
	 * @method static EO_ElementProducts_Entity getEntity()
	 * @method static \Bitrix\Iblock\Elements\EO_ElementProducts createObject($setDefaultValues = true)
	 * @method static \Bitrix\Iblock\Elements\EO_ElementProducts_Collection createCollection()
	 * @method static \Bitrix\Iblock\Elements\EO_ElementProducts wakeUpObject($row)
	 * @method static \Bitrix\Iblock\Elements\EO_ElementProducts_Collection wakeUpCollection($rows)
	 */
	class ElementProductsTable extends \Bitrix\Main\ORM\Data\DataManager {}
	/**
	 * Common methods:
	 * ---------------
	 *
	 * @method EO_ElementProducts_Result exec()
	 * @method \Bitrix\Iblock\Elements\EO_ElementProducts fetchObject()
	 * @method \Bitrix\Iblock\Elements\EO_ElementProducts_Collection fetchCollection()
	 */
	class EO_ElementProducts_Query extends \Bitrix\Main\ORM\Query\Query {}
	/**
	 * @method \Bitrix\Iblock\Elements\EO_ElementProducts fetchObject()
	 * @method \Bitrix\Iblock\Elements\EO_ElementProducts_Collection fetchCollection()
	 */
	class EO_ElementProducts_Result extends \Bitrix\Main\ORM\Query\Result {}
	/**
	 * @method \Bitrix\Iblock\Elements\EO_ElementProducts createObject($setDefaultValues = true)
	 * @method \Bitrix\Iblock\Elements\EO_ElementProducts_Collection createCollection()
	 * @method \Bitrix\Iblock\Elements\EO_ElementProducts wakeUpObject($row)
	 * @method \Bitrix\Iblock\Elements\EO_ElementProducts_Collection wakeUpCollection($rows)
	 */
	class EO_ElementProducts_Entity extends \Bitrix\Main\ORM\Entity {}
}
/* ORMENTITYANNOTATION:Bitrix\Iblock\Elements\IblockProperty24Table */
namespace Bitrix\Iblock\Elements {
	/**
	 * EO_IblockProperty24
	 * @see \Bitrix\Iblock\Elements\IblockProperty24Table
	 *
	 * Custom methods:
	 * ---------------
	 *
	 * @method \int getIblockElementId()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty24 setIblockElementId(\int|\Bitrix\Main\DB\SqlExpression $iblockElementId)
	 * @method bool hasIblockElementId()
	 * @method bool isIblockElementIdFilled()
	 * @method bool isIblockElementIdChanged()
	 * @method \string getValue()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty24 setValue(\string|\Bitrix\Main\DB\SqlExpression $value)
	 * @method bool hasValue()
	 * @method bool isValueFilled()
	 * @method bool isValueChanged()
	 * @method \string remindActualValue()
	 * @method \string requireValue()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty24 resetValue()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty24 unsetValue()
	 * @method \string fillValue()
	 *
	 * Common methods:
	 * ---------------
	 *
	 * @property-read \Bitrix\Main\ORM\Entity $entity
	 * @property-read array $primary
	 * @property-read int $state @see \Bitrix\Main\ORM\Objectify\State
	 * @property-read \Bitrix\Main\Type\Dictionary $customData
	 * @property \Bitrix\Main\Authentication\Context $authContext
	 * @method mixed get($fieldName)
	 * @method mixed remindActual($fieldName)
	 * @method mixed require($fieldName)
	 * @method bool has($fieldName)
	 * @method bool isFilled($fieldName)
	 * @method bool isChanged($fieldName)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty24 set($fieldName, $value)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty24 reset($fieldName)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty24 unset($fieldName)
	 * @method void addTo($fieldName, $value)
	 * @method void removeFrom($fieldName, $value)
	 * @method void removeAll($fieldName)
	 * @method \Bitrix\Main\ORM\Data\Result delete()
	 * @method mixed fill($fields = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL) flag or array of field names
	 * @method mixed[] collectValues($valuesType = \Bitrix\Main\ORM\Objectify\Values::ALL, $fieldsMask = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL)
	 * @method \Bitrix\Main\ORM\Data\AddResult|\Bitrix\Main\ORM\Data\UpdateResult|\Bitrix\Main\ORM\Data\Result save()
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty24 wakeUp($data)
	 */
	class EO_IblockProperty24 {
		/* @var \Bitrix\Iblock\Elements\IblockProperty24Table */
		static public $dataClass = '\Bitrix\Iblock\Elements\IblockProperty24Table';
		/**
		 * @param bool|array $setDefaultValues
		 */
		public function __construct($setDefaultValues = true) {}
	}
}
namespace Bitrix\Iblock\Elements {
	/**
	 * EO_IblockProperty24_Collection
	 *
	 * Custom methods:
	 * ---------------
	 *
	 * @method \int[] getIblockElementIdList()
	 * @method \string[] getValueList()
	 * @method \string[] fillValue()
	 *
	 * Common methods:
	 * ---------------
	 *
	 * @property-read \Bitrix\Main\ORM\Entity $entity
	 * @method void add(\Bitrix\Iblock\Elements\EO_IblockProperty24 $object)
	 * @method bool has(\Bitrix\Iblock\Elements\EO_IblockProperty24 $object)
	 * @method bool hasByPrimary($primary)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty24 getByPrimary($primary)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty24[] getAll()
	 * @method bool remove(\Bitrix\Iblock\Elements\EO_IblockProperty24 $object)
	 * @method void removeByPrimary($primary)
	 * @method array|\Bitrix\Main\ORM\Objectify\Collection|null fill($fields = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL) flag or array of field names
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty24_Collection wakeUp($data)
	 * @method \Bitrix\Main\ORM\Data\Result save($ignoreEvents = false)
	 * @method void offsetSet() ArrayAccess
	 * @method void offsetExists() ArrayAccess
	 * @method void offsetUnset() ArrayAccess
	 * @method void offsetGet() ArrayAccess
	 * @method void rewind() Iterator
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty24 current() Iterator
	 * @method mixed key() Iterator
	 * @method void next() Iterator
	 * @method bool valid() Iterator
	 * @method int count() Countable
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty24_Collection merge(?\Bitrix\Iblock\Elements\EO_IblockProperty24_Collection $collection)
	 * @method bool isEmpty()
	 * @method array collectValues(int $valuesType = \Bitrix\Main\ORM\Objectify\Values::ALL, int $fieldsMask = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL, bool $recursive = false)
	 */
	class EO_IblockProperty24_Collection implements \ArrayAccess, \Iterator, \Countable {
		/* @var \Bitrix\Iblock\Elements\IblockProperty24Table */
		static public $dataClass = '\Bitrix\Iblock\Elements\IblockProperty24Table';
	}
}
namespace Bitrix\Iblock\Elements {
	/**
	 * @method static EO_IblockProperty24_Query query()
	 * @method static EO_IblockProperty24_Result getByPrimary($primary, array $parameters = [])
	 * @method static EO_IblockProperty24_Result getById($id)
	 * @method static EO_IblockProperty24_Result getList(array $parameters = [])
	 * @method static EO_IblockProperty24_Entity getEntity()
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty24 createObject($setDefaultValues = true)
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty24_Collection createCollection()
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty24 wakeUpObject($row)
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty24_Collection wakeUpCollection($rows)
	 */
	class IblockProperty24Table extends \Bitrix\Main\ORM\Data\DataManager {}
	/**
	 * Common methods:
	 * ---------------
	 *
	 * @method EO_IblockProperty24_Result exec()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty24 fetchObject()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty24_Collection fetchCollection()
	 */
	class EO_IblockProperty24_Query extends \Bitrix\Main\ORM\Query\Query {}
	/**
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty24 fetchObject()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty24_Collection fetchCollection()
	 */
	class EO_IblockProperty24_Result extends \Bitrix\Main\ORM\Query\Result {}
	/**
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty24 createObject($setDefaultValues = true)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty24_Collection createCollection()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty24 wakeUpObject($row)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty24_Collection wakeUpCollection($rows)
	 */
	class EO_IblockProperty24_Entity extends \Bitrix\Main\ORM\Entity {}
}
/* ORMENTITYANNOTATION:Bitrix\Iblock\Elements\IblockProperty25Table */
namespace Bitrix\Iblock\Elements {
	/**
	 * EO_IblockProperty25
	 * @see \Bitrix\Iblock\Elements\IblockProperty25Table
	 *
	 * Custom methods:
	 * ---------------
	 *
	 * @method \int getIblockElementId()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty25 setIblockElementId(\int|\Bitrix\Main\DB\SqlExpression $iblockElementId)
	 * @method bool hasIblockElementId()
	 * @method bool isIblockElementIdFilled()
	 * @method bool isIblockElementIdChanged()
	 * @method \float getValue()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty25 setValue(\float|\Bitrix\Main\DB\SqlExpression $value)
	 * @method bool hasValue()
	 * @method bool isValueFilled()
	 * @method bool isValueChanged()
	 * @method \float remindActualValue()
	 * @method \float requireValue()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty25 resetValue()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty25 unsetValue()
	 * @method \float fillValue()
	 *
	 * Common methods:
	 * ---------------
	 *
	 * @property-read \Bitrix\Main\ORM\Entity $entity
	 * @property-read array $primary
	 * @property-read int $state @see \Bitrix\Main\ORM\Objectify\State
	 * @property-read \Bitrix\Main\Type\Dictionary $customData
	 * @property \Bitrix\Main\Authentication\Context $authContext
	 * @method mixed get($fieldName)
	 * @method mixed remindActual($fieldName)
	 * @method mixed require($fieldName)
	 * @method bool has($fieldName)
	 * @method bool isFilled($fieldName)
	 * @method bool isChanged($fieldName)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty25 set($fieldName, $value)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty25 reset($fieldName)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty25 unset($fieldName)
	 * @method void addTo($fieldName, $value)
	 * @method void removeFrom($fieldName, $value)
	 * @method void removeAll($fieldName)
	 * @method \Bitrix\Main\ORM\Data\Result delete()
	 * @method mixed fill($fields = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL) flag or array of field names
	 * @method mixed[] collectValues($valuesType = \Bitrix\Main\ORM\Objectify\Values::ALL, $fieldsMask = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL)
	 * @method \Bitrix\Main\ORM\Data\AddResult|\Bitrix\Main\ORM\Data\UpdateResult|\Bitrix\Main\ORM\Data\Result save()
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty25 wakeUp($data)
	 */
	class EO_IblockProperty25 {
		/* @var \Bitrix\Iblock\Elements\IblockProperty25Table */
		static public $dataClass = '\Bitrix\Iblock\Elements\IblockProperty25Table';
		/**
		 * @param bool|array $setDefaultValues
		 */
		public function __construct($setDefaultValues = true) {}
	}
}
namespace Bitrix\Iblock\Elements {
	/**
	 * EO_IblockProperty25_Collection
	 *
	 * Custom methods:
	 * ---------------
	 *
	 * @method \int[] getIblockElementIdList()
	 * @method \float[] getValueList()
	 * @method \float[] fillValue()
	 *
	 * Common methods:
	 * ---------------
	 *
	 * @property-read \Bitrix\Main\ORM\Entity $entity
	 * @method void add(\Bitrix\Iblock\Elements\EO_IblockProperty25 $object)
	 * @method bool has(\Bitrix\Iblock\Elements\EO_IblockProperty25 $object)
	 * @method bool hasByPrimary($primary)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty25 getByPrimary($primary)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty25[] getAll()
	 * @method bool remove(\Bitrix\Iblock\Elements\EO_IblockProperty25 $object)
	 * @method void removeByPrimary($primary)
	 * @method array|\Bitrix\Main\ORM\Objectify\Collection|null fill($fields = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL) flag or array of field names
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty25_Collection wakeUp($data)
	 * @method \Bitrix\Main\ORM\Data\Result save($ignoreEvents = false)
	 * @method void offsetSet() ArrayAccess
	 * @method void offsetExists() ArrayAccess
	 * @method void offsetUnset() ArrayAccess
	 * @method void offsetGet() ArrayAccess
	 * @method void rewind() Iterator
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty25 current() Iterator
	 * @method mixed key() Iterator
	 * @method void next() Iterator
	 * @method bool valid() Iterator
	 * @method int count() Countable
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty25_Collection merge(?\Bitrix\Iblock\Elements\EO_IblockProperty25_Collection $collection)
	 * @method bool isEmpty()
	 * @method array collectValues(int $valuesType = \Bitrix\Main\ORM\Objectify\Values::ALL, int $fieldsMask = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL, bool $recursive = false)
	 */
	class EO_IblockProperty25_Collection implements \ArrayAccess, \Iterator, \Countable {
		/* @var \Bitrix\Iblock\Elements\IblockProperty25Table */
		static public $dataClass = '\Bitrix\Iblock\Elements\IblockProperty25Table';
	}
}
namespace Bitrix\Iblock\Elements {
	/**
	 * @method static EO_IblockProperty25_Query query()
	 * @method static EO_IblockProperty25_Result getByPrimary($primary, array $parameters = [])
	 * @method static EO_IblockProperty25_Result getById($id)
	 * @method static EO_IblockProperty25_Result getList(array $parameters = [])
	 * @method static EO_IblockProperty25_Entity getEntity()
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty25 createObject($setDefaultValues = true)
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty25_Collection createCollection()
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty25 wakeUpObject($row)
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty25_Collection wakeUpCollection($rows)
	 */
	class IblockProperty25Table extends \Bitrix\Main\ORM\Data\DataManager {}
	/**
	 * Common methods:
	 * ---------------
	 *
	 * @method EO_IblockProperty25_Result exec()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty25 fetchObject()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty25_Collection fetchCollection()
	 */
	class EO_IblockProperty25_Query extends \Bitrix\Main\ORM\Query\Query {}
	/**
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty25 fetchObject()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty25_Collection fetchCollection()
	 */
	class EO_IblockProperty25_Result extends \Bitrix\Main\ORM\Query\Result {}
	/**
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty25 createObject($setDefaultValues = true)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty25_Collection createCollection()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty25 wakeUpObject($row)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty25_Collection wakeUpCollection($rows)
	 */
	class EO_IblockProperty25_Entity extends \Bitrix\Main\ORM\Entity {}
}
/* ORMENTITYANNOTATION:Bitrix\Iblock\Elements\IblockProperty26Table */
namespace Bitrix\Iblock\Elements {
	/**
	 * EO_IblockProperty26
	 * @see \Bitrix\Iblock\Elements\IblockProperty26Table
	 *
	 * Custom methods:
	 * ---------------
	 *
	 * @method \int getIblockElementId()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty26 setIblockElementId(\int|\Bitrix\Main\DB\SqlExpression $iblockElementId)
	 * @method bool hasIblockElementId()
	 * @method bool isIblockElementIdFilled()
	 * @method bool isIblockElementIdChanged()
	 * @method \float getValue()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty26 setValue(\float|\Bitrix\Main\DB\SqlExpression $value)
	 * @method bool hasValue()
	 * @method bool isValueFilled()
	 * @method bool isValueChanged()
	 * @method \float remindActualValue()
	 * @method \float requireValue()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty26 resetValue()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty26 unsetValue()
	 * @method \float fillValue()
	 *
	 * Common methods:
	 * ---------------
	 *
	 * @property-read \Bitrix\Main\ORM\Entity $entity
	 * @property-read array $primary
	 * @property-read int $state @see \Bitrix\Main\ORM\Objectify\State
	 * @property-read \Bitrix\Main\Type\Dictionary $customData
	 * @property \Bitrix\Main\Authentication\Context $authContext
	 * @method mixed get($fieldName)
	 * @method mixed remindActual($fieldName)
	 * @method mixed require($fieldName)
	 * @method bool has($fieldName)
	 * @method bool isFilled($fieldName)
	 * @method bool isChanged($fieldName)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty26 set($fieldName, $value)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty26 reset($fieldName)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty26 unset($fieldName)
	 * @method void addTo($fieldName, $value)
	 * @method void removeFrom($fieldName, $value)
	 * @method void removeAll($fieldName)
	 * @method \Bitrix\Main\ORM\Data\Result delete()
	 * @method mixed fill($fields = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL) flag or array of field names
	 * @method mixed[] collectValues($valuesType = \Bitrix\Main\ORM\Objectify\Values::ALL, $fieldsMask = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL)
	 * @method \Bitrix\Main\ORM\Data\AddResult|\Bitrix\Main\ORM\Data\UpdateResult|\Bitrix\Main\ORM\Data\Result save()
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty26 wakeUp($data)
	 */
	class EO_IblockProperty26 {
		/* @var \Bitrix\Iblock\Elements\IblockProperty26Table */
		static public $dataClass = '\Bitrix\Iblock\Elements\IblockProperty26Table';
		/**
		 * @param bool|array $setDefaultValues
		 */
		public function __construct($setDefaultValues = true) {}
	}
}
namespace Bitrix\Iblock\Elements {
	/**
	 * EO_IblockProperty26_Collection
	 *
	 * Custom methods:
	 * ---------------
	 *
	 * @method \int[] getIblockElementIdList()
	 * @method \float[] getValueList()
	 * @method \float[] fillValue()
	 *
	 * Common methods:
	 * ---------------
	 *
	 * @property-read \Bitrix\Main\ORM\Entity $entity
	 * @method void add(\Bitrix\Iblock\Elements\EO_IblockProperty26 $object)
	 * @method bool has(\Bitrix\Iblock\Elements\EO_IblockProperty26 $object)
	 * @method bool hasByPrimary($primary)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty26 getByPrimary($primary)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty26[] getAll()
	 * @method bool remove(\Bitrix\Iblock\Elements\EO_IblockProperty26 $object)
	 * @method void removeByPrimary($primary)
	 * @method array|\Bitrix\Main\ORM\Objectify\Collection|null fill($fields = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL) flag or array of field names
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty26_Collection wakeUp($data)
	 * @method \Bitrix\Main\ORM\Data\Result save($ignoreEvents = false)
	 * @method void offsetSet() ArrayAccess
	 * @method void offsetExists() ArrayAccess
	 * @method void offsetUnset() ArrayAccess
	 * @method void offsetGet() ArrayAccess
	 * @method void rewind() Iterator
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty26 current() Iterator
	 * @method mixed key() Iterator
	 * @method void next() Iterator
	 * @method bool valid() Iterator
	 * @method int count() Countable
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty26_Collection merge(?\Bitrix\Iblock\Elements\EO_IblockProperty26_Collection $collection)
	 * @method bool isEmpty()
	 * @method array collectValues(int $valuesType = \Bitrix\Main\ORM\Objectify\Values::ALL, int $fieldsMask = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL, bool $recursive = false)
	 */
	class EO_IblockProperty26_Collection implements \ArrayAccess, \Iterator, \Countable {
		/* @var \Bitrix\Iblock\Elements\IblockProperty26Table */
		static public $dataClass = '\Bitrix\Iblock\Elements\IblockProperty26Table';
	}
}
namespace Bitrix\Iblock\Elements {
	/**
	 * @method static EO_IblockProperty26_Query query()
	 * @method static EO_IblockProperty26_Result getByPrimary($primary, array $parameters = [])
	 * @method static EO_IblockProperty26_Result getById($id)
	 * @method static EO_IblockProperty26_Result getList(array $parameters = [])
	 * @method static EO_IblockProperty26_Entity getEntity()
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty26 createObject($setDefaultValues = true)
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty26_Collection createCollection()
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty26 wakeUpObject($row)
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty26_Collection wakeUpCollection($rows)
	 */
	class IblockProperty26Table extends \Bitrix\Main\ORM\Data\DataManager {}
	/**
	 * Common methods:
	 * ---------------
	 *
	 * @method EO_IblockProperty26_Result exec()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty26 fetchObject()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty26_Collection fetchCollection()
	 */
	class EO_IblockProperty26_Query extends \Bitrix\Main\ORM\Query\Query {}
	/**
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty26 fetchObject()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty26_Collection fetchCollection()
	 */
	class EO_IblockProperty26_Result extends \Bitrix\Main\ORM\Query\Result {}
	/**
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty26 createObject($setDefaultValues = true)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty26_Collection createCollection()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty26 wakeUpObject($row)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty26_Collection wakeUpCollection($rows)
	 */
	class EO_IblockProperty26_Entity extends \Bitrix\Main\ORM\Entity {}
}
/* ORMENTITYANNOTATION:Bitrix\Iblock\Elements\IblockProperty27Table */
namespace Bitrix\Iblock\Elements {
	/**
	 * EO_IblockProperty27
	 * @see \Bitrix\Iblock\Elements\IblockProperty27Table
	 *
	 * Custom methods:
	 * ---------------
	 *
	 * @method \int getIblockElementId()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty27 setIblockElementId(\int|\Bitrix\Main\DB\SqlExpression $iblockElementId)
	 * @method bool hasIblockElementId()
	 * @method bool isIblockElementIdFilled()
	 * @method bool isIblockElementIdChanged()
	 * @method \int getValue()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty27 setValue(\int|\Bitrix\Main\DB\SqlExpression $value)
	 * @method bool hasValue()
	 * @method bool isValueFilled()
	 * @method bool isValueChanged()
	 * @method \int remindActualValue()
	 * @method \int requireValue()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty27 resetValue()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty27 unsetValue()
	 * @method \int fillValue()
	 * @method \Bitrix\Iblock\EO_PropertyEnumeration getItem()
	 * @method \Bitrix\Iblock\EO_PropertyEnumeration remindActualItem()
	 * @method \Bitrix\Iblock\EO_PropertyEnumeration requireItem()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty27 setItem(\Bitrix\Iblock\EO_PropertyEnumeration $object)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty27 resetItem()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty27 unsetItem()
	 * @method bool hasItem()
	 * @method bool isItemFilled()
	 * @method bool isItemChanged()
	 * @method \Bitrix\Iblock\EO_PropertyEnumeration fillItem()
	 *
	 * Common methods:
	 * ---------------
	 *
	 * @property-read \Bitrix\Main\ORM\Entity $entity
	 * @property-read array $primary
	 * @property-read int $state @see \Bitrix\Main\ORM\Objectify\State
	 * @property-read \Bitrix\Main\Type\Dictionary $customData
	 * @property \Bitrix\Main\Authentication\Context $authContext
	 * @method mixed get($fieldName)
	 * @method mixed remindActual($fieldName)
	 * @method mixed require($fieldName)
	 * @method bool has($fieldName)
	 * @method bool isFilled($fieldName)
	 * @method bool isChanged($fieldName)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty27 set($fieldName, $value)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty27 reset($fieldName)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty27 unset($fieldName)
	 * @method void addTo($fieldName, $value)
	 * @method void removeFrom($fieldName, $value)
	 * @method void removeAll($fieldName)
	 * @method \Bitrix\Main\ORM\Data\Result delete()
	 * @method mixed fill($fields = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL) flag or array of field names
	 * @method mixed[] collectValues($valuesType = \Bitrix\Main\ORM\Objectify\Values::ALL, $fieldsMask = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL)
	 * @method \Bitrix\Main\ORM\Data\AddResult|\Bitrix\Main\ORM\Data\UpdateResult|\Bitrix\Main\ORM\Data\Result save()
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty27 wakeUp($data)
	 */
	class EO_IblockProperty27 {
		/* @var \Bitrix\Iblock\Elements\IblockProperty27Table */
		static public $dataClass = '\Bitrix\Iblock\Elements\IblockProperty27Table';
		/**
		 * @param bool|array $setDefaultValues
		 */
		public function __construct($setDefaultValues = true) {}
	}
}
namespace Bitrix\Iblock\Elements {
	/**
	 * EO_IblockProperty27_Collection
	 *
	 * Custom methods:
	 * ---------------
	 *
	 * @method \int[] getIblockElementIdList()
	 * @method \int[] getValueList()
	 * @method \int[] fillValue()
	 * @method \Bitrix\Iblock\EO_PropertyEnumeration[] getItemList()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty27_Collection getItemCollection()
	 * @method \Bitrix\Iblock\EO_PropertyEnumeration_Collection fillItem()
	 *
	 * Common methods:
	 * ---------------
	 *
	 * @property-read \Bitrix\Main\ORM\Entity $entity
	 * @method void add(\Bitrix\Iblock\Elements\EO_IblockProperty27 $object)
	 * @method bool has(\Bitrix\Iblock\Elements\EO_IblockProperty27 $object)
	 * @method bool hasByPrimary($primary)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty27 getByPrimary($primary)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty27[] getAll()
	 * @method bool remove(\Bitrix\Iblock\Elements\EO_IblockProperty27 $object)
	 * @method void removeByPrimary($primary)
	 * @method array|\Bitrix\Main\ORM\Objectify\Collection|null fill($fields = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL) flag or array of field names
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty27_Collection wakeUp($data)
	 * @method \Bitrix\Main\ORM\Data\Result save($ignoreEvents = false)
	 * @method void offsetSet() ArrayAccess
	 * @method void offsetExists() ArrayAccess
	 * @method void offsetUnset() ArrayAccess
	 * @method void offsetGet() ArrayAccess
	 * @method void rewind() Iterator
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty27 current() Iterator
	 * @method mixed key() Iterator
	 * @method void next() Iterator
	 * @method bool valid() Iterator
	 * @method int count() Countable
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty27_Collection merge(?\Bitrix\Iblock\Elements\EO_IblockProperty27_Collection $collection)
	 * @method bool isEmpty()
	 * @method array collectValues(int $valuesType = \Bitrix\Main\ORM\Objectify\Values::ALL, int $fieldsMask = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL, bool $recursive = false)
	 */
	class EO_IblockProperty27_Collection implements \ArrayAccess, \Iterator, \Countable {
		/* @var \Bitrix\Iblock\Elements\IblockProperty27Table */
		static public $dataClass = '\Bitrix\Iblock\Elements\IblockProperty27Table';
	}
}
namespace Bitrix\Iblock\Elements {
	/**
	 * @method static EO_IblockProperty27_Query query()
	 * @method static EO_IblockProperty27_Result getByPrimary($primary, array $parameters = [])
	 * @method static EO_IblockProperty27_Result getById($id)
	 * @method static EO_IblockProperty27_Result getList(array $parameters = [])
	 * @method static EO_IblockProperty27_Entity getEntity()
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty27 createObject($setDefaultValues = true)
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty27_Collection createCollection()
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty27 wakeUpObject($row)
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty27_Collection wakeUpCollection($rows)
	 */
	class IblockProperty27Table extends \Bitrix\Main\ORM\Data\DataManager {}
	/**
	 * Common methods:
	 * ---------------
	 *
	 * @method EO_IblockProperty27_Result exec()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty27 fetchObject()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty27_Collection fetchCollection()
	 */
	class EO_IblockProperty27_Query extends \Bitrix\Main\ORM\Query\Query {}
	/**
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty27 fetchObject()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty27_Collection fetchCollection()
	 */
	class EO_IblockProperty27_Result extends \Bitrix\Main\ORM\Query\Result {}
	/**
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty27 createObject($setDefaultValues = true)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty27_Collection createCollection()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty27 wakeUpObject($row)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty27_Collection wakeUpCollection($rows)
	 */
	class EO_IblockProperty27_Entity extends \Bitrix\Main\ORM\Entity {}
}
/* ORMENTITYANNOTATION:Bitrix\Iblock\Elements\IblockProperty28Table */
namespace Bitrix\Iblock\Elements {
	/**
	 * EO_IblockProperty28
	 * @see \Bitrix\Iblock\Elements\IblockProperty28Table
	 *
	 * Custom methods:
	 * ---------------
	 *
	 * @method \int getIblockElementId()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty28 setIblockElementId(\int|\Bitrix\Main\DB\SqlExpression $iblockElementId)
	 * @method bool hasIblockElementId()
	 * @method bool isIblockElementIdFilled()
	 * @method bool isIblockElementIdChanged()
	 * @method \string getValue()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty28 setValue(\string|\Bitrix\Main\DB\SqlExpression $value)
	 * @method bool hasValue()
	 * @method bool isValueFilled()
	 * @method bool isValueChanged()
	 * @method \string remindActualValue()
	 * @method \string requireValue()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty28 resetValue()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty28 unsetValue()
	 * @method \string fillValue()
	 *
	 * Common methods:
	 * ---------------
	 *
	 * @property-read \Bitrix\Main\ORM\Entity $entity
	 * @property-read array $primary
	 * @property-read int $state @see \Bitrix\Main\ORM\Objectify\State
	 * @property-read \Bitrix\Main\Type\Dictionary $customData
	 * @property \Bitrix\Main\Authentication\Context $authContext
	 * @method mixed get($fieldName)
	 * @method mixed remindActual($fieldName)
	 * @method mixed require($fieldName)
	 * @method bool has($fieldName)
	 * @method bool isFilled($fieldName)
	 * @method bool isChanged($fieldName)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty28 set($fieldName, $value)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty28 reset($fieldName)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty28 unset($fieldName)
	 * @method void addTo($fieldName, $value)
	 * @method void removeFrom($fieldName, $value)
	 * @method void removeAll($fieldName)
	 * @method \Bitrix\Main\ORM\Data\Result delete()
	 * @method mixed fill($fields = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL) flag or array of field names
	 * @method mixed[] collectValues($valuesType = \Bitrix\Main\ORM\Objectify\Values::ALL, $fieldsMask = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL)
	 * @method \Bitrix\Main\ORM\Data\AddResult|\Bitrix\Main\ORM\Data\UpdateResult|\Bitrix\Main\ORM\Data\Result save()
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty28 wakeUp($data)
	 */
	class EO_IblockProperty28 {
		/* @var \Bitrix\Iblock\Elements\IblockProperty28Table */
		static public $dataClass = '\Bitrix\Iblock\Elements\IblockProperty28Table';
		/**
		 * @param bool|array $setDefaultValues
		 */
		public function __construct($setDefaultValues = true) {}
	}
}
namespace Bitrix\Iblock\Elements {
	/**
	 * EO_IblockProperty28_Collection
	 *
	 * Custom methods:
	 * ---------------
	 *
	 * @method \int[] getIblockElementIdList()
	 * @method \string[] getValueList()
	 * @method \string[] fillValue()
	 *
	 * Common methods:
	 * ---------------
	 *
	 * @property-read \Bitrix\Main\ORM\Entity $entity
	 * @method void add(\Bitrix\Iblock\Elements\EO_IblockProperty28 $object)
	 * @method bool has(\Bitrix\Iblock\Elements\EO_IblockProperty28 $object)
	 * @method bool hasByPrimary($primary)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty28 getByPrimary($primary)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty28[] getAll()
	 * @method bool remove(\Bitrix\Iblock\Elements\EO_IblockProperty28 $object)
	 * @method void removeByPrimary($primary)
	 * @method array|\Bitrix\Main\ORM\Objectify\Collection|null fill($fields = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL) flag or array of field names
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty28_Collection wakeUp($data)
	 * @method \Bitrix\Main\ORM\Data\Result save($ignoreEvents = false)
	 * @method void offsetSet() ArrayAccess
	 * @method void offsetExists() ArrayAccess
	 * @method void offsetUnset() ArrayAccess
	 * @method void offsetGet() ArrayAccess
	 * @method void rewind() Iterator
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty28 current() Iterator
	 * @method mixed key() Iterator
	 * @method void next() Iterator
	 * @method bool valid() Iterator
	 * @method int count() Countable
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty28_Collection merge(?\Bitrix\Iblock\Elements\EO_IblockProperty28_Collection $collection)
	 * @method bool isEmpty()
	 * @method array collectValues(int $valuesType = \Bitrix\Main\ORM\Objectify\Values::ALL, int $fieldsMask = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL, bool $recursive = false)
	 */
	class EO_IblockProperty28_Collection implements \ArrayAccess, \Iterator, \Countable {
		/* @var \Bitrix\Iblock\Elements\IblockProperty28Table */
		static public $dataClass = '\Bitrix\Iblock\Elements\IblockProperty28Table';
	}
}
namespace Bitrix\Iblock\Elements {
	/**
	 * @method static EO_IblockProperty28_Query query()
	 * @method static EO_IblockProperty28_Result getByPrimary($primary, array $parameters = [])
	 * @method static EO_IblockProperty28_Result getById($id)
	 * @method static EO_IblockProperty28_Result getList(array $parameters = [])
	 * @method static EO_IblockProperty28_Entity getEntity()
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty28 createObject($setDefaultValues = true)
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty28_Collection createCollection()
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty28 wakeUpObject($row)
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty28_Collection wakeUpCollection($rows)
	 */
	class IblockProperty28Table extends \Bitrix\Main\ORM\Data\DataManager {}
	/**
	 * Common methods:
	 * ---------------
	 *
	 * @method EO_IblockProperty28_Result exec()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty28 fetchObject()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty28_Collection fetchCollection()
	 */
	class EO_IblockProperty28_Query extends \Bitrix\Main\ORM\Query\Query {}
	/**
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty28 fetchObject()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty28_Collection fetchCollection()
	 */
	class EO_IblockProperty28_Result extends \Bitrix\Main\ORM\Query\Result {}
	/**
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty28 createObject($setDefaultValues = true)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty28_Collection createCollection()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty28 wakeUpObject($row)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty28_Collection wakeUpCollection($rows)
	 */
	class EO_IblockProperty28_Entity extends \Bitrix\Main\ORM\Entity {}
}
/* ORMENTITYANNOTATION:Bitrix\Iblock\Elements\IblockProperty29Table */
namespace Bitrix\Iblock\Elements {
	/**
	 * EO_IblockProperty29
	 * @see \Bitrix\Iblock\Elements\IblockProperty29Table
	 *
	 * Custom methods:
	 * ---------------
	 *
	 * @method \int getIblockElementId()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty29 setIblockElementId(\int|\Bitrix\Main\DB\SqlExpression $iblockElementId)
	 * @method bool hasIblockElementId()
	 * @method bool isIblockElementIdFilled()
	 * @method bool isIblockElementIdChanged()
	 * @method \float getValue()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty29 setValue(\float|\Bitrix\Main\DB\SqlExpression $value)
	 * @method bool hasValue()
	 * @method bool isValueFilled()
	 * @method bool isValueChanged()
	 * @method \float remindActualValue()
	 * @method \float requireValue()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty29 resetValue()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty29 unsetValue()
	 * @method \float fillValue()
	 *
	 * Common methods:
	 * ---------------
	 *
	 * @property-read \Bitrix\Main\ORM\Entity $entity
	 * @property-read array $primary
	 * @property-read int $state @see \Bitrix\Main\ORM\Objectify\State
	 * @property-read \Bitrix\Main\Type\Dictionary $customData
	 * @property \Bitrix\Main\Authentication\Context $authContext
	 * @method mixed get($fieldName)
	 * @method mixed remindActual($fieldName)
	 * @method mixed require($fieldName)
	 * @method bool has($fieldName)
	 * @method bool isFilled($fieldName)
	 * @method bool isChanged($fieldName)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty29 set($fieldName, $value)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty29 reset($fieldName)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty29 unset($fieldName)
	 * @method void addTo($fieldName, $value)
	 * @method void removeFrom($fieldName, $value)
	 * @method void removeAll($fieldName)
	 * @method \Bitrix\Main\ORM\Data\Result delete()
	 * @method mixed fill($fields = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL) flag or array of field names
	 * @method mixed[] collectValues($valuesType = \Bitrix\Main\ORM\Objectify\Values::ALL, $fieldsMask = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL)
	 * @method \Bitrix\Main\ORM\Data\AddResult|\Bitrix\Main\ORM\Data\UpdateResult|\Bitrix\Main\ORM\Data\Result save()
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty29 wakeUp($data)
	 */
	class EO_IblockProperty29 {
		/* @var \Bitrix\Iblock\Elements\IblockProperty29Table */
		static public $dataClass = '\Bitrix\Iblock\Elements\IblockProperty29Table';
		/**
		 * @param bool|array $setDefaultValues
		 */
		public function __construct($setDefaultValues = true) {}
	}
}
namespace Bitrix\Iblock\Elements {
	/**
	 * EO_IblockProperty29_Collection
	 *
	 * Custom methods:
	 * ---------------
	 *
	 * @method \int[] getIblockElementIdList()
	 * @method \float[] getValueList()
	 * @method \float[] fillValue()
	 *
	 * Common methods:
	 * ---------------
	 *
	 * @property-read \Bitrix\Main\ORM\Entity $entity
	 * @method void add(\Bitrix\Iblock\Elements\EO_IblockProperty29 $object)
	 * @method bool has(\Bitrix\Iblock\Elements\EO_IblockProperty29 $object)
	 * @method bool hasByPrimary($primary)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty29 getByPrimary($primary)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty29[] getAll()
	 * @method bool remove(\Bitrix\Iblock\Elements\EO_IblockProperty29 $object)
	 * @method void removeByPrimary($primary)
	 * @method array|\Bitrix\Main\ORM\Objectify\Collection|null fill($fields = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL) flag or array of field names
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty29_Collection wakeUp($data)
	 * @method \Bitrix\Main\ORM\Data\Result save($ignoreEvents = false)
	 * @method void offsetSet() ArrayAccess
	 * @method void offsetExists() ArrayAccess
	 * @method void offsetUnset() ArrayAccess
	 * @method void offsetGet() ArrayAccess
	 * @method void rewind() Iterator
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty29 current() Iterator
	 * @method mixed key() Iterator
	 * @method void next() Iterator
	 * @method bool valid() Iterator
	 * @method int count() Countable
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty29_Collection merge(?\Bitrix\Iblock\Elements\EO_IblockProperty29_Collection $collection)
	 * @method bool isEmpty()
	 * @method array collectValues(int $valuesType = \Bitrix\Main\ORM\Objectify\Values::ALL, int $fieldsMask = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL, bool $recursive = false)
	 */
	class EO_IblockProperty29_Collection implements \ArrayAccess, \Iterator, \Countable {
		/* @var \Bitrix\Iblock\Elements\IblockProperty29Table */
		static public $dataClass = '\Bitrix\Iblock\Elements\IblockProperty29Table';
	}
}
namespace Bitrix\Iblock\Elements {
	/**
	 * @method static EO_IblockProperty29_Query query()
	 * @method static EO_IblockProperty29_Result getByPrimary($primary, array $parameters = [])
	 * @method static EO_IblockProperty29_Result getById($id)
	 * @method static EO_IblockProperty29_Result getList(array $parameters = [])
	 * @method static EO_IblockProperty29_Entity getEntity()
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty29 createObject($setDefaultValues = true)
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty29_Collection createCollection()
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty29 wakeUpObject($row)
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty29_Collection wakeUpCollection($rows)
	 */
	class IblockProperty29Table extends \Bitrix\Main\ORM\Data\DataManager {}
	/**
	 * Common methods:
	 * ---------------
	 *
	 * @method EO_IblockProperty29_Result exec()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty29 fetchObject()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty29_Collection fetchCollection()
	 */
	class EO_IblockProperty29_Query extends \Bitrix\Main\ORM\Query\Query {}
	/**
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty29 fetchObject()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty29_Collection fetchCollection()
	 */
	class EO_IblockProperty29_Result extends \Bitrix\Main\ORM\Query\Result {}
	/**
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty29 createObject($setDefaultValues = true)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty29_Collection createCollection()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty29 wakeUpObject($row)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty29_Collection wakeUpCollection($rows)
	 */
	class EO_IblockProperty29_Entity extends \Bitrix\Main\ORM\Entity {}
}
/* ORMENTITYANNOTATION:Bitrix\Iblock\Elements\IblockProperty30Table */
namespace Bitrix\Iblock\Elements {
	/**
	 * EO_IblockProperty30
	 * @see \Bitrix\Iblock\Elements\IblockProperty30Table
	 *
	 * Custom methods:
	 * ---------------
	 *
	 * @method \int getIblockElementId()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty30 setIblockElementId(\int|\Bitrix\Main\DB\SqlExpression $iblockElementId)
	 * @method bool hasIblockElementId()
	 * @method bool isIblockElementIdFilled()
	 * @method bool isIblockElementIdChanged()
	 * @method \float getValue()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty30 setValue(\float|\Bitrix\Main\DB\SqlExpression $value)
	 * @method bool hasValue()
	 * @method bool isValueFilled()
	 * @method bool isValueChanged()
	 * @method \float remindActualValue()
	 * @method \float requireValue()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty30 resetValue()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty30 unsetValue()
	 * @method \float fillValue()
	 *
	 * Common methods:
	 * ---------------
	 *
	 * @property-read \Bitrix\Main\ORM\Entity $entity
	 * @property-read array $primary
	 * @property-read int $state @see \Bitrix\Main\ORM\Objectify\State
	 * @property-read \Bitrix\Main\Type\Dictionary $customData
	 * @property \Bitrix\Main\Authentication\Context $authContext
	 * @method mixed get($fieldName)
	 * @method mixed remindActual($fieldName)
	 * @method mixed require($fieldName)
	 * @method bool has($fieldName)
	 * @method bool isFilled($fieldName)
	 * @method bool isChanged($fieldName)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty30 set($fieldName, $value)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty30 reset($fieldName)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty30 unset($fieldName)
	 * @method void addTo($fieldName, $value)
	 * @method void removeFrom($fieldName, $value)
	 * @method void removeAll($fieldName)
	 * @method \Bitrix\Main\ORM\Data\Result delete()
	 * @method mixed fill($fields = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL) flag or array of field names
	 * @method mixed[] collectValues($valuesType = \Bitrix\Main\ORM\Objectify\Values::ALL, $fieldsMask = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL)
	 * @method \Bitrix\Main\ORM\Data\AddResult|\Bitrix\Main\ORM\Data\UpdateResult|\Bitrix\Main\ORM\Data\Result save()
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty30 wakeUp($data)
	 */
	class EO_IblockProperty30 {
		/* @var \Bitrix\Iblock\Elements\IblockProperty30Table */
		static public $dataClass = '\Bitrix\Iblock\Elements\IblockProperty30Table';
		/**
		 * @param bool|array $setDefaultValues
		 */
		public function __construct($setDefaultValues = true) {}
	}
}
namespace Bitrix\Iblock\Elements {
	/**
	 * EO_IblockProperty30_Collection
	 *
	 * Custom methods:
	 * ---------------
	 *
	 * @method \int[] getIblockElementIdList()
	 * @method \float[] getValueList()
	 * @method \float[] fillValue()
	 *
	 * Common methods:
	 * ---------------
	 *
	 * @property-read \Bitrix\Main\ORM\Entity $entity
	 * @method void add(\Bitrix\Iblock\Elements\EO_IblockProperty30 $object)
	 * @method bool has(\Bitrix\Iblock\Elements\EO_IblockProperty30 $object)
	 * @method bool hasByPrimary($primary)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty30 getByPrimary($primary)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty30[] getAll()
	 * @method bool remove(\Bitrix\Iblock\Elements\EO_IblockProperty30 $object)
	 * @method void removeByPrimary($primary)
	 * @method array|\Bitrix\Main\ORM\Objectify\Collection|null fill($fields = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL) flag or array of field names
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty30_Collection wakeUp($data)
	 * @method \Bitrix\Main\ORM\Data\Result save($ignoreEvents = false)
	 * @method void offsetSet() ArrayAccess
	 * @method void offsetExists() ArrayAccess
	 * @method void offsetUnset() ArrayAccess
	 * @method void offsetGet() ArrayAccess
	 * @method void rewind() Iterator
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty30 current() Iterator
	 * @method mixed key() Iterator
	 * @method void next() Iterator
	 * @method bool valid() Iterator
	 * @method int count() Countable
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty30_Collection merge(?\Bitrix\Iblock\Elements\EO_IblockProperty30_Collection $collection)
	 * @method bool isEmpty()
	 * @method array collectValues(int $valuesType = \Bitrix\Main\ORM\Objectify\Values::ALL, int $fieldsMask = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL, bool $recursive = false)
	 */
	class EO_IblockProperty30_Collection implements \ArrayAccess, \Iterator, \Countable {
		/* @var \Bitrix\Iblock\Elements\IblockProperty30Table */
		static public $dataClass = '\Bitrix\Iblock\Elements\IblockProperty30Table';
	}
}
namespace Bitrix\Iblock\Elements {
	/**
	 * @method static EO_IblockProperty30_Query query()
	 * @method static EO_IblockProperty30_Result getByPrimary($primary, array $parameters = [])
	 * @method static EO_IblockProperty30_Result getById($id)
	 * @method static EO_IblockProperty30_Result getList(array $parameters = [])
	 * @method static EO_IblockProperty30_Entity getEntity()
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty30 createObject($setDefaultValues = true)
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty30_Collection createCollection()
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty30 wakeUpObject($row)
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty30_Collection wakeUpCollection($rows)
	 */
	class IblockProperty30Table extends \Bitrix\Main\ORM\Data\DataManager {}
	/**
	 * Common methods:
	 * ---------------
	 *
	 * @method EO_IblockProperty30_Result exec()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty30 fetchObject()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty30_Collection fetchCollection()
	 */
	class EO_IblockProperty30_Query extends \Bitrix\Main\ORM\Query\Query {}
	/**
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty30 fetchObject()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty30_Collection fetchCollection()
	 */
	class EO_IblockProperty30_Result extends \Bitrix\Main\ORM\Query\Result {}
	/**
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty30 createObject($setDefaultValues = true)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty30_Collection createCollection()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty30 wakeUpObject($row)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty30_Collection wakeUpCollection($rows)
	 */
	class EO_IblockProperty30_Entity extends \Bitrix\Main\ORM\Entity {}
}
/* ORMENTITYANNOTATION:Bitrix\Iblock\Elements\IblockProperty31Table */
namespace Bitrix\Iblock\Elements {
	/**
	 * EO_IblockProperty31
	 * @see \Bitrix\Iblock\Elements\IblockProperty31Table
	 *
	 * Custom methods:
	 * ---------------
	 *
	 * @method \int getIblockElementId()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty31 setIblockElementId(\int|\Bitrix\Main\DB\SqlExpression $iblockElementId)
	 * @method bool hasIblockElementId()
	 * @method bool isIblockElementIdFilled()
	 * @method bool isIblockElementIdChanged()
	 * @method \int getValue()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty31 setValue(\int|\Bitrix\Main\DB\SqlExpression $value)
	 * @method bool hasValue()
	 * @method bool isValueFilled()
	 * @method bool isValueChanged()
	 * @method \int remindActualValue()
	 * @method \int requireValue()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty31 resetValue()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty31 unsetValue()
	 * @method \int fillValue()
	 * @method \Bitrix\Iblock\Elements\EO_ElementParsers getElement()
	 * @method \Bitrix\Iblock\Elements\EO_ElementParsers remindActualElement()
	 * @method \Bitrix\Iblock\Elements\EO_ElementParsers requireElement()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty31 setElement(\Bitrix\Iblock\Elements\EO_ElementParsers $object)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty31 resetElement()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty31 unsetElement()
	 * @method bool hasElement()
	 * @method bool isElementFilled()
	 * @method bool isElementChanged()
	 * @method \Bitrix\Iblock\Elements\EO_ElementParsers fillElement()
	 *
	 * Common methods:
	 * ---------------
	 *
	 * @property-read \Bitrix\Main\ORM\Entity $entity
	 * @property-read array $primary
	 * @property-read int $state @see \Bitrix\Main\ORM\Objectify\State
	 * @property-read \Bitrix\Main\Type\Dictionary $customData
	 * @property \Bitrix\Main\Authentication\Context $authContext
	 * @method mixed get($fieldName)
	 * @method mixed remindActual($fieldName)
	 * @method mixed require($fieldName)
	 * @method bool has($fieldName)
	 * @method bool isFilled($fieldName)
	 * @method bool isChanged($fieldName)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty31 set($fieldName, $value)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty31 reset($fieldName)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty31 unset($fieldName)
	 * @method void addTo($fieldName, $value)
	 * @method void removeFrom($fieldName, $value)
	 * @method void removeAll($fieldName)
	 * @method \Bitrix\Main\ORM\Data\Result delete()
	 * @method mixed fill($fields = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL) flag or array of field names
	 * @method mixed[] collectValues($valuesType = \Bitrix\Main\ORM\Objectify\Values::ALL, $fieldsMask = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL)
	 * @method \Bitrix\Main\ORM\Data\AddResult|\Bitrix\Main\ORM\Data\UpdateResult|\Bitrix\Main\ORM\Data\Result save()
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty31 wakeUp($data)
	 */
	class EO_IblockProperty31 {
		/* @var \Bitrix\Iblock\Elements\IblockProperty31Table */
		static public $dataClass = '\Bitrix\Iblock\Elements\IblockProperty31Table';
		/**
		 * @param bool|array $setDefaultValues
		 */
		public function __construct($setDefaultValues = true) {}
	}
}
namespace Bitrix\Iblock\Elements {
	/**
	 * EO_IblockProperty31_Collection
	 *
	 * Custom methods:
	 * ---------------
	 *
	 * @method \int[] getIblockElementIdList()
	 * @method \int[] getValueList()
	 * @method \int[] fillValue()
	 * @method \Bitrix\Iblock\Elements\EO_ElementParsers[] getElementList()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty31_Collection getElementCollection()
	 * @method \Bitrix\Iblock\Elements\EO_ElementParsers_Collection fillElement()
	 *
	 * Common methods:
	 * ---------------
	 *
	 * @property-read \Bitrix\Main\ORM\Entity $entity
	 * @method void add(\Bitrix\Iblock\Elements\EO_IblockProperty31 $object)
	 * @method bool has(\Bitrix\Iblock\Elements\EO_IblockProperty31 $object)
	 * @method bool hasByPrimary($primary)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty31 getByPrimary($primary)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty31[] getAll()
	 * @method bool remove(\Bitrix\Iblock\Elements\EO_IblockProperty31 $object)
	 * @method void removeByPrimary($primary)
	 * @method array|\Bitrix\Main\ORM\Objectify\Collection|null fill($fields = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL) flag or array of field names
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty31_Collection wakeUp($data)
	 * @method \Bitrix\Main\ORM\Data\Result save($ignoreEvents = false)
	 * @method void offsetSet() ArrayAccess
	 * @method void offsetExists() ArrayAccess
	 * @method void offsetUnset() ArrayAccess
	 * @method void offsetGet() ArrayAccess
	 * @method void rewind() Iterator
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty31 current() Iterator
	 * @method mixed key() Iterator
	 * @method void next() Iterator
	 * @method bool valid() Iterator
	 * @method int count() Countable
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty31_Collection merge(?\Bitrix\Iblock\Elements\EO_IblockProperty31_Collection $collection)
	 * @method bool isEmpty()
	 * @method array collectValues(int $valuesType = \Bitrix\Main\ORM\Objectify\Values::ALL, int $fieldsMask = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL, bool $recursive = false)
	 */
	class EO_IblockProperty31_Collection implements \ArrayAccess, \Iterator, \Countable {
		/* @var \Bitrix\Iblock\Elements\IblockProperty31Table */
		static public $dataClass = '\Bitrix\Iblock\Elements\IblockProperty31Table';
	}
}
namespace Bitrix\Iblock\Elements {
	/**
	 * @method static EO_IblockProperty31_Query query()
	 * @method static EO_IblockProperty31_Result getByPrimary($primary, array $parameters = [])
	 * @method static EO_IblockProperty31_Result getById($id)
	 * @method static EO_IblockProperty31_Result getList(array $parameters = [])
	 * @method static EO_IblockProperty31_Entity getEntity()
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty31 createObject($setDefaultValues = true)
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty31_Collection createCollection()
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty31 wakeUpObject($row)
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty31_Collection wakeUpCollection($rows)
	 */
	class IblockProperty31Table extends \Bitrix\Main\ORM\Data\DataManager {}
	/**
	 * Common methods:
	 * ---------------
	 *
	 * @method EO_IblockProperty31_Result exec()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty31 fetchObject()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty31_Collection fetchCollection()
	 */
	class EO_IblockProperty31_Query extends \Bitrix\Main\ORM\Query\Query {}
	/**
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty31 fetchObject()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty31_Collection fetchCollection()
	 */
	class EO_IblockProperty31_Result extends \Bitrix\Main\ORM\Query\Result {}
	/**
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty31 createObject($setDefaultValues = true)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty31_Collection createCollection()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty31 wakeUpObject($row)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty31_Collection wakeUpCollection($rows)
	 */
	class EO_IblockProperty31_Entity extends \Bitrix\Main\ORM\Entity {}
}
/* ORMENTITYANNOTATION:Bitrix\Catalog\ProductTable */
namespace Bitrix\Catalog {
	/**
	 * EO_Product
	 * @see \Bitrix\Catalog\ProductTable
	 *
	 * Custom methods:
	 * ---------------
	 *
	 * @method \int getUfProductGroup()
	 * @method \int remindActualUfProductGroup()
	 * @method \int requireUfProductGroup()
	 * @method bool hasUfProductGroup()
	 * @method bool isUfProductGroupFilled()
	 * @method \Bitrix\Catalog\EO_Product unsetUfProductGroup()
	 * @method \int fillUfProductGroup()
	 * @method \Bitrix\Catalog\EO_Product setUfProductGroup(\int $ufProductGroup)
	 * @method bool isUfProductGroupChanged()
	 */
	class EO_Product {
		/* @var \Bitrix\Catalog\ProductTable */
		static public $dataClass = '\Bitrix\Catalog\ProductTable';
		/**
		 * @param bool|array $setDefaultValues
		 */
		public function __construct($setDefaultValues = true) {}
	}
}
namespace Bitrix\Catalog {
	/**
	 * EO_Product_Collection
	 *
	 * Custom methods:
	 * ---------------
	 *
	 * @method \int[] getUfProductGroupList()
	 * @method \int[] fillUfProductGroup()
	 */
	class EO_Product_Collection implements \ArrayAccess, \Iterator, \Countable {
		/* @var \Bitrix\Catalog\ProductTable */
		static public $dataClass = '\Bitrix\Catalog\ProductTable';
	}
}
/* ORMENTITYANNOTATION:Bitrix\Iblock\Elements\IblockProperty33Table */
namespace Bitrix\Iblock\Elements {
	/**
	 * EO_IblockProperty33
	 * @see \Bitrix\Iblock\Elements\IblockProperty33Table
	 *
	 * Custom methods:
	 * ---------------
	 *
	 * @method \int getIblockElementId()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty33 setIblockElementId(\int|\Bitrix\Main\DB\SqlExpression $iblockElementId)
	 * @method bool hasIblockElementId()
	 * @method bool isIblockElementIdFilled()
	 * @method bool isIblockElementIdChanged()
	 * @method \string getValue()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty33 setValue(\string|\Bitrix\Main\DB\SqlExpression $value)
	 * @method bool hasValue()
	 * @method bool isValueFilled()
	 * @method bool isValueChanged()
	 * @method \string remindActualValue()
	 * @method \string requireValue()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty33 resetValue()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty33 unsetValue()
	 * @method \string fillValue()
	 *
	 * Common methods:
	 * ---------------
	 *
	 * @property-read \Bitrix\Main\ORM\Entity $entity
	 * @property-read array $primary
	 * @property-read int $state @see \Bitrix\Main\ORM\Objectify\State
	 * @property-read \Bitrix\Main\Type\Dictionary $customData
	 * @property \Bitrix\Main\Authentication\Context $authContext
	 * @method mixed get($fieldName)
	 * @method mixed remindActual($fieldName)
	 * @method mixed require($fieldName)
	 * @method bool has($fieldName)
	 * @method bool isFilled($fieldName)
	 * @method bool isChanged($fieldName)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty33 set($fieldName, $value)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty33 reset($fieldName)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty33 unset($fieldName)
	 * @method void addTo($fieldName, $value)
	 * @method void removeFrom($fieldName, $value)
	 * @method void removeAll($fieldName)
	 * @method \Bitrix\Main\ORM\Data\Result delete()
	 * @method mixed fill($fields = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL) flag or array of field names
	 * @method mixed[] collectValues($valuesType = \Bitrix\Main\ORM\Objectify\Values::ALL, $fieldsMask = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL)
	 * @method \Bitrix\Main\ORM\Data\AddResult|\Bitrix\Main\ORM\Data\UpdateResult|\Bitrix\Main\ORM\Data\Result save()
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty33 wakeUp($data)
	 */
	class EO_IblockProperty33 {
		/* @var \Bitrix\Iblock\Elements\IblockProperty33Table */
		static public $dataClass = '\Bitrix\Iblock\Elements\IblockProperty33Table';
		/**
		 * @param bool|array $setDefaultValues
		 */
		public function __construct($setDefaultValues = true) {}
	}
}
namespace Bitrix\Iblock\Elements {
	/**
	 * EO_IblockProperty33_Collection
	 *
	 * Custom methods:
	 * ---------------
	 *
	 * @method \int[] getIblockElementIdList()
	 * @method \string[] getValueList()
	 * @method \string[] fillValue()
	 *
	 * Common methods:
	 * ---------------
	 *
	 * @property-read \Bitrix\Main\ORM\Entity $entity
	 * @method void add(\Bitrix\Iblock\Elements\EO_IblockProperty33 $object)
	 * @method bool has(\Bitrix\Iblock\Elements\EO_IblockProperty33 $object)
	 * @method bool hasByPrimary($primary)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty33 getByPrimary($primary)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty33[] getAll()
	 * @method bool remove(\Bitrix\Iblock\Elements\EO_IblockProperty33 $object)
	 * @method void removeByPrimary($primary)
	 * @method array|\Bitrix\Main\ORM\Objectify\Collection|null fill($fields = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL) flag or array of field names
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty33_Collection wakeUp($data)
	 * @method \Bitrix\Main\ORM\Data\Result save($ignoreEvents = false)
	 * @method void offsetSet() ArrayAccess
	 * @method void offsetExists() ArrayAccess
	 * @method void offsetUnset() ArrayAccess
	 * @method void offsetGet() ArrayAccess
	 * @method void rewind() Iterator
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty33 current() Iterator
	 * @method mixed key() Iterator
	 * @method void next() Iterator
	 * @method bool valid() Iterator
	 * @method int count() Countable
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty33_Collection merge(?\Bitrix\Iblock\Elements\EO_IblockProperty33_Collection $collection)
	 * @method bool isEmpty()
	 * @method array collectValues(int $valuesType = \Bitrix\Main\ORM\Objectify\Values::ALL, int $fieldsMask = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL, bool $recursive = false)
	 */
	class EO_IblockProperty33_Collection implements \ArrayAccess, \Iterator, \Countable {
		/* @var \Bitrix\Iblock\Elements\IblockProperty33Table */
		static public $dataClass = '\Bitrix\Iblock\Elements\IblockProperty33Table';
	}
}
namespace Bitrix\Iblock\Elements {
	/**
	 * @method static EO_IblockProperty33_Query query()
	 * @method static EO_IblockProperty33_Result getByPrimary($primary, array $parameters = [])
	 * @method static EO_IblockProperty33_Result getById($id)
	 * @method static EO_IblockProperty33_Result getList(array $parameters = [])
	 * @method static EO_IblockProperty33_Entity getEntity()
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty33 createObject($setDefaultValues = true)
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty33_Collection createCollection()
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty33 wakeUpObject($row)
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty33_Collection wakeUpCollection($rows)
	 */
	class IblockProperty33Table extends \Bitrix\Main\ORM\Data\DataManager {}
	/**
	 * Common methods:
	 * ---------------
	 *
	 * @method EO_IblockProperty33_Result exec()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty33 fetchObject()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty33_Collection fetchCollection()
	 */
	class EO_IblockProperty33_Query extends \Bitrix\Main\ORM\Query\Query {}
	/**
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty33 fetchObject()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty33_Collection fetchCollection()
	 */
	class EO_IblockProperty33_Result extends \Bitrix\Main\ORM\Query\Result {}
	/**
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty33 createObject($setDefaultValues = true)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty33_Collection createCollection()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty33 wakeUpObject($row)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty33_Collection wakeUpCollection($rows)
	 */
	class EO_IblockProperty33_Entity extends \Bitrix\Main\ORM\Entity {}
}
/* ORMENTITYANNOTATION:Bitrix\Iblock\Elements\IblockProperty32Table */
namespace Bitrix\Iblock\Elements {
	/**
	 * EO_IblockProperty32
	 * @see \Bitrix\Iblock\Elements\IblockProperty32Table
	 *
	 * Custom methods:
	 * ---------------
	 *
	 * @method \int getId()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty32 setId(\int|\Bitrix\Main\DB\SqlExpression $id)
	 * @method bool hasId()
	 * @method bool isIdFilled()
	 * @method bool isIdChanged()
	 * @method \int getIblockElementId()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty32 setIblockElementId(\int|\Bitrix\Main\DB\SqlExpression $iblockElementId)
	 * @method bool hasIblockElementId()
	 * @method bool isIblockElementIdFilled()
	 * @method bool isIblockElementIdChanged()
	 * @method \int remindActualIblockElementId()
	 * @method \int requireIblockElementId()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty32 resetIblockElementId()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty32 unsetIblockElementId()
	 * @method \int fillIblockElementId()
	 * @method \int getIblockPropertyId()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty32 setIblockPropertyId(\int|\Bitrix\Main\DB\SqlExpression $iblockPropertyId)
	 * @method bool hasIblockPropertyId()
	 * @method bool isIblockPropertyIdFilled()
	 * @method bool isIblockPropertyIdChanged()
	 * @method \int remindActualIblockPropertyId()
	 * @method \int requireIblockPropertyId()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty32 resetIblockPropertyId()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty32 unsetIblockPropertyId()
	 * @method \int fillIblockPropertyId()
	 * @method \int getValue()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty32 setValue(\int|\Bitrix\Main\DB\SqlExpression $value)
	 * @method bool hasValue()
	 * @method bool isValueFilled()
	 * @method bool isValueChanged()
	 * @method \int remindActualValue()
	 * @method \int requireValue()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty32 resetValue()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty32 unsetValue()
	 * @method \int fillValue()
	 * @method \Bitrix\Iblock\EO_PropertyEnumeration getItem()
	 * @method \Bitrix\Iblock\EO_PropertyEnumeration remindActualItem()
	 * @method \Bitrix\Iblock\EO_PropertyEnumeration requireItem()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty32 setItem(\Bitrix\Iblock\EO_PropertyEnumeration $object)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty32 resetItem()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty32 unsetItem()
	 * @method bool hasItem()
	 * @method bool isItemFilled()
	 * @method bool isItemChanged()
	 * @method \Bitrix\Iblock\EO_PropertyEnumeration fillItem()
	 * @method \string getIblockGenericValue()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty32 setIblockGenericValue(\string|\Bitrix\Main\DB\SqlExpression $iblockGenericValue)
	 * @method bool hasIblockGenericValue()
	 * @method bool isIblockGenericValueFilled()
	 * @method bool isIblockGenericValueChanged()
	 * @method \string remindActualIblockGenericValue()
	 * @method \string requireIblockGenericValue()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty32 resetIblockGenericValue()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty32 unsetIblockGenericValue()
	 * @method \string fillIblockGenericValue()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTickers getSrcElement()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTickers remindActualSrcElement()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTickers requireSrcElement()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty32 setSrcElement(\Bitrix\Iblock\Elements\EO_ElementTickers $object)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty32 resetSrcElement()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty32 unsetSrcElement()
	 * @method bool hasSrcElement()
	 * @method bool isSrcElementFilled()
	 * @method bool isSrcElementChanged()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTickers fillSrcElement()
	 *
	 * Common methods:
	 * ---------------
	 *
	 * @property-read \Bitrix\Main\ORM\Entity $entity
	 * @property-read array $primary
	 * @property-read int $state @see \Bitrix\Main\ORM\Objectify\State
	 * @property-read \Bitrix\Main\Type\Dictionary $customData
	 * @property \Bitrix\Main\Authentication\Context $authContext
	 * @method mixed get($fieldName)
	 * @method mixed remindActual($fieldName)
	 * @method mixed require($fieldName)
	 * @method bool has($fieldName)
	 * @method bool isFilled($fieldName)
	 * @method bool isChanged($fieldName)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty32 set($fieldName, $value)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty32 reset($fieldName)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty32 unset($fieldName)
	 * @method void addTo($fieldName, $value)
	 * @method void removeFrom($fieldName, $value)
	 * @method void removeAll($fieldName)
	 * @method \Bitrix\Main\ORM\Data\Result delete()
	 * @method mixed fill($fields = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL) flag or array of field names
	 * @method mixed[] collectValues($valuesType = \Bitrix\Main\ORM\Objectify\Values::ALL, $fieldsMask = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL)
	 * @method \Bitrix\Main\ORM\Data\AddResult|\Bitrix\Main\ORM\Data\UpdateResult|\Bitrix\Main\ORM\Data\Result save()
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty32 wakeUp($data)
	 */
	class EO_IblockProperty32 {
		/* @var \Bitrix\Iblock\Elements\IblockProperty32Table */
		static public $dataClass = '\Bitrix\Iblock\Elements\IblockProperty32Table';
		/**
		 * @param bool|array $setDefaultValues
		 */
		public function __construct($setDefaultValues = true) {}
	}
}
namespace Bitrix\Iblock\Elements {
	/**
	 * EO_IblockProperty32_Collection
	 *
	 * Custom methods:
	 * ---------------
	 *
	 * @method \int[] getIdList()
	 * @method \int[] getIblockElementIdList()
	 * @method \int[] fillIblockElementId()
	 * @method \int[] getIblockPropertyIdList()
	 * @method \int[] fillIblockPropertyId()
	 * @method \int[] getValueList()
	 * @method \int[] fillValue()
	 * @method \Bitrix\Iblock\EO_PropertyEnumeration[] getItemList()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty32_Collection getItemCollection()
	 * @method \Bitrix\Iblock\EO_PropertyEnumeration_Collection fillItem()
	 * @method \string[] getIblockGenericValueList()
	 * @method \string[] fillIblockGenericValue()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTickers[] getSrcElementList()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty32_Collection getSrcElementCollection()
	 * @method \Bitrix\Iblock\Elements\EO_ElementTickers_Collection fillSrcElement()
	 *
	 * Common methods:
	 * ---------------
	 *
	 * @property-read \Bitrix\Main\ORM\Entity $entity
	 * @method void add(\Bitrix\Iblock\Elements\EO_IblockProperty32 $object)
	 * @method bool has(\Bitrix\Iblock\Elements\EO_IblockProperty32 $object)
	 * @method bool hasByPrimary($primary)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty32 getByPrimary($primary)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty32[] getAll()
	 * @method bool remove(\Bitrix\Iblock\Elements\EO_IblockProperty32 $object)
	 * @method void removeByPrimary($primary)
	 * @method array|\Bitrix\Main\ORM\Objectify\Collection|null fill($fields = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL) flag or array of field names
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty32_Collection wakeUp($data)
	 * @method \Bitrix\Main\ORM\Data\Result save($ignoreEvents = false)
	 * @method void offsetSet() ArrayAccess
	 * @method void offsetExists() ArrayAccess
	 * @method void offsetUnset() ArrayAccess
	 * @method void offsetGet() ArrayAccess
	 * @method void rewind() Iterator
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty32 current() Iterator
	 * @method mixed key() Iterator
	 * @method void next() Iterator
	 * @method bool valid() Iterator
	 * @method int count() Countable
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty32_Collection merge(?\Bitrix\Iblock\Elements\EO_IblockProperty32_Collection $collection)
	 * @method bool isEmpty()
	 * @method array collectValues(int $valuesType = \Bitrix\Main\ORM\Objectify\Values::ALL, int $fieldsMask = \Bitrix\Main\ORM\Fields\FieldTypeMask::ALL, bool $recursive = false)
	 */
	class EO_IblockProperty32_Collection implements \ArrayAccess, \Iterator, \Countable {
		/* @var \Bitrix\Iblock\Elements\IblockProperty32Table */
		static public $dataClass = '\Bitrix\Iblock\Elements\IblockProperty32Table';
	}
}
namespace Bitrix\Iblock\Elements {
	/**
	 * @method static EO_IblockProperty32_Query query()
	 * @method static EO_IblockProperty32_Result getByPrimary($primary, array $parameters = [])
	 * @method static EO_IblockProperty32_Result getById($id)
	 * @method static EO_IblockProperty32_Result getList(array $parameters = [])
	 * @method static EO_IblockProperty32_Entity getEntity()
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty32 createObject($setDefaultValues = true)
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty32_Collection createCollection()
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty32 wakeUpObject($row)
	 * @method static \Bitrix\Iblock\Elements\EO_IblockProperty32_Collection wakeUpCollection($rows)
	 */
	class IblockProperty32Table extends \Bitrix\Main\ORM\Data\DataManager {}
	/**
	 * Common methods:
	 * ---------------
	 *
	 * @method EO_IblockProperty32_Result exec()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty32 fetchObject()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty32_Collection fetchCollection()
	 */
	class EO_IblockProperty32_Query extends \Bitrix\Main\ORM\Query\Query {}
	/**
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty32 fetchObject()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty32_Collection fetchCollection()
	 */
	class EO_IblockProperty32_Result extends \Bitrix\Main\ORM\Query\Result {}
	/**
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty32 createObject($setDefaultValues = true)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty32_Collection createCollection()
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty32 wakeUpObject($row)
	 * @method \Bitrix\Iblock\Elements\EO_IblockProperty32_Collection wakeUpCollection($rows)
	 */
	class EO_IblockProperty32_Entity extends \Bitrix\Main\ORM\Entity {}
}
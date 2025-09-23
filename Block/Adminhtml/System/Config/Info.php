<?php
// app/code/GhostFrog/Hub/Block/Adminhtml/System/Config/Info.php
declare(strict_types=1);

namespace GhostFrog\Hub\Block\Adminhtml\System\Config;

use Magento\Config\Block\System\Config\Form\Field;
use Magento\Framework\Data\Form\Element\AbstractElement;

class Info extends Field
{
    protected function _getElementHtml(AbstractElement $element)
    {
        return <<<HTML
<div style="border:1px solid #dcdcdc;padding:18px;border-radius:8px;background:#fafafa;line-height:1.6;">
  <div style="font-weight:600;font-size:17px;margin-bottom:8px;color:#222;">
    GhostFrog Hub – Help & Support
  </div>
  <div style="font-size:15px;color:#333;margin-bottom:12px;">
    The <strong>GhostFrog Hub</strong> extension is part of our toolkit of Magento modules, 
    built to simplify and enhance your store. We’re always improving our extensions and 
    welcome feedback from merchants and developers alike.
  </div>
  <div style="font-size:15px;color:#333;margin-bottom:10px;">
    <strong style="font-size:16px;">Need assistance?</strong><br/>
    If you run into issues, want a new feature, or need custom Magento development, 
    we’re here to help.
  </div>
  <div style="font-size:15px;color:#333;">
    📧 <a href="mailto:info@ghostfrog.co.uk">info@ghostfrog.co.uk</a><br/>
    🌐 <a href="https://ghostfrog.co.uk" target="_blank" rel="noopener">ghostfrog.co.uk</a>
  </div>
</div>
<style>
  #row_gf_about_info td.label{display:none;}
  #row_gf_about_info td.value{width:100%;padding:0;}
</style>
HTML;
    }

    protected function _isInheritCheckboxRequired(AbstractElement $element)
    {
        return false;
    }
}

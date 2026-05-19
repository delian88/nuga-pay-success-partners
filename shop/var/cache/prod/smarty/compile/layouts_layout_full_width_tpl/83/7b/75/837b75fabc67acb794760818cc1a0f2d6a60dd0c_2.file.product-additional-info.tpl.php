<?php
/* Smarty version 3.1.32, created on 2020-07-09 06:15:32
  from '/home/nugabest/public_html/shop/themes/classic/templates/catalog/_partials/product-additional-info.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.32',
  'unifunc' => 'content_5f06ee446f0061_48430793',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '837b75fabc67acb794760818cc1a0f2d6a60dd0c' => 
    array (
      0 => '/home/nugabest/public_html/shop/themes/classic/templates/catalog/_partials/product-additional-info.tpl',
      1 => 1531449108,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_5f06ee446f0061_48430793 (Smarty_Internal_Template $_smarty_tpl) {
?><div class="product-additional-info">
  <?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['hook'][0], array( array('h'=>'displayProductAdditionalInfo','product'=>$_smarty_tpl->tpl_vars['product']->value),$_smarty_tpl ) );?>

</div>
<?php }
}

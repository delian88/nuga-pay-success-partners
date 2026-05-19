<?php
/* Smarty version 3.1.32, created on 2020-07-10 15:30:52
  from '/home/nugabest/public_html/shop/themes/classic/templates/checkout/_partials/footer.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.32',
  'unifunc' => 'content_5f08c1ecc653f5_34367358',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'e96bdedf4a4ed369044168e2adab0c8e2a89b9a2' => 
    array (
      0 => '/home/nugabest/public_html/shop/themes/classic/templates/checkout/_partials/footer.tpl',
      1 => 1531449108,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_5f08c1ecc653f5_34367358 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_loadInheritance();
$_smarty_tpl->inheritance->init($_smarty_tpl, false);
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_10582259875f08c1ecc62456_32220562', 'footer');
?>

<?php }
/* {block 'footer'} */
class Block_10582259875f08c1ecc62456_32220562 extends Smarty_Internal_Block
{
public $subBlocks = array (
  'footer' => 
  array (
    0 => 'Block_10582259875f08c1ecc62456_32220562',
  ),
);
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>

<div class="text-sm-center">
  <?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['l'][0], array( array('s'=>'%copyright% %year% - Ecommerce software by %prestashop%','sprintf'=>array('%prestashop%'=>'PrestaShop™','%year%'=>date('Y'),'%copyright%'=>'©'),'d'=>'Shop.Theme.Global'),$_smarty_tpl ) );?>

</div>
<?php
}
}
/* {/block 'footer'} */
}

<?php
/* Smarty version 3.1.32, created on 2020-07-09 20:07:51
  from '/home/nugabest/public_html/shop/themes/classic/templates/index.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.32',
  'unifunc' => 'content_5f07b1579de395_59115787',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '15f6d5ac077fd6604aa5b58133b8500eb367ae4b' => 
    array (
      0 => '/home/nugabest/public_html/shop/themes/classic/templates/index.tpl',
      1 => 1531449108,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_5f07b1579de395_59115787 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_loadInheritance();
$_smarty_tpl->inheritance->init($_smarty_tpl, true);
?>


    <?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_1750263485f07b1579d8b25_82188114', 'page_content_container');
?>

<?php $_smarty_tpl->inheritance->endChild($_smarty_tpl, 'page.tpl');
}
/* {block 'page_content_top'} */
class Block_11785566395f07b1579d98d9_02601474 extends Smarty_Internal_Block
{
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
}
}
/* {/block 'page_content_top'} */
/* {block 'hook_home'} */
class Block_4976939675f07b1579db722_86897342 extends Smarty_Internal_Block
{
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>

            <?php echo $_smarty_tpl->tpl_vars['HOOK_HOME']->value;?>

          <?php
}
}
/* {/block 'hook_home'} */
/* {block 'page_content'} */
class Block_482574025f07b1579dab12_28567952 extends Smarty_Internal_Block
{
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>

          <?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_4976939675f07b1579db722_86897342', 'hook_home', $this->tplIndex);
?>

        <?php
}
}
/* {/block 'page_content'} */
/* {block 'page_content_container'} */
class Block_1750263485f07b1579d8b25_82188114 extends Smarty_Internal_Block
{
public $subBlocks = array (
  'page_content_container' => 
  array (
    0 => 'Block_1750263485f07b1579d8b25_82188114',
  ),
  'page_content_top' => 
  array (
    0 => 'Block_11785566395f07b1579d98d9_02601474',
  ),
  'page_content' => 
  array (
    0 => 'Block_482574025f07b1579dab12_28567952',
  ),
  'hook_home' => 
  array (
    0 => 'Block_4976939675f07b1579db722_86897342',
  ),
);
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>

      <section id="content" class="page-home">
        <?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_11785566395f07b1579d98d9_02601474', 'page_content_top', $this->tplIndex);
?>


        <?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_482574025f07b1579dab12_28567952', 'page_content', $this->tplIndex);
?>

      </section>
    <?php
}
}
/* {/block 'page_content_container'} */
}

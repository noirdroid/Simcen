<?php
/**
 * CakePHP(tm) : Rapid Development Framework (http://cakephp.org)
 * Copyright (c) Cake Software Foundation, Inc. (http://cakefoundation.org)
 *
 * Licensed under The MIT License
 * For full copyright and license information, please see the LICENSE.txt
 * Redistributions of files must retain the above copyright notice.
 *
 * @copyright     Copyright (c) Cake Software Foundation, Inc. (http://cakefoundation.org)
 * @link          http://cakephp.org CakePHP(tm) Project
 * @since         0.10.0
 * @license       http://www.opensource.org/licenses/mit-license.php MIT License
 */

$cakeDescription = 'CakePHP: the rapid development php framework';
?>
<!DOCTYPE html>
<html dir="ltr" lang="en-US"><head><!-- Created by Artisteer v4.1.0.59861 -->
    <meta charset="utf-8">
    <title>Control Hostales Cuba</title>
    <meta name="viewport" content="initial-scale = 1.0, maximum-scale = 1.0, user-scalable = no, width = device-width">

    <?= $this->Html->meta('icon') ?>

    <?= $this->Html->css(array('stylee.css', 'style.css', 'bootstrap.min', 'bootstrap-theme.min')) ?>
    <?= $this->Html->script(array('jquery.min','docs.min', 'bootstrap.min')) ?>
    <?= $this->Html->css('style.responsive.css') ?>

    <?= $this->fetch('meta') ?>
    <?= $this->fetch('css') ?>
    <?= $this->fetch('script') ?>
    <?= $this->fetch('jquery') ?>
    <?= $this->fetch('script1') ?>
    <?= $this->fetch('script.responsive') ?>

<style>.art-content .art-postcontent-0 .layout-item-0 { padding-right: 10px;padding-left: 10px;  }
.ie7 .art-post .art-layout-cell {border:none !important; padding:0 !important; }
.ie6 .art-post .art-layout-cell {border:none !important; padding:0 !important; }

</style></head>
<body>
    <div id="art-main">
<header class="art-header">


    <div class="art-shapes">
<div class="art-object792266407" data-left="10%"></div>

            </div>
</header>

<div class="art-sheet clearfix">
            <div class="art-layout-wrapper">
                <div class="art-content-layout">
                    <div class="art-content-layout-row">
                        <div class="art-layout-cell art-content">
                            <article class="art-post art-article">

   <div class="art-postcontent art-postcontent-0 clearfix">

       <div class="art-content-layout">
    <div class="art-content-layout-row">
    <div class="art-layout-cell" style="width: 15%" >
        <p><br></p>
    </div><div class="art-layout-cell" style="width: 34%" >

              <?= $this->Flash->render() ?>

              <?= $this->fetch('content') ?>
    </div><div class="art-layout-cell" style="width: 33%" >
        <p><br></p>
    </div>
    </div>
</div>
</div>


</article></div>
                    </div>
                </div>
            </div>
    </div>
<footer class="art-footer">
  <div class="art-footer-inner">
      <p>Copyright &COPY; 2018. IGI</p>
  </div>
</footer>

</div>


</body></html>
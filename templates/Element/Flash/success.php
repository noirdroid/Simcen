  <?= $this->Html->css('plugins/jquery-notific8/jquery.notific8.min.css') ?>
<?= $this->Html->css('plugins/bootstrap-toastr/toastr.min.css') ?>
<?php
if (!isset($params['escape']) || $params['escape'] !== false) {
    $message = h($message);
}
?>

<!-- END PAGE LEVEL PLUGINS -->
<div id="showtoast" >

</div>
<script>
    
     
  var UIToastr = function() {
    return{
        init: function() {
            
            $('#showtoast').show(function(event) {
            toastr.success('<?php echo $message ?>',toastr.options = {
        "closeButton": true,
        "debug": false,
        "positionClass": "toast-top-full-width",
        "onclick": null,
        "showDuration": "1000",
        "hideDuration": "1000",
        "timeOut": "5000",
        "extendedTimeOut": "1000000",
        "showEasing": "swing",
        "hideEasing": "linear",
        "showMethod": "fadeIn",
        "hideMethod": "fadeOut"
    });
            
            
        });
        }
    };
}();
jQuery(document).ready(function() {
    UIToastr.init()
});
    
    
    
//    
//    var UINotific8 = function () {
//
//    return {
//        //main function to initiate the module
//        init: function () {
//
//            
//                    $('#notific8_show').show(function(event) {
//                       $.notific8('zindex', 11500);
//                        $.notific8('<?php echo $message ?>', {
//                                theme: 'teal',
//                                sticky: false,
//                                horizontalEdge: 'top',
//                                verticalEdge: 'right'
//                            });
//                        
//                        $button.attr('disabled', 'disabled');
//                        
//                        setTimeout(function() {
//                            $button.removeAttr('disabled');
//                        }, 1000);
//
//                    });
//
//        }
//
//    };
//
//}();
//
//jQuery(document).ready(function() {    
//   UINotific8.init();
//});
</script>

<?= $this->Html->script('plugins/jquery-notific8/jquery.notific8.min.js'); ?> 
<!--          <?= $this->Html->script('scriptspages/ui-notific8.min.js'); ?>  -->


<?= $this->Html->script('plugins/bootstrap-toastr/toastr.min.js'); ?> 
<!-- <?= $this->Html->script('scriptspages/ui-toastr.min.js'); ?>  -->

<?php if (isset($_SESSION['msg'])): ?>
    <div style="padding:10px; margin:10px; border-radius:5px; 
                background-color:
                <?php
                switch ($_SESSION['msg_type']) {
                    case 'success': echo '#d4edda'; break; // green
                    case 'danger': echo '#f8d7da'; break;  // red
                    case 'warning': echo '#fff3cd'; break; // yellow
                    case 'info': echo '#d1ecf1'; break;    // blue
                }
                ?>;
                color:#000;">
        <?php echo $_SESSION['msg']; ?>
    </div>
    <?php unset($_SESSION['msg']); unset($_SESSION['msg_type']); ?>
<?php endif; ?>

<?php
/**
 * Hook: NetGSM Admin Panel JavaScript Enhancements
 *
 * 1. Add "Gönderilen SMS'ler" link to Logs sidebar
 *
 * File location: includes/extend/hooks/before_displayadminheader_98.php
 *
 * @package HostBill
 * @subpackage Extend
 * @version 1.0.0
 * @author Özkan Kutuk <ozkan@edsoft.net>
 * @copyright 2026 Özkan Kutuk
 * @license MIT
 */
?>
<script type="text/javascript">
document.addEventListener('DOMContentLoaded', function() {
    setTimeout(function() {
        var currentUrl = window.location.href;

        // ============================================
        // SMS Logs menu item for Logs pages
        // ============================================
        if (currentUrl.indexOf('cmd=logs') !== -1 ||
            currentUrl.indexOf('cmd=emails') !== -1 ||
            currentUrl.indexOf('cmd=gtwlog') !== -1 ||
            currentUrl.indexOf('cmd=queue') !== -1 ||
            currentUrl.indexOf('cmd=clientcredit') !== -1 ||
            currentUrl.indexOf('cmd=portal_notifications') !== -1) {

            if (!document.querySelector('a[href*="netgsm_smslogs"]')) {
                var leftNav = document.querySelector('td.leftNav');

                if (leftNav) {
                    var menuItem = document.createElement('a');
                    menuItem.href = '?cmd=netgsm_smslogs';
                    menuItem.className = 'tstyled';
                    menuItem.textContent = 'Gönderilen SMS\'ler';

                    var fileAccessLog = leftNav.querySelector('a[href*="fileaccess"]');
                    if (fileAccessLog) {
                        fileAccessLog.parentNode.insertBefore(menuItem, fileAccessLog.nextSibling);
                    } else {
                        leftNav.appendChild(menuItem);
                    }
                }
            }
        }
    }, 100);
});
</script>

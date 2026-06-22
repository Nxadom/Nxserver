<?php
// Force JavaScript MIME type before any output
header('Content-Type: application/javascript; charset=UTF-8');
header('Expires: ' . gmdate('D, d M Y H:i:s', time() + 3600) . ' GMT');
header('Cache-Control: public, max-age=3600');

// Basic messages for JavaScript functionality
$messages = [
    'strDoYouReally' => 'Do you really want to execute "%s"?',
    'strDropDatabaseStrongWarning' => 'You are about to DESTROY a complete database!',
    'strDatabaseRenameToSameName' => 'Cannot rename database to the same name. Change the name and try again',
    'strConfirm' => 'Confirm',
    'strError' => 'Error',
    'strSuccess' => 'Success',
    'strWarning' => 'Warning',
    'strLoading' => 'Loading...',
    'strProcessingRequest' => 'Processing request',
    'strErrorProcessingRequest' => 'Error processing request',
    'strGoBack' => 'Go back',
    'strReloadPage' => 'Reload page',
    'strInvalidResponse' => 'Invalid response',
];

// Output JavaScript
?>
// phpMyAdmin JavaScript messages
var Messages = <?php echo json_encode($messages, JSON_PRETTY_PRINT); ?>;

var Functions = {
    /**
     * Displays a confirmation box before executing the query
     *
     * @param {string} message Message to display
     * @param {Function} callback Callback function
     * @return {boolean} Always returns false
     */
    confirmQuery: function (message, callback) {
        if (confirm(message.replace(/%s/, message))) {
            if (typeof callback === 'function') {
                callback.call(this);
            }
        }
        return false;
    },

    /**
     * Shows warning for dropping a database
     *
     * @param {Function} callback Callback function
     * @return {boolean} Always returns false
     */
    confirmDropDatabase: function (callback) {
        if (confirm(Messages.strDropDatabaseStrongWarning)) {
            if (typeof callback === 'function') {
                callback.call(this);
            }
        }
        return false;
    },

    /**
     * Show error message
     *
     * @param {string} msg Message to show
     */
    showError: function (msg) {
        alert(Messages.strError + ': ' + msg);
    },

    /**
     * Show success message
     *
     * @param {string} msg Message to show
     */
    showSuccess: function (msg) {
        alert(Messages.strSuccess + ': ' + msg);
    }
};

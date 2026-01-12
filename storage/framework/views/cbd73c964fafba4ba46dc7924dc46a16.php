<?php
    // Get Sentry frontend settings
    $sentryFrontendEnabled = false;
    $sentryFrontendLoaderUrl = null;
    $sentryFrontendTracesSampleRate = 1.0;
    $sentryFrontendReplaysSessionSampleRate = 0.1;
    $sentryFrontendReplaysOnErrorSampleRate = 1.0;
    
    try {
        $sentryFrontendEnabled = \App\Models\AppSetting::getValue('sentry_frontend_enabled', false);
        $sentryFrontendLoaderUrl = \App\Models\AppSetting::getValue('sentry_frontend_loader_url');
        $sentryFrontendTracesSampleRate = (float) \App\Models\AppSetting::getValue('sentry_frontend_traces_sample_rate', 1.0);
        $sentryFrontendReplaysSessionSampleRate = (float) \App\Models\AppSetting::getValue('sentry_frontend_replays_session_sample_rate', 0.1);
        $sentryFrontendReplaysOnErrorSampleRate = (float) \App\Models\AppSetting::getValue('sentry_frontend_replays_on_error_sample_rate', 1.0);
    } catch (\Exception $e) {
        // Silently fail if database is not available
    }
?>

<?php if($sentryFrontendEnabled && !empty($sentryFrontendLoaderUrl)): ?>
<!-- Sentry Frontend Error Tracking -->
<script
  src="<?php echo e($sentryFrontendLoaderUrl); ?>"
  crossorigin="anonymous"
></script>

<script>
  Sentry.onLoad(function() {
    Sentry.init({
      // Tracing
      tracesSampleRate: <?php echo e($sentryFrontendTracesSampleRate); ?>,
      // Session Replay
      replaysSessionSampleRate: <?php echo e($sentryFrontendReplaysSessionSampleRate); ?>,
      replaysOnErrorSampleRate: <?php echo e($sentryFrontendReplaysOnErrorSampleRate); ?>,
    });
  });
</script>
<?php endif; ?>

<?php /**PATH C:\xampp\htdocs\SS_Data\resources\views/partials/sentry-frontend.blade.php ENDPATH**/ ?>
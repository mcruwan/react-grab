<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sentry Frontend Test</title>
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            margin: 0;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        .container {
            background: white;
            border-radius: 12px;
            padding: 40px;
            max-width: 500px;
            text-align: center;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
        }
        h1 {
            color: #1f2937;
            margin-bottom: 10px;
        }
        .status {
            font-size: 18px;
            margin: 20px 0;
            padding: 15px;
            border-radius: 8px;
        }
        .status.loading {
            background: #fef3c7;
            color: #92400e;
        }
        .status.success {
            background: #d1fae5;
            color: #065f46;
        }
        .status.error {
            background: #fee2e2;
            color: #991b1b;
        }
        .spinner {
            border: 3px solid #f3f3f3;
            border-top: 3px solid #3b82f6;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            animation: spin 1s linear infinite;
            margin: 20px auto;
        }
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        button {
            background: #3b82f6;
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 16px;
            margin-top: 20px;
        }
        button:hover {
            background: #2563eb;
        }
        .details {
            margin-top: 20px;
            text-align: left;
            background: #f9fafb;
            padding: 15px;
            border-radius: 6px;
            font-size: 14px;
            color: #6b7280;
        }
        .details strong {
            color: #1f2937;
        }
    </style>
    
    <!-- Sentry Loader Script -->
    <script
      src="{{ $sentryFrontendLoaderUrl }}"
      crossorigin="anonymous"
    ></script>

    <script>
      Sentry.onLoad(function() {
        Sentry.init({
          // Tracing
          tracesSampleRate: {{ $sentryFrontendTracesSampleRate }},
          // Session Replay
          replaysSessionSampleRate: {{ $sentryFrontendReplaysSessionSampleRate }},
          replaysOnErrorSampleRate: {{ $sentryFrontendReplaysOnErrorSampleRate }},
        });
        console.log('Sentry initialized for testing');
      });
    </script>
</head>
<body>
    <div class="container">
        <h1>🧪 Sentry Frontend Test</h1>
        <p style="color: #6b7280; margin-bottom: 30px;">Testing JavaScript error reporting</p>
        
        <div id="status" class="status loading">
            <div class="spinner"></div>
            <div>Loading Sentry SDK...</div>
        </div>
        
        <div id="details" class="details" style="display: none;"></div>
        
        <button onclick="window.close()" style="display: none;" id="closeBtn">Close Window</button>
    </div>

    <script>
        // Wait for Sentry to load
        setTimeout(function() {
            const statusEl = document.getElementById('status');
            const detailsEl = document.getElementById('details');
            const closeBtn = document.getElementById('closeBtn');
            
            if (typeof Sentry === 'undefined') {
                statusEl.className = 'status error';
                statusEl.innerHTML = '❌ Sentry SDK failed to load<br><small>Check your Loader URL configuration</small>';
                closeBtn.style.display = 'inline-block';
                return;
            }
            
            statusEl.className = 'status loading';
            statusEl.innerHTML = '📤 Sending test events to Sentry...';
            
            try {
                // 1. Send a test message
                Sentry.captureMessage('Frontend Test Message from SS Data - JavaScript SDK is working!', 'info');
                console.log('✓ Test message sent');
                
                // 2. Send a test exception
                try {
                    throw new Error('Frontend Test Exception - This is a test error from SS Data JavaScript SDK');
                } catch (e) {
                    Sentry.captureException(e);
                    console.log('✓ Test exception sent');
                }
                
                // 3. Send a test metric (if available)
                if (Sentry.metrics) {
                    Sentry.metrics.count('frontend_test_counter', 1);
                    console.log('✓ Test metric sent');
                }
                
                // 4. Create a test span for performance tracking
                if (Sentry.startSpan) {
                    Sentry.startSpan({
                        op: 'test.operation',
                        name: 'Frontend Test Span',
                    }, () => {
                        console.log('✓ Test span created');
                    });
                }
                
                // Show success
                statusEl.className = 'status success';
                statusEl.innerHTML = '✅ Test events sent successfully!';
                
                detailsEl.style.display = 'block';
                detailsEl.innerHTML = `
                    <strong>Events sent:</strong><br>
                    • 1 test message (info level)<br>
                    • 1 test exception<br>
                    • 1 performance span<br>
                    ${Sentry.metrics ? '• 1 test metric<br>' : ''}
                    <br>
                    <strong>Next steps:</strong><br>
                    1. Go to your <a href="https://sentry.io" target="_blank" style="color: #3b82f6;">Sentry dashboard</a><br>
                    2. Check the "Issues" section<br>
                    3. Events should appear within 5-10 seconds
                `;
                
                closeBtn.style.display = 'inline-block';
                
            } catch (error) {
                statusEl.className = 'status error';
                statusEl.innerHTML = '❌ Error sending test events:<br><small>' + error.message + '</small>';
                closeBtn.style.display = 'inline-block';
                console.error('Test failed:', error);
            }
        }, 2000); // Wait 2 seconds for Sentry to initialize
    </script>
</body>
</html>


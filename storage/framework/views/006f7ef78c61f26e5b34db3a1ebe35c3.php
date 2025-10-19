<div>

</div>
<script type="module">
    import { initializeApp } from 'https://www.gstatic.com/firebasejs/10.12.2/firebase-app.js'
    import {getMessaging, onMessage, getToken} from "https://www.gstatic.com/firebasejs/10.12.2/firebase-messaging.js";

    const firebaseConfig = {
        apiKey: "<?php echo e(config('filament-fcm.project.apiKey')); ?>",
        authDomain: "<?php echo e(config('filament-fcm.project.authDomain')); ?>",
        databaseURL: "<?php echo e(config('filament-fcm.project.databaseURL')); ?>",
        projectId: "<?php echo e(config('filament-fcm.project.projectId')); ?>",
        storageBucket: "<?php echo e(config('filament-fcm.project.storageBucket')); ?>",
        messagingSenderId: "<?php echo e(config('filament-fcm.project.messagingSenderId')); ?>",
        appId: "<?php echo e(config('filament-fcm.project.appId')); ?>",
        measurementId: "<?php echo e(config('filament-fcm.project.measurementId')); ?>",
    };
    const app = initializeApp(firebaseConfig);
    const messaging = getMessaging(app);
    Notification.requestPermission().then((permission) => {
        if (permission === "granted") {
            if ("serviceWorker" in navigator) {
                navigator.serviceWorker
                    .register("/firebase-messaging-sw.js");
            }
            navigator.serviceWorker.getRegistration().then(async (reg) => {
                let token = await getToken(messaging, {vapidKey: "<?php echo e(config('filament-fcm.vapid')); ?>"});
                Livewire.dispatch('fcm-token', { token: token });


                onMessage(messaging, (payload) => {
                    Livewire.dispatch('fcm-notification', {data: payload})
                    // push notification can send event.data.json() as well
                    const options = {
                        body: payload.data.body,
                        icon: payload.data.image,
                        tag: "alert",
                    };
                    let notification = reg.showNotification(
                        payload.data.title,
                        options
                    );
                    // link to page on clicking the notification
                    notification.onclick = (payload) => {
                        window.open(payload.data.url);
                    };
                });
            });
        }

    });

</script>
<?php /**PATH C:\xampp\htdocs\madadsoft\vendor\tomatophp\filament-fcm\resources\views\firebase-base.blade.php ENDPATH**/ ?>
import { useEffect, useRef, useState } from 'react';
import { BackHandler, Linking, Platform, Pressable, StatusBar, StyleSheet, Text, View } from 'react-native';
import * as Notifications from 'expo-notifications';
import { WebView, type WebViewMessageEvent } from 'react-native-webview';

type Reminder = {
  day: number;
  at: number;
};

type NativeMessage = {
  type: string;
  reminders?: unknown;
};

const calendarUrl = process.env.EXPO_PUBLIC_CALENDAR_URL?.trim();
const notificationChannelId = 'calendar-reminders';

Notifications.setNotificationHandler({
  handleNotification: async () => ({
    shouldShowBanner: true,
    shouldShowList: true,
    shouldPlaySound: true,
    shouldSetBadge: false,
  }),
});

function isRecord(value: unknown): value is Record<string, unknown> {
  return typeof value === 'object' && value !== null;
}

function isLocalDevelopmentHost(hostname: string): boolean {
  return hostname === 'localhost' ||
    hostname === '127.0.0.1' ||
    /^10\.\d{1,3}\.\d{1,3}\.\d{1,3}$/.test(hostname) ||
    /^192\.168\.\d{1,3}\.\d{1,3}$/.test(hostname) ||
    /^172\.(1[6-9]|2\d|3[01])\.\d{1,3}\.\d{1,3}$/.test(hostname);
}

function isAllowedCalendarUrl(value: string | undefined): value is string {
  if (!value) return false;

  try {
    const url = new URL(value);
    return url.protocol === 'https:' ||
      (url.protocol === 'http:' && isLocalDevelopmentHost(url.hostname));
  } catch {
    return false;
  }
}

function parseReminders(value: unknown): Reminder[] | null {
  if (!Array.isArray(value)) return null;

  const reminders: Reminder[] = [];
  for (const item of value) {
    if (!isRecord(item) ||
      typeof item.day !== 'number' ||
      !Number.isInteger(item.day) ||
      item.day < 1 ||
      item.day > 31 ||
      typeof item.at !== 'number' ||
      !Number.isFinite(item.at)) {
      return null;
    }

    reminders.push({ day: item.day, at: item.at });
  }

  return reminders;
}

export default function App() {
  const webView = useRef<WebView<{}>>(null);
  const [canGoBack, setCanGoBack] = useState(false);
  const [loadError, setLoadError] = useState<string | null>(null);

  useEffect(() => {
    const subscription = BackHandler.addEventListener('hardwareBackPress', () => {
      if (!canGoBack) return false;
      webView.current?.goBack();
      return true;
    });

    return () => subscription.remove();
  }, [canGoBack]);

  function reportReminderResult(success: boolean, message: string) {
    const result = JSON.stringify({ success, message }).replace(/</g, '\\u003c');
    webView.current?.injectJavaScript(
      `window.calendarNativeReminderResult && window.calendarNativeReminderResult(${result}); true;`,
    );
  }

  async function activateLocalReminders(reminders: Reminder[]) {
    try {
      if (Platform.OS === 'android') {
        await Notifications.setNotificationChannelAsync(notificationChannelId, {
          name: 'Sorpresas de diciembre',
          importance: Notifications.AndroidImportance.HIGH,
          vibrationPattern: [0, 250, 250, 250],
          lightColor: '#ce8580',
          sound: 'default',
        });
      }

      let permission = await Notifications.getPermissionsAsync();
      if (!permission.granted) {
        permission = await Notifications.requestPermissionsAsync();
      }

      if (!permission.granted) {
        reportReminderResult(false, 'Permite las notificaciones en los ajustes del teléfono para recibir los avisos.');
        return;
      }

      const currentNotifications = await Notifications.getAllScheduledNotificationsAsync();
      const existingReminders = currentNotifications.filter(
        (notification) => notification.content.data?.calendarReminder === true,
      );
      await Promise.all(
        existingReminders.map((notification) =>
          Notifications.cancelScheduledNotificationAsync(notification.identifier),
        ),
      );

      for (const reminder of reminders) {
        await Notifications.scheduleNotificationAsync({
          content: {
            title: `Ya puedes abrir el día ${reminder.day} ♡`,
            body: 'Tu siguiente sorpresa de diciembre te está esperando.',
            sound: 'default',
            data: { calendarReminder: true, day: reminder.day },
          },
          trigger: {
            type: Notifications.SchedulableTriggerInputTypes.DATE,
            date: reminder.at,
            channelId: notificationChannelId,
          },
        });
      }

      reportReminderResult(
        true,
        `Programé ${reminders.length} avisos en este teléfono. Llegarán aunque cierres la app.`,
      );
    } catch (error) {
      const message = error instanceof Error ? error.message : 'Error inesperado al programar los avisos.';
      console.error('No se pudieron programar las notificaciones locales:', error);
      reportReminderResult(false, `No se pudieron programar los avisos: ${message}`);
    }
  }

  function handleWebMessage(event: WebViewMessageEvent) {
    let message: unknown;
    try {
      message = JSON.parse(event.nativeEvent.data);
    } catch (error) {
      console.warn('Se ignoró un mensaje inválido recibido desde el calendario.', error);
      return;
    }

    if (!isRecord(message) || message.type !== 'calendar:activate-reminders') return;

    const reminders = parseReminders(message.reminders);
    if (reminders === null) {
      reportReminderResult(false, 'No se pudo leer el calendario de avisos. Recarga la página e inténtalo otra vez.');
      return;
    }

    void activateLocalReminders(reminders);
  }

  function openExternalPage(url: string) {
    void Linking.openURL(url).catch((error: unknown) => {
      console.error('No se pudo abrir el enlace externo:', error);
    });
  }

  function handleNavigationRequest(url: string, calendarOrigin: string): boolean {
    try {
      const destination = new URL(url, calendarUrl);
      if (destination.origin === calendarOrigin || destination.protocol === 'about:') return true;
      if (destination.protocol === 'https:' || destination.protocol === 'http:') {
        openExternalPage(destination.toString());
      }
    } catch (error) {
      console.warn('Se bloqueó una navegación con una dirección inválida.', error);
    }

    return false;
  }

  if (!isAllowedCalendarUrl(calendarUrl)) {
    return (
      <View style={styles.root}>
        <StatusBar barStyle="light-content" />
        <View style={styles.setupCard}>
          <Text style={styles.heart}>♡</Text>
          <Text style={styles.title}>Para Carolina</Text>
          <Text style={styles.subtitle}>Un pequeño universo hecho solo para ti.</Text>
          <Text style={styles.body}>
            La app Expo está lista. Para abrir el calendario, configura
            {' '}EXPO_PUBLIC_CALENDAR_URL con la dirección HTTPS del sitio.
          </Text>
          <Text style={styles.note}>
            Para probar en la red local, usa la dirección IP de tu computadora y conecta ambos dispositivos al mismo Wi-Fi.
          </Text>
        </View>
      </View>
    );
  }

  const calendarOrigin = new URL(calendarUrl).origin;

  return (
    <View style={styles.root}>
      <StatusBar barStyle="light-content" />
      <WebView<{}>
        ref={webView}
        source={{ uri: calendarUrl }}
        javaScriptEnabled
        domStorageEnabled
        sharedCookiesEnabled
        thirdPartyCookiesEnabled
        setSupportMultipleWindows={false}
        startInLoadingState
        renderLoading={() => (
          <View style={styles.loading}>
            <Text style={styles.heart}>♡</Text>
            <Text style={styles.loadingText}>Preparando una sorpresa para ti…</Text>
          </View>
        )}
        onMessage={handleWebMessage}
        onNavigationStateChange={(state) => setCanGoBack(state.canGoBack)}
        onLoadStart={() => setLoadError(null)}
        onError={() => setLoadError('No se pudo cargar el calendario. Revisa tu conexión a internet e inténtalo de nuevo.')}
        onOpenWindow={(event) => openExternalPage(event.nativeEvent.targetUrl)}
        onShouldStartLoadWithRequest={(request) =>
          handleNavigationRequest(request.url, calendarOrigin)
        }
      />
      {loadError && (
        <View style={styles.errorOverlay}>
          <Text style={styles.title}>No hay conexión</Text>
          <Text style={styles.body}>{loadError}</Text>
          <Pressable
            accessibilityRole="button"
            onPress={() => webView.current?.reload()}
            style={styles.retryButton}
          >
            <Text style={styles.retryText}>Intentar de nuevo</Text>
          </Pressable>
        </View>
      )}
    </View>
  );
}

const styles = StyleSheet.create({
  root: {
    flex: 1,
    backgroundColor: '#17251f',
    paddingTop: Platform.OS === 'android' ? (StatusBar.currentHeight ?? 0) : 0,
  },
  setupCard: {
    flex: 1,
    justifyContent: 'center',
    paddingHorizontal: 30,
    paddingBottom: 30,
  },
  heart: {
    color: '#ce8580',
    fontSize: 44,
    textAlign: 'center',
  },
  title: {
    color: '#f8f2e7',
    fontFamily: 'serif',
    fontSize: 32,
    textAlign: 'center',
  },
  subtitle: {
    color: '#d5b17b',
    fontSize: 15,
    marginTop: 10,
    textAlign: 'center',
  },
  body: {
    color: '#f8f2e7',
    fontSize: 15,
    lineHeight: 23,
    marginTop: 28,
    textAlign: 'center',
  },
  note: {
    color: '#c5c7bb',
    fontSize: 13,
    lineHeight: 20,
    marginTop: 18,
    textAlign: 'center',
  },
  loading: {
    ...StyleSheet.absoluteFill,
    alignItems: 'center',
    justifyContent: 'center',
    backgroundColor: '#17251f',
  },
  loadingText: {
    color: '#f8f2e7',
    fontSize: 15,
    marginTop: 12,
  },
  errorOverlay: {
    ...StyleSheet.absoluteFill,
    alignItems: 'center',
    justifyContent: 'center',
    paddingHorizontal: 28,
    backgroundColor: '#17251f',
  },
  retryButton: {
    borderColor: '#d5b17b',
    borderWidth: 1,
    marginTop: 24,
    paddingHorizontal: 22,
    paddingVertical: 12,
  },
  retryText: {
    color: '#f8f2e7',
    fontWeight: '600',
  },
});

import React, { useEffect, useMemo, useState } from 'react';
import {
  ActivityIndicator,
  BackHandler,
  FlatList,
  Pressable,
  SafeAreaView,
  StyleSheet,
  Text,
  TextInput,
  View,
} from 'react-native';
import { StatusBar } from 'expo-status-bar';
import { WebView } from 'react-native-webview';
import { SITE_URL } from './config';

const COLORS = {
  primary: '#3b2a6b',
  bg: '#f5f3fa',
  card: '#ffffff',
  text: '#222222',
  muted: '#777777',
};

export default function App() {
  const [churches, setChurches] = useState([]);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState(null);
  const [query, setQuery] = useState('');
  const [active, setActive] = useState(null); // church object when portal is open

  useEffect(() => {
    loadChurches();
  }, []);

  // Android back button: close portal first, then exit app.
  useEffect(() => {
    const sub = BackHandler.addEventListener('hardwareBackPress', () => {
      if (active) {
        setActive(null);
        return true;
      }
      return false;
    });
    return () => sub.remove();
  }, [active]);

  async function loadChurches() {
    setLoading(true);
    setError(null);
    try {
      const res = await fetch(SITE_URL + 'churches.json', { cache: 'no-store' });
      if (!res.ok) throw new Error('HTTP ' + res.status);
      const data = await res.json();
      setChurches(
        data.map((c) => ({
          name: c.name,
          url: SITE_URL + (c.path.endsWith('/') ? c.path : c.path + '/'),
          type: c.type || 'church',
        }))
      );
    } catch (e) {
      setError('Could not load the church list. Check your internet connection and the site address in config.js.');
    } finally {
      setLoading(false);
    }
  }

  const filtered = useMemo(() => {
    const q = query.trim().toLowerCase();
    return churches
      .filter((c) => c.name.toLowerCase().includes(q))
      .sort((a, b) => a.name.localeCompare(b.name));
  }, [churches, query]);

  if (active) {
    return (
      <SafeAreaView style={styles.safe}>
        <StatusBar style="light" backgroundColor={COLORS.primary} />
        <View style={styles.portalBar}>
          <Pressable onPress={() => setActive(null)} hitSlop={10}>
            <Text style={styles.backText}>‹ Back</Text>
          </Pressable>
          <Text style={styles.portalTitle} numberOfLines={1}>{active.name}</Text>
        </View>
        <WebView
          source={{ uri: active.url }}
          startInLoadingState
          renderLoading={() => (
            <View style={styles.center}>
              <ActivityIndicator size="large" color={COLORS.primary} />
            </View>
          )}
          style={{ flex: 1 }}
        />
      </SafeAreaView>
    );
  }

  return (
    <SafeAreaView style={styles.safe}>
      <StatusBar style="light" backgroundColor={COLORS.primary} />
      <View style={styles.header}>
        <Text style={styles.title}>Find Your Church</Text>
        <TextInput
          style={styles.search}
          placeholder="Enter church name..."
          placeholderTextColor="#999"
          value={query}
          onChangeText={setQuery}
          autoCapitalize="none"
          autoCorrect={false}
          clearButtonMode="while-editing"
        />
      </View>

      {loading ? (
        <View style={styles.center}>
          <ActivityIndicator size="large" color={COLORS.primary} />
        </View>
      ) : error ? (
        <View style={styles.center}>
          <Text style={styles.msg}>{error}</Text>
          <Pressable style={styles.retry} onPress={loadChurches}>
            <Text style={styles.retryText}>Try again</Text>
          </Pressable>
        </View>
      ) : (
        <FlatList
          data={filtered}
          keyExtractor={(item) => item.url}
          contentContainerStyle={{ padding: 12 }}
          ListEmptyComponent={
            <Text style={styles.msg}>
              {churches.length === 0 ? 'No churches listed yet.' : 'No church matches that name.'}
            </Text>
          }
          renderItem={({ item }) => (
            <Pressable
              style={({ pressed }) => [styles.card, pressed && { opacity: 0.7 }]}
              onPress={() => setActive(item)}
            >
              <Text style={styles.cardTitle}>{item.name}</Text>
              {item.type === 'radio' ? <Text style={styles.cardSub}>Radio station</Text> : null}
            </Pressable>
          )}
        />
      )}
    </SafeAreaView>
  );
}

const styles = StyleSheet.create({
  safe: { flex: 1, backgroundColor: COLORS.bg },
  header: { backgroundColor: COLORS.primary, padding: 16, paddingBottom: 14 },
  title: { color: '#fff', fontSize: 20, fontWeight: '700', marginBottom: 10 },
  search: {
    backgroundColor: '#fff',
    borderRadius: 10,
    paddingHorizontal: 14,
    paddingVertical: 10,
    fontSize: 16,
    color: COLORS.text,
  },
  card: {
    backgroundColor: COLORS.card,
    borderRadius: 12,
    padding: 16,
    marginBottom: 10,
    shadowColor: '#000',
    shadowOpacity: 0.08,
    shadowRadius: 3,
    shadowOffset: { width: 0, height: 1 },
    elevation: 2,
  },
  cardTitle: { fontSize: 16, fontWeight: '600', color: COLORS.text },
  cardSub: { fontSize: 13, color: COLORS.muted, marginTop: 2 },
  center: { flex: 1, alignItems: 'center', justifyContent: 'center', padding: 24 },
  msg: { textAlign: 'center', color: COLORS.muted, padding: 24, fontSize: 15 },
  retry: { marginTop: 12, backgroundColor: COLORS.primary, paddingHorizontal: 20, paddingVertical: 10, borderRadius: 8 },
  retryText: { color: '#fff', fontWeight: '600' },
  portalBar: {
    backgroundColor: COLORS.primary,
    flexDirection: 'row',
    alignItems: 'center',
    paddingHorizontal: 14,
    paddingVertical: 12,
    gap: 14,
  },
  backText: { color: '#fff', fontSize: 16, fontWeight: '600' },
  portalTitle: { color: '#fff', fontSize: 16, flex: 1 },
});

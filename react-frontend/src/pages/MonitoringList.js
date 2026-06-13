import React, { useState, useEffect } from 'react';
import axios from 'axios';
import { API_BASE } from '../App';

const statusColor = { Aman: '#d1fae5', Waspada: '#fef3c7', Bahaya: '#fee2e2' };
const statusText = { Aman: '#065f46', Waspada: '#92400e', Bahaya: '#991b1b' };
const statusDot = { Aman: '#10b981', Waspada: '#f59e0b', Bahaya: '#ef4444' };

const s = {
  header: { display: 'flex', justifyContent: 'space-between', alignItems: 'flex-start', marginBottom: 24, flexWrap: 'wrap', gap: 12 },
  title: { fontSize: 22, fontWeight: 800, margin: 0 },
  sub: { fontSize: 13, color: '#6b7280', marginTop: 4 },
  stats: { display: 'grid', gridTemplateColumns: 'repeat(auto-fill, minmax(200px, 1fr))', gap: 16, marginBottom: 24 },
  statCard: (color) => ({
    background: '#fff', borderRadius: 14, padding: '20px 24px',
    boxShadow: '0 4px 20px rgba(26,86,219,0.08)', border: '1px solid #e5e7eb',
  }),
  statIcon: (bg, color) => ({
    width: 44, height: 44, background: bg, borderRadius: 12,
    display: 'flex', alignItems: 'center', justifyContent: 'center', fontSize: 18, color, marginBottom: 12,
  }),
  statVal: { fontSize: 28, fontWeight: 800, lineHeight: 1 },
  statLabel: { fontSize: 13, color: '#6b7280', marginTop: 4 },
  card: { background: '#fff', borderRadius: 14, boxShadow: '0 4px 20px rgba(26,86,219,0.08)', border: '1px solid #e5e7eb', overflow: 'hidden' },
  cardHeader: { padding: '18px 24px', borderBottom: '1px solid #e5e7eb', display: 'flex', alignItems: 'center', justifyContent: 'space-between' },
  table: { width: '100%', borderCollapse: 'collapse', fontSize: 14 },
  th: { background: '#f8fafc', padding: '12px 16px', textAlign: 'left', fontSize: 11, fontWeight: 700, textTransform: 'uppercase', letterSpacing: 0.5, color: '#6b7280', whiteSpace: 'nowrap' },
  td: { padding: '14px 16px', borderBottom: '1px solid #e5e7eb', verticalAlign: 'middle' },
  badge: (status) => ({
    display: 'inline-flex', alignItems: 'center', gap: 6, padding: '4px 12px',
    borderRadius: 20, fontSize: 12, fontWeight: 700,
    background: statusColor[status] || '#f3f4f6', color: statusText[status] || '#374151',
  }),
  dot: (status) => ({ width: 7, height: 7, borderRadius: '50%', background: statusDot[status] || '#9ca3af', display: 'inline-block' }),
  editBtn: { background: '#fef3c7', color: '#92400e', border: 'none', borderRadius: 7, padding: '6px 12px', cursor: 'pointer', fontWeight: 700, fontSize: 13, marginRight: 8 },
  delBtn: { background: '#fee2e2', color: '#991b1b', border: 'none', borderRadius: 7, padding: '6px 12px', cursor: 'pointer', fontWeight: 700, fontSize: 13 },
  empty: { padding: '60px 20px', textAlign: 'center', color: '#9ca3af' },
  loader: { padding: '60px 20px', textAlign: 'center', color: '#6b7280' },
  alert: (type) => ({
    padding: '14px 18px', borderRadius: 10, marginBottom: 20,
    background: type === 'success' ? '#d1fae5' : '#fee2e2',
    color: type === 'success' ? '#065f46' : '#991b1b', fontWeight: 600, fontSize: 14,
  }),
};

export default function MonitoringList({ onEdit, onAdd }) {
  const [data, setData] = useState([]);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState('');
  const [success, setSuccess] = useState('');

  const load = async () => {
    try {
      setLoading(true);
      const res = await axios.get(`${API_BASE}/monitoring`);
      setData(res.data.data || []);
    } catch (e) {
      setError('Gagal memuat data. Pastikan server PHP berjalan di localhost/smartflood_sensor.');
    } finally {
      setLoading(false);
    }
  };

  useEffect(() => { load(); }, []);

  const handleDelete = async (id, lokasi) => {
    if (!window.confirm(`Hapus data monitoring "${lokasi}"?`)) return;
    try {
      await axios.delete(`${API_BASE}/monitoring/${id}`);
      setSuccess('Data berhasil dihapus!');
      load();
      setTimeout(() => setSuccess(''), 3000);
    } catch {
      setError('Gagal menghapus data.');
      setTimeout(() => setError(''), 3000);
    }
  };

  const stats = {
    total: data.length,
    aman: data.filter(d => d.status_banjir === 'Aman').length,
    waspada: data.filter(d => d.status_banjir === 'Waspada').length,
    bahaya: data.filter(d => d.status_banjir === 'Bahaya').length,
  };

  return (
    <div>
      <div style={s.header}>
        <div>
          <h1 style={s.title}><i className="fas fa-map-marked-alt" style={{ color: '#1a56db', marginRight: 10 }} />Data Monitoring Banjir</h1>
          <p style={s.sub}>Menampilkan data dari REST API — localhost/smartflood_sensor/api/monitoring</p>
        </div>
        <button onClick={onAdd} style={{ background: 'linear-gradient(135deg,#0f2460,#1a56db)', color: '#fff', border: 'none', borderRadius: 10, padding: '10px 22px', fontWeight: 700, fontSize: 14, cursor: 'pointer', fontFamily: 'Plus Jakarta Sans,sans-serif' }}>
          <i className="fas fa-plus" style={{ marginRight: 8 }} />Tambah Monitoring
        </button>
      </div>

      {error && <div style={s.alert('error')}><i className="fas fa-exclamation-circle" style={{ marginRight: 8 }} />{error}</div>}
      {success && <div style={s.alert('success')}><i className="fas fa-check-circle" style={{ marginRight: 8 }} />{success}</div>}

      {/* Stat cards */}
      <div style={s.stats}>
        {[
          { label: 'Total Data', val: stats.total, bg: '#e8f0fe', color: '#1a56db', icon: 'fas fa-database' },
          { label: 'Status Aman', val: stats.aman, bg: '#d1fae5', color: '#059669', icon: 'fas fa-check-circle' },
          { label: 'Status Waspada', val: stats.waspada, bg: '#fef3c7', color: '#d97706', icon: 'fas fa-exclamation-triangle' },
          { label: 'Status Bahaya', val: stats.bahaya, bg: '#fee2e2', color: '#dc2626', icon: 'fas fa-radiation-alt' },
        ].map((st, i) => (
          <div key={i} style={s.statCard()}>
            <div style={s.statIcon(st.bg, st.color)}><i className={st.icon} /></div>
            <div style={{ ...s.statVal, color: st.color }}>{st.val}</div>
            <div style={s.statLabel}>{st.label}</div>
          </div>
        ))}
      </div>

      {/* Table */}
      <div style={s.card}>
        <div style={s.cardHeader}>
          <span style={{ fontWeight: 700, fontSize: 15 }}><i className="fas fa-list" style={{ marginRight: 8, color: '#1a56db' }} />Semua Data Monitoring</span>
          <span style={{ background: '#e8f0fe', color: '#1a56db', padding: '4px 12px', borderRadius: 20, fontSize: 12, fontWeight: 700 }}>{data.length} data</span>
        </div>
        {loading ? (
          <div style={s.loader}><i className="fas fa-spinner fa-spin" style={{ fontSize: 24, color: '#1a56db' }} /><p style={{ marginTop: 12 }}>Memuat data...</p></div>
        ) : data.length === 0 ? (
          <div style={s.empty}>
            <i className="fas fa-water" style={{ fontSize: 40, marginBottom: 12, opacity: 0.2 }} />
            <p>Belum ada data monitoring</p>
            <button onClick={onAdd} style={{ marginTop: 12, background: '#1a56db', color: '#fff', border: 'none', borderRadius: 8, padding: '8px 20px', cursor: 'pointer', fontWeight: 600 }}>Tambah Sekarang</button>
          </div>
        ) : (
          <div style={{ overflowX: 'auto' }}>
            <table style={s.table}>
              <thead><tr>
                {['#', 'Lokasi Sungai', 'Waktu', 'Tinggi Air', 'Status', 'Deskripsi', 'Foto', 'Aksi'].map(h => (
                  <th key={h} style={s.th}>{h}</th>
                ))}
              </tr></thead>
              <tbody>
                {data.map((m, i) => (
                  <tr key={m.id} style={{ transition: 'background 0.15s' }}
                      onMouseEnter={e => e.currentTarget.style.background = '#fafbfc'}
                      onMouseLeave={e => e.currentTarget.style.background = ''}>
                    <td style={{ ...s.td, color: '#9ca3af' }}>{i + 1}</td>
                    <td style={s.td}><strong>{m.lokasi_sungai}</strong></td>
                    <td style={{ ...s.td, whiteSpace: 'nowrap' }}>{new Date(m.waktu_pengukuran).toLocaleString('id-ID', { day:'2-digit', month:'2-digit', year:'numeric', hour:'2-digit', minute:'2-digit' })}</td>
                    <td style={s.td}><strong>{parseFloat(m.tinggi_air).toFixed(0)} cm</strong></td>
                    <td style={s.td}>
                      <span style={s.badge(m.status_banjir)}>
                        <span style={s.dot(m.status_banjir)} />{m.status_banjir}
                      </span>
                    </td>
                    <td style={{ ...s.td, maxWidth: 160 }}>
                      <span style={{ display: 'block', overflow: 'hidden', textOverflow: 'ellipsis', whiteSpace: 'nowrap', maxWidth: 160, color: '#6b7280', fontSize: 13 }}>
                        {m.deskripsi || '-'}
                      </span>
                    </td>
                    <td style={s.td}>
                      {m.foto_bukti
                        ? <a href={`http://localhost/smartflood_sensor/Uploads/${m.foto_bukti}`} target="_blank" rel="noreferrer" style={{ color: '#1a56db', fontWeight: 600, fontSize: 13 }}>
                            <i className="fas fa-image" style={{ marginRight: 4 }} />Lihat
                          </a>
                        : <span style={{ color: '#9ca3af' }}>-</span>
                      }
                    </td>
                    <td style={s.td}>
                      <button onClick={() => onEdit(m.id)} style={s.editBtn}><i className="fas fa-edit" /></button>
                      <button onClick={() => handleDelete(m.id, m.lokasi_sungai)} style={s.delBtn}><i className="fas fa-trash" /></button>
                    </td>
                  </tr>
                ))}
              </tbody>
            </table>
          </div>
        )}
      </div>
    </div>
  );
}

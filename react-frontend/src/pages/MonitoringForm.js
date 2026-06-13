import React, { useState, useEffect } from 'react';
import axios from 'axios';
import { API_BASE } from '../App';

const s = {
  header: { display: 'flex', justifyContent: 'space-between', alignItems: 'center', marginBottom: 28, flexWrap: 'wrap', gap: 12 },
  title: { fontSize: 22, fontWeight: 800, margin: 0 },
  sub: { fontSize: 13, color: '#6b7280', marginTop: 4 },
  card: { background: '#fff', borderRadius: 16, boxShadow: '0 4px 20px rgba(26,86,219,0.08)', border: '1px solid #e5e7eb', padding: 32, maxWidth: 700 },
  sectionTitle: { fontSize: 11, fontWeight: 700, textTransform: 'uppercase', letterSpacing: 1, color: '#6b7280', paddingBottom: 12, borderBottom: '2px solid #e8f0fe', marginBottom: 20 },
  label: { display: 'block', fontSize: 13, fontWeight: 600, marginBottom: 6, color: '#374151' },
  input: { width: '100%', padding: '10px 14px', border: '1.5px solid #e5e7eb', borderRadius: 10, fontSize: 14, fontFamily: 'Plus Jakarta Sans, sans-serif', outline: 'none', transition: 'border 0.2s', marginBottom: 0 },
  textarea: { width: '100%', padding: '10px 14px', border: '1.5px solid #e5e7eb', borderRadius: 10, fontSize: 14, fontFamily: 'Plus Jakarta Sans, sans-serif', outline: 'none', resize: 'vertical', minHeight: 80 },
  row: { display: 'grid', gridTemplateColumns: '1fr 1fr', gap: 20, marginBottom: 20 },
  row1: { marginBottom: 20 },
  group: { display: 'flex', flexDirection: 'column' },
  submitBtn: { background: 'linear-gradient(135deg,#0f2460,#1a56db)', color: '#fff', border: 'none', borderRadius: 10, padding: '11px 32px', fontSize: 14, fontWeight: 700, cursor: 'pointer', fontFamily: 'Plus Jakarta Sans,sans-serif' },
  cancelBtn: { background: 'transparent', color: '#6b7280', border: '1.5px solid #e5e7eb', borderRadius: 10, padding: '11px 24px', fontSize: 14, fontWeight: 600, cursor: 'pointer', marginLeft: 12, fontFamily: 'Plus Jakarta Sans,sans-serif' },
  alert: (type) => ({ padding: '14px 18px', borderRadius: 10, marginBottom: 20, background: type === 'success' ? '#d1fae5' : '#fee2e2', color: type === 'success' ? '#065f46' : '#991b1b', fontWeight: 600, fontSize: 14 }),
  statusPreview: (status) => ({
    padding: '10px 14px', borderRadius: 10, marginTop: 8, fontSize: 13, fontWeight: 600,
    background: status === 'Aman' ? '#d1fae5' : status === 'Waspada' ? '#fef3c7' : status === 'Bahaya' ? '#fee2e2' : '#f0f4f8',
    color: status === 'Aman' ? '#065f46' : status === 'Waspada' ? '#92400e' : status === 'Bahaya' ? '#991b1b' : '#6b7280',
    display: 'flex', alignItems: 'center', gap: 8,
  }),
};

function getStatus(tinggi) {
  const v = parseFloat(tinggi);
  if (isNaN(v)) return null;
  if (v <= 50) return 'Aman';
  if (v <= 100) return 'Waspada';
  return 'Bahaya';
}

export default function MonitoringForm({ editId, onBack }) {
  const isEdit = !!editId;
  const [form, setForm] = useState({
    user_id: '1', lokasi_sungai: '', waktu_pengukuran: '', tinggi_air: '', deskripsi: '', foto_bukti: ''
  });
  const [loading, setLoading] = useState(false);
  const [error, setError] = useState('');
  const [success, setSuccess] = useState('');
  const [fetching, setFetching] = useState(false);

  useEffect(() => {
    if (isEdit) {
      setFetching(true);
      axios.get(`${API_BASE}/monitoring/${editId}`)
        .then(res => {
          const d = res.data.data;
          setForm({
            user_id: d.user_id, lokasi_sungai: d.lokasi_sungai,
            waktu_pengukuran: d.waktu_pengukuran.replace(' ', 'T').slice(0, 16),
            tinggi_air: d.tinggi_air, deskripsi: d.deskripsi || '', foto_bukti: d.foto_bukti || ''
          });
        })
        .catch(() => setError('Gagal memuat data.'))
        .finally(() => setFetching(false));
    } else {
      setForm(f => ({ ...f, waktu_pengukuran: new Date().toISOString().slice(0, 16) }));
    }
  }, [editId]);

  const handle = e => setForm(f => ({ ...f, [e.target.name]: e.target.value }));

  const handleSubmit = async () => {
    if (!form.lokasi_sungai || !form.waktu_pengukuran || !form.tinggi_air) {
      setError('Lokasi, waktu, dan tinggi air wajib diisi.');
      return;
    }
    try {
      setLoading(true);
      setError('');
      const payload = { ...form, tinggi_air: parseFloat(form.tinggi_air) };
      if (isEdit) {
        await axios.put(`${API_BASE}/monitoring/${editId}`, payload);
        setSuccess('Data berhasil diperbarui!');
      } else {
        await axios.post(`${API_BASE}/monitoring`, payload);
        setSuccess('Data berhasil ditambahkan!');
      }
      setTimeout(() => onBack(), 1500);
    } catch (e) {
      setError('Gagal menyimpan data. Pastikan server PHP berjalan.');
    } finally {
      setLoading(false);
    }
  };

  const status = getStatus(form.tinggi_air);
  const statusIcon = { Aman: '✅', Waspada: '⚠️', Bahaya: '🚨' };

  if (fetching) return <div style={{ textAlign: 'center', padding: 60, color: '#6b7280' }}><i className="fas fa-spinner fa-spin" style={{ fontSize: 28, color: '#1a56db' }} /><p style={{ marginTop: 12 }}>Memuat data...</p></div>;

  return (
    <div>
      <div style={s.header}>
        <div>
          <h1 style={s.title}>
            <i className={`fas fa-${isEdit ? 'edit' : 'plus-circle'}`} style={{ color: isEdit ? '#f59e0b' : '#1a56db', marginRight: 10 }} />
            {isEdit ? 'Edit' : 'Tambah'} Data Monitoring
          </h1>
          <p style={s.sub}>{isEdit ? 'Perbarui data monitoring yang ada' : 'Input data ketinggian air sungai baru'}</p>
        </div>
        <button onClick={onBack} style={{ ...s.cancelBtn, marginLeft: 0 }}>
          <i className="fas fa-arrow-left" style={{ marginRight: 8 }} />Kembali
        </button>
      </div>

      {error && <div style={{ ...s.alert('error'), maxWidth: 700 }}><i className="fas fa-exclamation-circle" style={{ marginRight: 8 }} />{error}</div>}
      {success && <div style={{ ...s.alert('success'), maxWidth: 700 }}><i className="fas fa-check-circle" style={{ marginRight: 8 }} />{success}</div>}

      <div style={s.card}>
        <div style={s.sectionTitle}><i className="fas fa-map-pin" style={{ marginRight: 8 }} />Informasi Lokasi</div>
        <div style={s.row}>
          <div style={s.group}>
            <label style={s.label}>Lokasi Sungai <span style={{ color: '#ef4444' }}>*</span></label>
            <input style={s.input} name="lokasi_sungai" value={form.lokasi_sungai} onChange={handle}
              placeholder="cth: Sungai Citarum - Pos Nanjung"
              onFocus={e => e.target.style.borderColor = '#1a56db'}
              onBlur={e => e.target.style.borderColor = '#e5e7eb'} />
          </div>
          <div style={s.group}>
            <label style={s.label}>Waktu Pengukuran <span style={{ color: '#ef4444' }}>*</span></label>
            <input style={s.input} type="datetime-local" name="waktu_pengukuran" value={form.waktu_pengukuran} onChange={handle}
              onFocus={e => e.target.style.borderColor = '#1a56db'}
              onBlur={e => e.target.style.borderColor = '#e5e7eb'} />
          </div>
        </div>

        <div style={{ height: 1, background: '#f3f4f6', margin: '8px 0 20px' }} />
        <div style={s.sectionTitle}><i className="fas fa-water" style={{ marginRight: 8 }} />Data Ketinggian Air</div>
        <div style={s.row}>
          <div style={s.group}>
            <label style={s.label}>Tinggi Air (cm) <span style={{ color: '#ef4444' }}>*</span></label>
            <input style={s.input} type="number" name="tinggi_air" value={form.tinggi_air} onChange={handle}
              placeholder="0" min="0" step="0.1"
              onFocus={e => e.target.style.borderColor = '#1a56db'}
              onBlur={e => e.target.style.borderColor = '#e5e7eb'} />
          </div>
          <div style={s.group}>
            <label style={s.label}>Status Banjir (Otomatis)</label>
            <div style={s.statusPreview(status)}>
              {status ? <>{statusIcon[status]} Status: <strong>{status}</strong></> : <span>Masukkan tinggi air untuk melihat status</span>}
            </div>
            <div style={{ fontSize: 11, color: '#9ca3af', marginTop: 6 }}>≤50cm=Aman • 51-100cm=Waspada • &gt;100cm=Bahaya</div>
          </div>
        </div>

        <div style={{ height: 1, background: '#f3f4f6', margin: '8px 0 20px' }} />
        <div style={s.sectionTitle}><i className="fas fa-clipboard" style={{ marginRight: 8 }} />Detail & Dokumentasi</div>
        <div style={s.row1}>
          <label style={s.label}>Deskripsi Kondisi Lapangan</label>
          <textarea style={s.textarea} name="deskripsi" value={form.deskripsi} onChange={handle}
            placeholder="Jelaskan kondisi lapangan secara singkat..."
            onFocus={e => e.target.style.borderColor = '#1a56db'}
            onBlur={e => e.target.style.borderColor = '#e5e7eb'} />
        </div>
        <div style={s.row1}>
          <label style={s.label}>Nama File Foto Bukti {!isEdit && <span style={{ color: '#ef4444' }}>*</span>}</label>
          <input style={s.input} name="foto_bukti" value={form.foto_bukti} onChange={handle}
            placeholder="nama_file.jpg (isi nama file yang sudah diupload via web)"
            onFocus={e => e.target.style.borderColor = '#1a56db'}
            onBlur={e => e.target.style.borderColor = '#e5e7eb'} />
          <div style={{ fontSize: 11, color: '#9ca3af', marginTop: 4 }}>
            Catatan: Upload file dilakukan melalui antarmuka web PHP. Di sini masukkan nama file.
          </div>
        </div>

        <div style={{ display: 'flex', gap: 0, marginTop: 8 }}>
          <button style={s.submitBtn} onClick={handleSubmit} disabled={loading}>
            {loading ? <><i className="fas fa-spinner fa-spin" style={{ marginRight: 8 }} />Menyimpan...</> : <><i className={`fas fa-${isEdit ? 'save' : 'plus'}`} style={{ marginRight: 8 }} />{isEdit ? 'Update Data' : 'Simpan Data'}</>}
          </button>
          <button style={s.cancelBtn} onClick={onBack} disabled={loading}>Batal</button>
        </div>
      </div>
    </div>
  );
}

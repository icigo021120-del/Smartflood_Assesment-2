import React, { useState } from 'react';
import MonitoringList from './pages/MonitoringList';
import MonitoringForm from './pages/MonitoringForm';

const API_BASE = 'http://localhost/smartflood_sensor/api';

export { API_BASE };

const styles = {
  nav: {
    background: 'linear-gradient(135deg, #0f2460, #1a56db)',
    padding: '14px 28px',
    display: 'flex', alignItems: 'center', justifyContent: 'space-between',
    boxShadow: '0 4px 20px rgba(15,36,96,0.3)',
    position: 'sticky', top: 0, zIndex: 100,
  },
  brand: { display: 'flex', alignItems: 'center', gap: 12 },
  brandIcon: {
    width: 40, height: 40, background: 'rgba(255,255,255,0.2)',
    borderRadius: 10, display: 'flex', alignItems: 'center', justifyContent: 'center',
    fontSize: 18, color: '#fff',
  },
  brandName: { color: '#fff', fontWeight: 800, fontSize: 17, lineHeight: 1.1 },
  brandSub: { color: 'rgba(255,255,255,0.6)', fontSize: 10, textTransform: 'uppercase', letterSpacing: 1 },
  navBtn: (active) => ({
    background: active ? 'rgba(255,255,255,0.2)' : 'transparent',
    border: 'none', color: active ? '#fff' : 'rgba(255,255,255,0.75)',
    padding: '8px 16px', borderRadius: 8, fontSize: 14, fontWeight: 600,
    cursor: 'pointer', transition: 'all 0.2s', fontFamily: 'Plus Jakarta Sans, sans-serif',
  }),
  addBtn: {
    background: 'rgba(255,255,255,0.15)', border: '1px solid rgba(255,255,255,0.3)',
    color: '#fff', padding: '8px 18px', borderRadius: 8, fontSize: 13,
    fontWeight: 700, cursor: 'pointer', display: 'flex', alignItems: 'center', gap: 8,
    fontFamily: 'Plus Jakarta Sans, sans-serif', transition: 'all 0.2s',
  },
  container: { maxWidth: 1200, margin: '0 auto', padding: '28px 20px' },
};

export default function App() {
  const [page, setPage] = useState('list');
  const [editId, setEditId] = useState(null);

  const handleEdit = (id) => { setEditId(id); setPage('form'); };
  const handleAdd = () => { setEditId(null); setPage('form'); };
  const handleBack = () => { setEditId(null); setPage('list'); };

  return (
    <div>
      <nav style={styles.nav}>
        <div style={styles.brand}>
          <div style={styles.brandIcon}><i className="fas fa-water" /></div>
          <div>
            <div style={styles.brandName}>SmartFlood Sensor</div>
            <div style={styles.brandSub}>React Frontend</div>
          </div>
        </div>
        <div style={{ display: 'flex', gap: 8, alignItems: 'center' }}>
          <button style={styles.navBtn(page === 'list')} onClick={() => setPage('list')}>
            <i className="fas fa-list me-1" /> Monitoring
          </button>
          <button style={styles.addBtn} onClick={handleAdd}>
            <i className="fas fa-plus" /> Tambah
          </button>
        </div>
      </nav>
      <div style={styles.container}>
        {page === 'list'
          ? <MonitoringList onEdit={handleEdit} onAdd={handleAdd} />
          : <MonitoringForm editId={editId} onBack={handleBack} />
        }
      </div>
    </div>
  );
}

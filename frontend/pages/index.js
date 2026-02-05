import {useEffect, useState} from 'react';
export default function Home() {
  const [users, setUsers] = useState([]);
  useEffect(() => {
    fetch(process.env.NEXT_PUBLIC_API_URL || 'http://localhost:8080/api.php?action=list')
      .then(r=>r.json())
      .then(setUsers)
      .catch(()=>setUsers([]));
  }, []);
  return (
    <div style={{padding:20,fontFamily:'Arial'}}>
      <h1>Users (from PHP API)</h1>
      <ul>
        {users.map(u=>(
          <li key={u.id}>{u.name} — {u.email}</li>
        ))}
      </ul>
      <p>API: <a href={process.env.NEXT_PUBLIC_API_URL || 'http://localhost:8080/api.php'}>{process.env.NEXT_PUBLIC_API_URL || 'http://localhost:8080/api.php'}</a></p>
    </div>
  );
}

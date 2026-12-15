import 'dotenv/config'; import pg from 'pg'; import fs from 'node:fs/promises'; import path from 'node:path'; import {fileURLToPath} from 'node:url';
const root=path.dirname(path.dirname(fileURLToPath(import.meta.url))),db=new pg.Pool({connectionString:process.env.DATABASE_URL,ssl:process.env.PGSSL==='require'?{rejectUnauthorized:false}:undefined});
try{await db.query(await fs.readFile(path.join(root,'schema.sql'),'utf8'));console.log('Schema installed.')}finally{await db.end()}

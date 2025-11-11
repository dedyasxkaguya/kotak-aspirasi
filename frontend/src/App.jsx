// import axios from 'axios'
import React from 'react'
import { Route, Routes } from 'react-router-dom'
import Swal from 'sweetalert2'
import Create from './assets/Create'
import Home from './assets/Home'
const App = () => {
  return (
    <Routes>
      <Route path='/create' element={<Create />}></Route>
      <Route path='/' element={<Home />}></Route>
    </Routes>
  )
}

export default App
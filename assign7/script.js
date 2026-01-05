function generateCalendar() { 
 const year =  
parseInt(document.getElementById("year").value); 
 const month =  
parseInt(document.getElementById("month").value) - 1; 
 if (isNaN(year) || isNaN(month) || month < 0 || month >  11) { 
 alert("Please enter a valid year and month (1–12).");  return; 
 } 
 const firstDay = new Date(year, month, 1).getDay(); 
 const daysInMonth = new Date(year, month + 1,  0).getDate(); 
 const monthNames = [ 
 "January", "February", "March", "April", "May", "June",
 "July", "August", "September", "October", "November",  "December" 
 ]; 
 const today = new Date(); 
 const isCurrentMonth = today.getFullYear() === year &&  today.getMonth() === month; 
 let table = `<h3>${monthNames[month]} ${year}</h3>`;  table += "<table><tr>"; 
 const days = ["Sun", "Mon", "Tue", "Wed", "Thu", "Fri",  "Sat"]; 
 for (let d of days) table += `<th>${d}</th>`; 
 table += "</tr><tr>"; 
 for (let i = 0; i < firstDay; i++) table += "<td></td>"; 
 for (let day = 1; day <= daysInMonth; day++) { 
 if ((firstDay + day - 1) % 7 === 0 && day !== 1) table +=  "</tr><tr>"; 
 const highlight = isCurrentMonth && day ===  today.getDate() ? "today" : "";
 table += `<td class='${highlight}'>${day}</td>`;  } 
 table += "</tr></table>"; 
 document.getElementById("calendar").innerHTML = table; } 

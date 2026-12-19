import 'bootstrap/dist/js/bootstrap.bundle.min.js'

const labelFor = select => select.labels?.[0]?.textContent?.trim()
  || select.getAttribute('aria-label')
  || select.name.replace(/[_-]+/g, ' ')
  || 'Choose an option'

function enhanceSelect(select) {
 if(select.dataset.bootstrapDropdown==='true'||select.multiple||select.size>1||select.type==='hidden'||!select.options.length)return

 const holder=document.createElement('div')
 holder.className='dropdown bootstrap-select-control'
 const button=document.createElement('button')
 button.type='button'
 button.className='btn dropdown-toggle bootstrap-select-toggle'
 button.dataset.bsToggle='dropdown'
 button.setAttribute('aria-expanded','false')
 button.setAttribute('aria-haspopup','listbox')
 button.setAttribute('aria-label',labelFor(select))
 const menu=document.createElement('div')
 menu.className='dropdown-menu bootstrap-select-menu'
 menu.setAttribute('role','listbox')
 const originalTabindex=select.getAttribute('tabindex')
 select.dataset.bootstrapDropdown='true'
 select.classList.add('visually-hidden')
 select.setAttribute('aria-hidden','true')
 select.tabIndex=-1
 select.parentNode.insertBefore(holder,select)
 holder.append(select,button,menu)

 const refresh=()=>{
  const current=select.options[select.selectedIndex]
  button.textContent=current?.textContent?.trim()||'Select an option'
  button.disabled=select.disabled
  menu.replaceChildren()
  Array.from(select.options).forEach((option,index)=>{
   const item=document.createElement('button')
   item.type='button'
   item.className='dropdown-item bootstrap-select-option'
   item.setAttribute('role','option')
   item.setAttribute('aria-selected',String(index===select.selectedIndex))
   item.disabled=option.disabled||option.parentElement.disabled
   item.textContent=option.textContent.trim()
   if(index===select.selectedIndex)item.classList.add('active')
   item.addEventListener('click',()=>{
    if(option.disabled||option.parentElement.disabled)return
    select.selectedIndex=index
    select.dispatchEvent(new Event('input',{bubbles:true}))
    select.dispatchEvent(new Event('change',{bubbles:true}))
    refresh()
    button.focus()
   })
   menu.append(item)
  })
 }
 refresh()
 select.addEventListener('change',refresh)
 select.addEventListener('input',refresh)
 if(originalTabindex!==null)button.tabIndex=Number(originalTabindex)
 const observer=new MutationObserver(refresh)
 observer.observe(select,{subtree:true,childList:true,characterData:true,attributes:true,attributeFilter:['disabled','selected','label']})
}

document.querySelectorAll('select').forEach(enhanceSelect)
new MutationObserver(records=>records.forEach(record=>record.addedNodes.forEach(node=>{
 if(node.nodeType!==Node.ELEMENT_NODE)return
 if(node.matches?.('select'))enhanceSelect(node)
 node.querySelectorAll?.('select').forEach(enhanceSelect)
}))).observe(document.body,{childList:true,subtree:true})

document.addEventListener('reset',event=>setTimeout(()=>{
 event.target.querySelectorAll('select[data-bootstrap-dropdown="true"]').forEach(select=>select.dispatchEvent(new Event('change',{bubbles:true})))
},0),true)

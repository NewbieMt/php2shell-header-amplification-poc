set solib-search-path /home/newbiemt/Desktop/ANM/solib
target remote localhost:9999

# Đặt Breakpoint tại hàm dọn dẹp zend_array_destroy
break zend_array_destroy
commands 1
  # Theo System V AMD64 ABI: Tham số thứ nhất ($rdi) luôn là con trỏ HashTable (ht)
  # Trường nNumUsed (uint32_t) nằm tại offset $rdi + 0x18
  set $nNumUsed = *(unsigned int *)($rdi + 0x18)
  
  # Điều kiện lọc: Chỉ kích hoạt đóng băng khi nNumUsed đạt chính xác 46
  if $nNumUsed == 46
    # Tính base libphp và main_chunk động trực tiếp từ bộ nhớ tiến trình
    set $libphp_base = (unsigned long)&zval_ptr_dtor - 0x7b47a0
    set $mm_heap_ptr = *(unsigned long *)($libphp_base + 0x17885c8)
    set $main_chunk = $mm_heap_ptr & ~0x1fffffUL

    # Trường con trỏ arData (uint64_t) nằm tại offset $rdi + 0x10
    set $arData = *(unsigned long *)($rdi + 0x10)
    set $block  = $arData - 512
    set $offset = $block - $main_chunk
    
    printf "\n>>> [HIT TARGET HASHTABLE nNumUsed=46!]\n"
    printf ">>> arData                 = 0x%lx\n", $arData
    printf ">>> raw block B            = 0x%lx\n", $block
    printf ">>> EXACT rce_block_offset = 0x%lx\n\n", $offset
  end
  continue
end

continue

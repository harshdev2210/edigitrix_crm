
@foreach ($designData as $key => $cusData_vald)
                 
                    <tr>
                        <td class="ps-4">
                            <p class="text-xs font-weight-bold mb-0">{{ $key + 1 }}</p>
                        </td>
                        <td class="text-center">
                            <p class="text-xs font-weight-bold mb-0">
                   
                                {{ $cusData_vald->product->designname->design_name }}
                            </p>
                        </td>
                        <td class="text-center">
                            <p class="text-xs font-weight-bold mb-0">
                            
                                {{ $cusData_vald->product->designname->dimensions }}
                            </p>
                        </td>
                        <td class="text-center">
                            <p class="text-xs font-weight-bold mb-0">
                             
                                {{ $cusData_vald->product->designname->thickness }}
                            </p>
                        </td>
                        <td class="text-center">
                            <p class="text-xs font-weight-bold mb-0">
                             
                                {{ $cusData_vald->product->designname->weight_pcs }}
                            </p>
                        </td>
                        <td class="text-center">
                            <p class="text-xs font-weight-bold mb-0">
                              
                                 {{ $cusData_vald->product->designname->weight_sqft }}
                            </p>
                        </td>
                        <td class="text-center">
                            <p class="text-xs font-weight-bold mb-0">
                           
                                  {{ $cusData_vald->product->designname->pcs_sqft }}
                            </p>
                        </td>
                        <td class="text-center">
                            <p class="text-xs font-weight-bold mb-0">
                               
                                 {{ $cusData_vald->product->designname->sqft_pcs }}
                            </p>
                        </td>
                        <td class="text-center">
                            <!-- EDIT BUTTON -->
                        
                            <a href="#" type="button" class="mx-3 edit-product-design" id="#" 
                                data-user-ids="{{ $cusData_vald->product->designname->_id }}"
                                data-user-master_id="{{ $cusData_vald['_id'] }}"
                                data-bs-toggle="tooltip">
                                <i class="fas fa-user-edit text-secondary"></i>
                            </a>
                            
                            <!-- DELETE BUTTON -->
                            <a href="#" type="button" class="mx-3 delete_product_design" data-user-ids="{{ $cusData_vald->product->designname->_id }}"
                                data-user-master_id="{{ $cusData_vald->product->_id }}"  id="delete_product_design" data-bs-toggle="tooltip">

        
                    
                                <span>
                                    <i class="cursor-pointer fas fa-trash text-secondary"></i>
                                </span>
                            </a>
                        </td>
                    </tr> 
        @endforeach
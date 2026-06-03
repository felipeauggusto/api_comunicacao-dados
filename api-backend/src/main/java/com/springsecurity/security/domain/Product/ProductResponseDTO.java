package com.springsecurity.security.domain.Product;

import java.util.UUID;

public record ProductResponseDTO(UUID id, String name, Integer price) {
    public ProductResponseDTO(Product product){
        this(product.getId(), product.getName(), product.getPrice());
    }
}
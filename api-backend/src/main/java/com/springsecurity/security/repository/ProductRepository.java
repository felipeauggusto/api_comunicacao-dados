package com.springsecurity.security.repository;

import com.springsecurity.security.domain.Product.Product;
import org.springframework.data.jpa.repository.JpaRepository;

public interface ProductRepository extends JpaRepository<Product, Long> {
}

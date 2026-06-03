package com.springsecurity.security.domain;

import com.springsecurity.security.domain.User.UserRole;

public record RegisterDTO(String login, String password, UserRole role) {
}

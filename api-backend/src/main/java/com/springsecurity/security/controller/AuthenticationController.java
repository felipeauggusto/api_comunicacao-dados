package com.springsecurity.security.controller;

import com.springsecurity.security.domain.AuthenticationDTO;
import com.springsecurity.security.domain.LoginResponseDTO;
import com.springsecurity.security.domain.RegisterDTO;
import com.springsecurity.security.domain.User.User;
import com.springsecurity.security.infra.security.TokenService;
import com.springsecurity.security.repository.UserRepository;
import jakarta.validation.Valid;
import org.springframework.beans.factory.annotation.Autowired;
import org.springframework.data.repository.support.Repositories;
import org.springframework.http.HttpStatus;
import org.springframework.http.HttpStatusCode;
import org.springframework.http.ResponseEntity;
import org.springframework.security.authentication.AuthenticationManager;
import org.springframework.security.authentication.UsernamePasswordAuthenticationToken;
import org.springframework.security.crypto.bcrypt.BCryptPasswordEncoder;
import org.springframework.web.bind.annotation.PostMapping;
import org.springframework.web.bind.annotation.RequestBody;
import org.springframework.web.bind.annotation.RequestMapping;
import org.springframework.web.bind.annotation.RestController;

@RestController
@RequestMapping("auth")
public class AuthenticationController {

    @Autowired
    private AuthenticationManager authenticationManager;
    @Autowired
    private UserRepository repository;
    @Autowired
    private TokenService tokenService;

    @PostMapping("/login")
    public ResponseEntity login(@RequestBody @Valid AuthenticationDTO data){
        var usernamePassword = new UsernamePasswordAuthenticationToken(data.login(), data.password());
        var auth = this.authenticationManager.authenticate(usernamePassword);

        var token = tokenService.generateToken((User)auth.getPrincipal());

        return ResponseEntity.status(HttpStatus.OK).body(new LoginResponseDTO(token));
    }

    @PostMapping("/register")
    public ResponseEntity register (@RequestBody @Valid RegisterDTO data){
        if(this.repository.findByLoginAndIsAtivo(data.login(), true) !=null) return ResponseEntity.badRequest().body("Usuario já consta como existente no sistema");
        String encryptPassword = new BCryptPasswordEncoder().encode(data.password());
        User newUser = new User(data.login(), encryptPassword, data.role());
        repository.save(newUser);
        return ResponseEntity.status(HttpStatus.OK).build();
    }
}

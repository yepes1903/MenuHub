package com.menuhub.stats.controller;

import com.menuhub.stats.dto.StatsResponse;
import com.menuhub.stats.dto.HealthResponse;
import com.menuhub.stats.service.StatsService;
import org.springframework.beans.factory.annotation.Autowired;
import org.springframework.http.HttpStatus;
import org.springframework.http.ResponseEntity;
import org.springframework.web.bind.annotation.*;

@RestController
@RequestMapping("/api/stats")
@CrossOrigin(origins = "*")
public class StatsController {

    @Autowired
    private StatsService statsService;

    /**
     * Obtiene estadísticas generales
     * GET /api/stats
     */
    @GetMapping
    public ResponseEntity<StatsResponse> getStats() {
        try {
            StatsResponse stats = statsService.getGeneralStats();
            return ResponseEntity.ok(stats);
        } catch (Exception e) {
            StatsResponse errorResponse = new StatsResponse();
            errorResponse.setStatus("error");
            errorResponse.setMessage("Error al obtener estadísticas: " + e.getMessage());
            return ResponseEntity.status(HttpStatus.INTERNAL_SERVER_ERROR).body(errorResponse);
        }
    }

    /**
     * Health check del microservicio
     * GET /api/stats/health
     */
    @GetMapping("/health")
    public ResponseEntity<HealthResponse> health() {
        HealthResponse health = statsService.getHealthStatus();
        return ResponseEntity.ok(health);
    }

    /**
     * Estadísticas de usuarios
     * GET /api/stats/users
     */
    @GetMapping("/users")
    public ResponseEntity<?> getUsersStats() {
        try {
            return ResponseEntity.ok(statsService.getUsersStats());
        } catch (Exception e) {
            return ResponseEntity.status(HttpStatus.INTERNAL_SERVER_ERROR)
                    .body("Error: " + e.getMessage());
        }
    }

    /**
     * Estadísticas de tiendas
     * GET /api/stats/stores
     */
    @GetMapping("/stores")
    public ResponseEntity<?> getStoresStats() {
        try {
            return ResponseEntity.ok(statsService.getStoresStats());
        } catch (Exception e) {
            return ResponseEntity.status(HttpStatus.INTERNAL_SERVER_ERROR)
                    .body("Error: " + e.getMessage());
        }
    }
}





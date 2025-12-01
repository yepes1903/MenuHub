package com.menuhub.stats.service;

import com.menuhub.stats.dto.StatsResponse;
import com.menuhub.stats.dto.HealthResponse;
import com.menuhub.stats.repository.StatsRepository;
import org.springframework.beans.factory.annotation.Autowired;
import org.springframework.stereotype.Service;

import java.time.LocalDateTime;
import java.time.format.DateTimeFormatter;
import java.util.HashMap;
import java.util.Map;

@Service
public class StatsService {

    @Autowired
    private StatsRepository statsRepository;

    /**
     * Obtiene estadísticas generales
     */
    public StatsResponse getGeneralStats() {
        StatsResponse response = new StatsResponse();
        
        try {
            response.setStatus("success");
            response.setTimestamp(LocalDateTime.now().format(DateTimeFormatter.ofPattern("yyyy-MM-dd HH:mm:ss")));
            
            // Datos de usuarios
            Map<String, Object> users = new HashMap<>();
            users.put("total", statsRepository.getTotalUsers());
            users.put("active_today", 0); // Placeholder
            
            // Datos de tiendas
            Map<String, Object> stores = new HashMap<>();
            stores.put("total", statsRepository.getTotalStores());
            stores.put("active", statsRepository.getActiveStores());
            
            // Datos de productos
            Map<String, Object> products = new HashMap<>();
            products.put("total", statsRepository.getTotalProducts());
            products.put("available", statsRepository.getAvailableProducts());
            
            // Datos de pedidos
            Map<String, Object> orders = new HashMap<>();
            orders.put("total", statsRepository.getTotalOrders());
            orders.put("today", statsRepository.getOrdersToday());
            
            // Información del sistema
            Map<String, Object> system = new HashMap<>();
            system.put("java_version", System.getProperty("java.version"));
            system.put("spring_version", org.springframework.core.SpringVersion.getVersion());
            system.put("server_time", LocalDateTime.now().format(DateTimeFormatter.ofPattern("yyyy-MM-dd HH:mm:ss")));
            
            Map<String, Object> data = new HashMap<>();
            data.put("users", users);
            data.put("stores", stores);
            data.put("products", products);
            data.put("orders", orders);
            data.put("system", system);
            
            response.setData(data);
            
        } catch (Exception e) {
            response.setStatus("error");
            response.setMessage("Error al obtener estadísticas: " + e.getMessage());
        }
        
        return response;
    }

    /**
     * Obtiene estado de salud del servicio
     */
    public HealthResponse getHealthStatus() {
        HealthResponse health = new HealthResponse();
        health.setStatus("healthy");
        health.setTimestamp(LocalDateTime.now().format(DateTimeFormatter.ofPattern("yyyy-MM-dd HH:mm:ss")));
        health.setService("Stats Microservice");
        health.setVersion("1.0.0");
        
        // Verificar base de datos
        Map<String, Object> checks = new HashMap<>();
        try {
            statsRepository.testConnection();
            checks.put("database", "connected");
        } catch (Exception e) {
            checks.put("database", "disconnected");
        }
        
        // Información de memoria
        Runtime runtime = Runtime.getRuntime();
        Map<String, Object> memory = new HashMap<>();
        memory.put("usage", String.format("%.2f MB", (runtime.totalMemory() - runtime.freeMemory()) / 1024.0 / 1024.0));
        memory.put("peak", String.format("%.2f MB", (runtime.totalMemory() / 1024.0 / 1024.0)));
        memory.put("max", String.format("%.2f MB", (runtime.maxMemory() / 1024.0 / 1024.0)));
        checks.put("memory", memory);
        
        health.setChecks(checks);
        
        return health;
    }

    /**
     * Estadísticas de usuarios
     */
    public Map<String, Object> getUsersStats() {
        Map<String, Object> stats = new HashMap<>();
        stats.put("status", "success");
        
        Map<String, Object> data = new HashMap<>();
        data.put("total", statsRepository.getTotalUsers());
        data.put("by_role", statsRepository.getUsersByRole());
        data.put("active_today", 0);
        
        stats.put("data", data);
        return stats;
    }

    /**
     * Estadísticas de tiendas
     */
    public Map<String, Object> getStoresStats() {
        Map<String, Object> stats = new HashMap<>();
        stats.put("status", "success");
        
        Map<String, Object> data = new HashMap<>();
        data.put("total", statsRepository.getTotalStores());
        data.put("active", statsRepository.getActiveStores());
        data.put("pending", statsRepository.getPendingStores());
        data.put("by_category", statsRepository.getStoresByCategory());
        
        stats.put("data", data);
        return stats;
    }
}


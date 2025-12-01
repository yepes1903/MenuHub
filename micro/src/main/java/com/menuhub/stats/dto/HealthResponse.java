package com.menuhub.stats.dto;

import lombok.Data;
import java.util.Map;

@Data
public class HealthResponse {
    private String status;
    private String timestamp;
    private String service;
    private String version;
    private Map<String, Object> checks;
}





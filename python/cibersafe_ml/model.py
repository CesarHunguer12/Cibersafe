from __future__ import annotations

import torch
import torch.nn as nn


class IocRiskMLP(nn.Module):
    """Perceptrón multicapa para clasificación de riesgo (2 clases: bajo / alto)."""

    def __init__(
        self,
        n_features: int,
        hidden_sizes: tuple[int, ...],
        num_classes: int = 2,
        dropout: float = 0.2,
    ) -> None:
        super().__init__()
        layers: list[nn.Module] = []
        prev = n_features
        for h in hidden_sizes:
            layers.append(nn.Linear(prev, h))
            layers.append(nn.ReLU(inplace=True))
            if dropout > 0:
                layers.append(nn.Dropout(p=dropout))
            prev = h
        layers.append(nn.Linear(prev, num_classes))
        self.net = nn.Sequential(*layers)

    def forward(self, x: torch.Tensor) -> torch.Tensor:
        return self.net(x)

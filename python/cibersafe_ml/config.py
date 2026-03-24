from __future__ import annotations

from dataclasses import dataclass, field
from pathlib import Path


def _base_dir() -> Path:
    return Path(__file__).resolve().parent.parent


@dataclass
class TrainConfig:
    """Configuración del entrenamiento; valores por defecto relativos a ``python/``."""

    data_csv: Path = field(default_factory=lambda: _base_dir() / "data" / "sample_ioc_features.csv")
    artifacts_dir: Path = field(default_factory=lambda: _base_dir() / "artifacts")
    label_column: str = "label"
    feature_columns: tuple[str, ...] = (
        "entropy_norm",
        "dns_age_days_norm",
        "path_depth_norm",
        "suspicious_tld_score",
        "reputation_list_hits_norm",
    )
    hidden_sizes: tuple[int, ...] = (64, 32)
    dropout: float = 0.2
    learning_rate: float = 1e-3
    weight_decay: float = 1e-4
    batch_size: int = 16
    epochs: int = 40
    val_fraction: float = 0.2
    random_seed: int = 42
    device: str = "cpu"  # usar "cuda" si hay GPU NVIDIA

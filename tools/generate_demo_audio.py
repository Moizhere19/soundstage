"""Create a short original WAV for the optional fictional catalogue."""
from pathlib import Path
import math
import struct
import wave

def main():
    target = Path(__file__).resolve().parents[1] / "assets/uploads/music/demo-paper-glow.wav"
    target.parent.mkdir(parents=True, exist_ok=True)
    rate, seconds = 16000, 8
    pcm = bytearray()
    for frame in range(rate * seconds):
        t = frame / rate
        fade = min(t * 3, (seconds - t) * 3, 1)
        sample = sum(math.sin(2 * math.pi * f * t) for f in (130.81, 196, 261.63)) / 3
        pcm.extend(struct.pack("<h", round(sample * fade * 7000)))
    with target.open("xb") as output, wave.open(output, "wb") as wav:
        wav.setparams((1, 2, rate, 0, "NONE", "not compressed"))
        wav.writeframes(pcm)
    print(f"Created {target.name}: {seconds}s, {rate} Hz, mono")

if __name__ == "__main__":
    main()

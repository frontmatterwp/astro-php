<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4486 {
public static function f4486($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
do {
do {
do {
do {
do {
$t0 = (($l0 & 255) + 4294967147) & 0xFFFFFFFF;
if ($t0 === 0) { break 2; } elseif ($t0 === 1) { break 1; } elseif ($t0 === 2) { break 3; } elseif ($t0 === 3) { break 4; } elseif ($t0 === 4) { break 5; } else { break 1; }
} while (false);
C11753::f11753(1113514, 40, 1116304);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$s0 = (int)((((($l1 + 4294967248) & 0xFFFFFFFF) & 255) < 10));
return $s0;
} while (false);
$s0 = (int)((($l1 & 254) === 48));
return $s0;
} while (false);
$s0 = (int)((($l1 & 248) === 48));
return $s0;
} while (false);
$l0 = $l1 & 255;
return (($l0 > 96)) ? ((int)(($l0 < 103))) : ((($l0 > 64)) ? ((int)(($l0 < 71))) : ((int)((((($l1 + 4294967248) & 0xFFFFFFFF) & 255) < 10))));
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}

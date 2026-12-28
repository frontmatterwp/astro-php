<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5457 {
public static function f5457($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$t0 = $l1 + 4; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l2 = unpack('V', $__astroCompiler_M, $t0)[1];
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t1 = $l1; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$t2 = ord($__astroCompiler_M[$t1]);
if ($t2 === 0) { break 1; } elseif ($t2 === 1) { break 2; } elseif ($t2 === 2) { break 3; } elseif ($t2 === 3) { break 4; } elseif ($t2 === 4) { break 5; } elseif ($t2 === 5) { break 6; } elseif ($t2 === 6) { break 7; } elseif ($t2 === 7) { break 8; } else { break 1; }
} while (false);
C5426::f5426($l0, 114, $l2);
break 8;
} while (false);
C5458::f5458($l0, $l2);
return;
} while (false);
C5459::f5459($l0, $l2);
return;
} while (false);
C5460::f5460($l0, $l2);
return;
} while (false);
C5426::f5426($l0, 113, $l2);
C5452::f5452($l0, ($l2 + 8) & 0xFFFFFFFF);
break 4;
} while (false);
C5461::f5461($l0, $l2);
return;
} while (false);
C5426::f5426($l0, 191, $l2);
break 2;
} while (false);
C5426::f5426($l0, 192, $l2);
} while (false);
C5445::f5445($l0);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}

<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11236 {
public static function f11236($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l2 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$l3 = ($l1 + 4) & 0xFFFFFFFF;
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = unpack('V', $__astroCompiler_M, $t0)[1];
if ($t1 === 0) { break 1; } elseif ($t1 === 1) { break 2; } elseif ($t1 === 2) { break 3; } elseif ($t1 === 3) { break 4; } elseif ($t1 === 4) { break 5; } elseif ($t1 === 5) { break 6; } elseif ($t1 === 6) { break 7; } elseif ($t1 === 7) { break 8; } else { break 1; }
} while (false);
C11052::f11052($l0, $l3);
break 8;
} while (false);
C11025::f11025($l2, $l3);
C11077::f11077($l0, $l2);
break 7;
} while (false);
C11027::f11027($l2, $l3);
C11077::f11077($l0, $l2);
break 6;
} while (false);
C11030::f11030($l2, $l3);
C11077::f11077($l0, $l2);
break 5;
} while (false);
C11084::f11084($l2, $l3);
C11077::f11077($l0, $l2);
break 4;
} while (false);
C11082::f11082($l2, $l3);
C11077::f11077($l0, $l2);
break 3;
} while (false);
C11039::f11039($l2, $l3);
C11077::f11077($l0, $l2);
break 2;
} while (false);
C11077::f11077($l0, $l3);
} while (false);
$__astroCompiler_G0 = ($l2 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}

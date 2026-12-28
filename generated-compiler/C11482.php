<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11482 {
public static function f11482($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l1 = 0;
do {
$t0 = $l0 + 20; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l2 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l0 + 16; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l3 = unpack('V', $__astroCompiler_M, $t1)[1];
$t2 = ($l2 >= $l3);
if ($t2) { break 1; }
$l1 = 1;
do {
do {
do {
$t3 = C11454::f11454($l0);
$l4 = $t3;
$t4 = ($l4 & 255) + 1224792; if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$t5 = ord($__astroCompiler_M[$t4]);
if ($t5 === 0) { break 4; } elseif ($t5 === 1) { break 3; } elseif ($t5 === 2) { break 1; } elseif ($t5 === 3) { break 2; } else { break 4; }
} while (false);
$t6 = C11451::f11451($l0, 1);
$s0 = $t6 ^ 1;
return $s0;
} while (false);
$s0 = (int)((__s32((__s8_32($l4 & 255))) < __s32(0)));
return $s0;
} while (false);
$l1 = 0;
$t7 = ((($l2 + 1) & 0xFFFFFFFF) >= $l3);
if ($t7) { break 1; }
$l1 = 1;
do {
do {
$t8 = C11452::f11452($l0, 1);
$l2 = $t8;
$t9 = ($l2 & 255) + 1225048; if ($t9 < 0 || $t9 + 1 > $__astroCompiler_N) __oob($t9);
$t10 = ord($__astroCompiler_M[$t9]);
if ($t10 === 0) { break 3; } elseif ($t10 === 1) { break 1; } elseif ($t10 === 2) { break 2; } else { break 3; }
} while (false);
$t11 = C11451::f11451($l0, 1);
$s0 = $t11 ^ 1;
return $s0;
} while (false);
$l1 = (int)((__s32((__s8_32($l2 & 255))) < __s32(0)));
} while (false);
return $l1;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}

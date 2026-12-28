<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11095 {
public static function f11095($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l2 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l0 = unpack('V', $__astroCompiler_M, $t0)[1];
$l3 = ($l0 + 1) & 0xFFFFFFFF;
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t1 = $l0; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$t2 = ord($__astroCompiler_M[$t1]);
if ($t2 === 0) { break 1; } elseif ($t2 === 1) { break 2; } elseif ($t2 === 2) { break 3; } elseif ($t2 === 3) { break 4; } elseif ($t2 === 4) { break 5; } elseif ($t2 === 5) { break 6; } elseif ($t2 === 6) { break 7; } elseif ($t2 === 7) { break 8; } else { break 1; }
} while (false);
$t3 = C11800::f11800($l1, 1216588, 7);
$l0 = $t3;
break 8;
} while (false);
$t4 = C11800::f11800($l1, 1216595, 8);
$l0 = $t4;
break 7;
} while (false);
$t5 = $l2 + 4; $t6 = $l3; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$__astroCompiler_M[$t5] = chr($t6 & 255); $__astroCompiler_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroCompiler_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroCompiler_M[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = C11794::f11794($l1, 1216620, 9, ($l2 + 4) & 0xFFFFFFFF, 1216604);
$l0 = $t7;
break 6;
} while (false);
$t8 = C11800::f11800($l1, 1216629, 12);
$l0 = $t8;
break 5;
} while (false);
$t9 = C11800::f11800($l1, 1216641, 10);
$l0 = $t9;
break 4;
} while (false);
$t10 = $l2 + 8; $t11 = $l3; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$__astroCompiler_M[$t10] = chr($t11 & 255); $__astroCompiler_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroCompiler_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroCompiler_M[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = C11794::f11794($l1, 1216651, 9, ($l2 + 8) & 0xFFFFFFFF, 1216604);
$l0 = $t12;
break 3;
} while (false);
$t13 = C11800::f11800($l1, 1216660, 6);
$l0 = $t13;
break 2;
} while (false);
$t14 = $l2 + 12; $t15 = $l3; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$__astroCompiler_M[$t14] = chr($t15 & 255); $__astroCompiler_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroCompiler_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroCompiler_M[$t14 + 3] = chr(($t15 >> 24) & 255);
$t16 = C11794::f11794($l1, 1216666, 9, ($l2 + 12) & 0xFFFFFFFF, 1216604);
$l0 = $t16;
} while (false);
$__astroCompiler_G0 = ($l2 + 16) & 0xFFFFFFFF;
return $l0;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}

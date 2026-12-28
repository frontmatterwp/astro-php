<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C1960 {
public static function f1960($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l2 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$t0 = $l1 + 4; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l3 = unpack('V', $__astroCompiler_M, $t0)[1];
do {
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
$t2 = ((ord($__astroCompiler_M[$t1])) + 4294967264) & 0xFFFFFFFF;
if ($t2 === 0) { break 1; } elseif ($t2 === 1) { break 2; } elseif ($t2 === 2) { break 3; } elseif ($t2 === 3) { break 4; } elseif ($t2 === 4) { break 5; } elseif ($t2 === 5) { break 6; } elseif ($t2 === 6) { break 9; } elseif ($t2 === 7) { break 8; } elseif ($t2 === 8) { break 7; } else { break 1; }
} while (false);
C1958::f1958($l0, ($l3 + 8) & 0xFFFFFFFF);
break 9;
} while (false);
C1885::f1885($l0, ($l3 + 60) & 0xFFFFFFFF);
break 8;
} while (false);
C2006::f2006($l0, $l3);
break 7;
} while (false);
do {
$t3 = $l3 + 36; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l1 = unpack('V', $__astroCompiler_M, $t3)[1];
$t4 = ($l1 === 0);
if ($t4) { break 1; }
C1886::f1886($l0, ($l1 + 8) & 0xFFFFFFFF);
} while (false);
C1884::f1884($l0, ($l3 + 40) & 0xFFFFFFFF);
break 6;
} while (false);
C2019::f2019($l0, $l3);
break 5;
} while (false);
C5931::f5931(($l2 + 8) & 0xFFFFFFFF, ($l3 + 44) & 0xFFFFFFFF);
$t5 = $l2 + 12; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l1 = __mul32((unpack('V', $__astroCompiler_M, $t5)[1]), 28);
$t6 = $l2 + 8; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l3 = ((unpack('V', $__astroCompiler_M, $t6)[1]) + 16) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t7 = ($l1 === 0);
if ($t7) { break 5; }
do {
$t8 = (($l3 + 4294967288) & 0xFFFFFFFF); if ($t8 < 0 || $t8 + 1 > $__astroCompiler_N) __oob($t8);
$t9 = ((ord($__astroCompiler_M[$t8])) !== 3);
if ($t9) { break 1; }
$t10 = (($l3 + 4294967292) & 0xFFFFFFFF); if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
C2009::f2009($l0, unpack('V', $__astroCompiler_M, $t10)[1]);
} while (false);
do {
$t11 = $l3; if ($t11 < 0 || $t11 + 1 > $__astroCompiler_N) __oob($t11);
$t12 = ((ord($__astroCompiler_M[$t11])) === 255);
if ($t12) { break 1; }
C1905::f1905($l0, $l3);
} while (false);
$l1 = ($l1 + 4294967268) & 0xFFFFFFFF;
$l3 = ($l3 + 28) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t13 = $l3 + 36; if ($t13 < 0 || $t13 + 1 > $__astroCompiler_N) __oob($t13);
$t14 = ((ord($__astroCompiler_M[$t13])) !== 2);
if ($t14) { break 3; }
$t15 = $l3 + 40; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
C333::f333(((unpack('V', $__astroCompiler_M, $t15)[1]) + 8) & 0xFFFFFFFF);
break 3;
} while (false);
C2020::f2020($l0, ($l3 + 16) & 0xFFFFFFFF);
break 2;
} while (false);
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t16 = $l3 + 44; if ($t16 < 0 || $t16 + 1 > $__astroCompiler_N) __oob($t16);
$t17 = C1013::f1013((((ord($__astroCompiler_M[$t16])) === 2)) ? 0 : (($l3 + 44) & 0xFFFFFFFF));
$t18 = $l3 + 44; if ($t18 < 0 || $t18 + 1 > $__astroCompiler_N) __oob($t18);
$l1 = ord($__astroCompiler_M[$t18]);
$t19 = ($l1 === 2);
if ($t19) { break 2; }
$t20 = $l3 + 48; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$l3 = unpack('V', $__astroCompiler_M, $t20)[1];
$t21 = (($l1 & 1) === 0);
if ($t21) { continue 1; }
break;
}
C2020::f2020($l0, $l3);
} while (false);
$__astroCompiler_G0 = ($l2 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}

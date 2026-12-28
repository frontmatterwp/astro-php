<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C258 {
public static function f258($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l2 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$t0 = $l0 + 4; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l3 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l2 + 4; $t2 = $l3; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$__astroCompiler_M[$t1] = chr($t2 & 255); $__astroCompiler_M[$t1 + 1] = chr(($t2 >> 8) & 255); $__astroCompiler_M[$t1 + 2] = chr(($t2 >> 16) & 255); $__astroCompiler_M[$t1 + 3] = chr(($t2 >> 24) & 255);
$t3 = $l0 + 8; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l4 = unpack('V', $__astroCompiler_M, $t3)[1];
$t4 = $l2 + 8; $t5 = ($l3 + (__mul32($l4, 28))) & 0xFFFFFFFF; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$__astroCompiler_M[$t4] = chr($t5 & 255); $__astroCompiler_M[$t4 + 1] = chr(($t5 >> 8) & 255); $__astroCompiler_M[$t4 + 2] = chr(($t5 >> 16) & 255); $__astroCompiler_M[$t4 + 3] = chr(($t5 >> 24) & 255);
$l5 = 0;
do {
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l6 = $l5;
$t6 = $l6 & 1;
if ($t6) { break 2; }
$l7 = __mul32($l4, 28);
$l0 = 0;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
$l8 = $l7;
$t7 = $l8;
if ($t7) { break 1; }
$l7 = $l4;
$l0 = $l3;
break 3;
} while (false);
$l0 = ($l0 + 1) & 0xFFFFFFFF;
$l7 = ($l8 + 4294967268) & 0xFFFFFFFF;
$l5 = ($l7 + $l3) & 0xFFFFFFFF;
$t8 = $l5; if ($t8 < 0 || $t8 + 1 > $__astroCompiler_N) __oob($t8);
$t9 = ((ord($__astroCompiler_M[$t8])) !== 30);
if ($t9) { continue 1; }
break;
}
$l4 = ($l4 - $l0) & 0xFFFFFFFF;
$l7 = ($l0 + 4294967295) & 0xFFFFFFFF;
$l0 = ($l5 + 28) & 0xFFFFFFFF;
} while (false);
$l5 = (int)(($l8 === 0));
$t10 = ($l7 === 0);
if ($t10) { continue 1; }
$l8 = 0;
$l9 = 1;
do {
do {
do {
$t11 = $l0; if ($t11 < 0 || $t11 + 1 > $__astroCompiler_N) __oob($t11);
$l10 = ord($__astroCompiler_M[$t11]);
$t12 = ((((($l10 > 29)) ? (($l10 + 4294967266) & 0xFFFFFFFF) : 26) & 255) + 4294967295) & 0xFFFFFFFF;
if ($t12 === 0) { break 1; } elseif ($t12 === 1) { break 1; } elseif ($t12 === 2) { break 2; } elseif ($t12 === 3) { break 1; } else { break 3; }
} while (false);
$l8 = 1;
$l9 = 0;
break 2;
} while (false);
$l8 = 1;
$l9 = 1;
} while (false);
$t13 = C719::f719(($l2 + 4) & 0xFFFFFFFF, $l0);
$l10 = $t13;
do {
do {
do {
$t14 = ($l8 !== (($l7 + 4294967295) & 0xFFFFFFFF));
if ($t14) { break 1; }
$t15 = (($l10 & 254) === 4);
if ($t15) { break 1; }
$t16 = (($l0 + (__mul32($l8, 28))) & 0xFFFFFFFF); if ($t16 < 0 || $t16 + 1 > $__astroCompiler_N) __oob($t16);
$t17 = ((ord($__astroCompiler_M[$t16])) !== 35);
if ($t17) { break 1; }
$l7 = __mul32($l7, 28);
$l0 = ($l0 + 4294967268) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t18 = ($l7 === 0);
if ($t18) { break 3; }
$l7 = ($l7 + 4294967268) & 0xFFFFFFFF;
$l0 = ($l0 + 28) & 0xFFFFFFFF;
$t19 = C249::f249($l0, $l1);
$t20 = ($t19 === 0);
if ($t20) { continue 1; }
break 4;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l7 = __mul32($l7, 28);
$l8 = $l9 ^ 1;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t21 = ($l7 === 0);
if ($t21) { break 2; }
do {
$t22 = $l0; if ($t22 < 0 || $t22 + 1 > $__astroCompiler_N) __oob($t22);
$t23 = (($l8 | ((int)(((ord($__astroCompiler_M[$t22])) !== 35)))) === 0);
if ($t23) { break 1; }
$t24 = C249::f249($l0, $l1);
$t25 = $t24;
if ($t25) { break 4; }
} while (false);
$l0 = ($l0 + 28) & 0xFFFFFFFF;
$l7 = ($l7 + 4294967268) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t26 = (($l10 & 255) === 255);
if ($t26) { continue 2; }
$t27 = $l2 + 15; $t28 = $l10; if ($t27 < 0 || $t27 + 1 > $__astroCompiler_N) __oob($t27);
$__astroCompiler_M[$t27] = chr($t28 & 255);
$t29 = C734::f734(($l2 + 15) & 0xFFFFFFFF, $l1);
$t30 = ($t29 === 0);
if ($t30) { continue 2; }
break 3;
} while (false);
break;
}
$l0 = 1;
break 2;
} while (false);
$l0 = $l6 ^ 1;
} while (false);
$__astroCompiler_G0 = ($l2 + 16) & 0xFFFFFFFF;
return $l0 & 1;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}

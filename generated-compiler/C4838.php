<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4838 {
public static function f4838($l0, $l1) {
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
$l2 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
do {
$t0 = $l0 + 12; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l3 = ord($__astroCompiler_M[$t0]);
$t1 = ($l3 !== 33);
if ($t1) { break 1; }
do {
do {
$t2 = $l0 + 14; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$t3 = ord($__astroCompiler_M[$t2]);
if ($t3) { break 1; }
$t4 = $l0 + 4; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l4 = unpack('V', $__astroCompiler_M, $t4)[1];
$t5 = $l0; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l3 = unpack('V', $__astroCompiler_M, $t5)[1];
$l5 = 0;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t6 = ($l3 === $l4);
if ($t6) { break 2; }
$l6 = ($l3 + 1) & 0xFFFFFFFF;
do {
$t7 = $l3; if ($t7 < 0 || $t7 + 1 > $__astroCompiler_N) __oob($t7);
$l7 = ord($__astroCompiler_M[$t7]);
$t8 = ($l7 === 34);
if ($t8) { break 1; }
$l3 = $l6;
$t9 = ($l7 !== 39);
if ($t9) { continue 2; }
$l5 = ($l5 + 1) & 0xFFFFFFFF;
$l3 = $l6;
continue 2;
} while (false);
$l5 = ($l5 + 4294967295) & 0xFFFFFFFF;
$l3 = $l6;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l3 = ((__s32($l5) < __s32(0))) ? 39 : 34;
break 2;
} while (false);
$t10 = $l0 + 4; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$l7 = unpack('V', $__astroCompiler_M, $t10)[1];
$t11 = $l0; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$l6 = unpack('V', $__astroCompiler_M, $t11)[1];
$l4 = 0;
$l5 = 0;
$l8 = 0;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l3 = $l6;
$t12 = ($l3 === $l7);
if ($t12) { break 2; }
$l6 = ($l3 + 1) & 0xFFFFFFFF;
do {
do {
do {
do {
do {
$t13 = $l3; if ($t13 < 0 || $t13 + 1 > $__astroCompiler_N) __oob($t13);
$l3 = ord($__astroCompiler_M[$t13]);
$t14 = ($l3 + 4294967262) & 0xFFFFFFFF;
if ($t14 === 0) { break 3; } elseif ($t14 === 1) { continue 6; } elseif ($t14 === 2) { break 5; } elseif ($t14 === 3) { continue 6; } elseif ($t14 === 4) { continue 6; } elseif ($t14 === 5) { break 2; } else { break 1; }
} while (false);
$t15 = ($l3 === 96);
if ($t15) { break 3; }
$t16 = ($l3 !== 10);
if ($t16) { continue 5; }
$l4 = ($l4 + 4294967295) & 0xFFFFFFFF;
continue 5;
} while (false);
$l8 = ($l8 + 1) & 0xFFFFFFFF;
continue 4;
} while (false);
$l5 = ($l5 + 1) & 0xFFFFFFFF;
continue 3;
} while (false);
$l4 = ($l4 + 1) & 0xFFFFFFFF;
continue 2;
} while (false);
$t17 = $l2 + 12; $t18 = (($l6 === $l7)) ? 0 : $l6; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$__astroCompiler_M[$t17] = chr($t18 & 255); $__astroCompiler_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroCompiler_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroCompiler_M[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = C4824::f4824(($l2 + 12) & 0xFFFFFFFF, 1140536);
$l4 = ($l4 + $t19) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l3 = ((__s32($l4) > __s32($l5))) ? (((__s32($l5) > __s32($l8))) ? 39 : 34) : (((__s32($l4) > __s32($l8))) ? 39 : 96);
} while (false);
C4747::f4747(($l1 + 160) & 0xFFFFFFFF, $l3);
$t20 = $l0 + 12; $t21 = $l3; if ($t20 < 0 || $t20 + 1 > $__astroCompiler_N) __oob($t20);
$__astroCompiler_M[$t20] = chr($t21 & 255);
} while (false);
$__astroCompiler_G0 = ($l2 + 16) & 0xFFFFFFFF;
return $l3;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}

<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C669 {
public static function f669($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l1 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l1;
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l2 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l0 + 4; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l3 = unpack('V', $__astroCompiler_M, $t1)[1];
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l4 = $l2;
$l5 = (int)(($l4 !== $l3));
$t2 = ($l4 === $l3);
if ($t2) { break 2; }
$l2 = ($l4 + 28) & 0xFFFFFFFF;
$t3 = $l0; $t4 = $l2; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$__astroCompiler_M[$t3] = chr($t4 & 255); $__astroCompiler_M[$t3 + 1] = chr(($t4 >> 8) & 255); $__astroCompiler_M[$t3 + 2] = chr(($t4 >> 16) & 255); $__astroCompiler_M[$t3 + 3] = chr(($t4 >> 24) & 255);
do {
do {
do {
$t5 = $l4; if ($t5 < 0 || $t5 + 1 > $__astroCompiler_N) __oob($t5);
$l6 = ord($__astroCompiler_M[$t5]);
$l6 = ((($l6 > 29)) ? (($l6 + 4294967266) & 0xFFFFFFFF) : 26) & 255;
$t6 = ($l6 + 4294967274) & 0xFFFFFFFF;
if ($t6 === 0) { break 2; } elseif ($t6 === 1) { break 2; } elseif ($t6 === 2) { continue 4; } elseif ($t6 === 3) { break 2; } elseif ($t6 === 4) { continue 4; } elseif ($t6 === 5) { break 5; } else { break 1; }
} while (false);
$t7 = ($l6 !== 12);
if ($t7) { continue 3; }
$t8 = $l4 + 8; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$l6 = __mul32((unpack('V', $__astroCompiler_M, $t8)[1]), 20);
$t9 = $l4 + 4; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$l4 = unpack('V', $__astroCompiler_M, $t9)[1];
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t10 = ($l6 === 0);
if ($t10) { continue 4; }
$t11 = $l4 + 4; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$l5 = unpack('V', $__astroCompiler_M, $t11)[1];
$t12 = $l1 + 8; $t13 = $l5; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$__astroCompiler_M[$t12] = chr($t13 & 255); $__astroCompiler_M[$t12 + 1] = chr(($t13 >> 8) & 255); $__astroCompiler_M[$t12 + 2] = chr(($t13 >> 16) & 255); $__astroCompiler_M[$t12 + 3] = chr(($t13 >> 24) & 255);
$t14 = $l4 + 8; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$t15 = $l1 + 12; $t16 = ($l5 + (__mul32((unpack('V', $__astroCompiler_M, $t14)[1]), 28))) & 0xFFFFFFFF; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$__astroCompiler_M[$t15] = chr($t16 & 255); $__astroCompiler_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroCompiler_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroCompiler_M[$t15 + 3] = chr(($t16 >> 24) & 255);
$l6 = ($l6 + 4294967276) & 0xFFFFFFFF;
$l4 = ($l4 + 20) & 0xFFFFFFFF;
$t17 = C669::f669(($l1 + 8) & 0xFFFFFFFF);
$t18 = ($t17 === 0);
if ($t18) { continue 1; }
break 3;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t19 = $l4 + 8; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$l6 = __mul32((unpack('V', $__astroCompiler_M, $t19)[1]), 20);
$t20 = $l4 + 4; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$l4 = unpack('V', $__astroCompiler_M, $t20)[1];
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t21 = ($l6 === 0);
if ($t21) { continue 3; }
$t22 = $l4 + 4; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$l5 = unpack('V', $__astroCompiler_M, $t22)[1];
$t23 = $l1 + 8; $t24 = $l5; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$__astroCompiler_M[$t23] = chr($t24 & 255); $__astroCompiler_M[$t23 + 1] = chr(($t24 >> 8) & 255); $__astroCompiler_M[$t23 + 2] = chr(($t24 >> 16) & 255); $__astroCompiler_M[$t23 + 3] = chr(($t24 >> 24) & 255);
$t25 = $l4 + 8; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$t26 = $l1 + 12; $t27 = ($l5 + (__mul32((unpack('V', $__astroCompiler_M, $t25)[1]), 28))) & 0xFFFFFFFF; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$__astroCompiler_M[$t26] = chr($t27 & 255); $__astroCompiler_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroCompiler_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroCompiler_M[$t26 + 3] = chr(($t27 >> 24) & 255);
$l6 = ($l6 + 4294967276) & 0xFFFFFFFF;
$l4 = ($l4 + 20) & 0xFFFFFFFF;
$t28 = C669::f669(($l1 + 8) & 0xFFFFFFFF);
$t29 = ($t28 === 0);
if ($t29) { continue 1; }
break;
}
} while (false);
break;
}
$l5 = 1;
} while (false);
$__astroCompiler_G0 = ($l1 + 16) & 0xFFFFFFFF;
return $l5;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}

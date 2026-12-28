<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4487 {
public static function f4487($l0, $l1) {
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
$l2 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$l3 = ($l1 + 48) & 0xFFFFFFFF;
$l4 = 0;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l5 = $l4 ^ 1;
$l6 = 0;
do {
do {
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
do {
do {
$t0 = C3979::f3979($l3);
$l4 = $t0;
$t1 = ($l4 === 4294967295);
if ($t1) { break 1; }
$t2 = C7077::f7077($l4);
$t3 = $t2;
if ($t3) { break 3; }
$l7 = $l6 & 1;
$l6 = 0;
$t4 = $l7;
if ($t4) { continue 5; }
$t5 = ((int)(($l4 === 47))) & $l5;
if ($t5) { break 2; }
$l6 = 0;
$t6 = ($l4 + 4294967205) & 0xFFFFFFFF;
if ($t6 === 0) { break 7; } elseif ($t6 === 1) { break 4; } elseif ($t6 === 2) { break 6; } else { continue 5; }
} while (false);
$t7 = $l1 + 64; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$t8 = $l1 + 56; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$t9 = $l1 + 48; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$t10 = C4488::f4488(unpack('V', $__astroCompiler_M, $t7)[1], ((unpack('V', $__astroCompiler_M, $t8)[1]) - (unpack('V', $__astroCompiler_M, $t9)[1])) & 0xFFFFFFFF);
C3573::f3573(($l1 + 152) & 0xFFFFFFFF, $t10);
break 7;
} while (false);
$t11 = $l1 + 56; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$l5 = unpack('V', $__astroCompiler_M, $t11)[1];
break 8;
} while (false);
$t12 = $l1 + 64; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$t13 = $l1 + 56; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$t14 = $l1 + 48; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$t15 = C4488::f4488(unpack('V', $__astroCompiler_M, $t12)[1], ((unpack('V', $__astroCompiler_M, $t13)[1]) - (unpack('V', $__astroCompiler_M, $t14)[1])) & 0xFFFFFFFF);
C3573::f3573(($l1 + 152) & 0xFFFFFFFF, $t15);
break 5;
} while (false);
$l6 = 1;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l4 = 0;
continue 3;
} while (false);
$l4 = 1;
continue 2;
} while (false);
break;
}
$t16 = $l1 + 52; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$l5 = unpack('V', $__astroCompiler_M, $t16)[1];
$t17 = $l1 + 56; $t18 = $l5; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$__astroCompiler_M[$t17] = chr($t18 & 255); $__astroCompiler_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroCompiler_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroCompiler_M[$t17 + 3] = chr(($t18 >> 24) & 255);
} while (false);
$l8 = ($l1 + 152) & 0xFFFFFFFF;
$t19 = $l1 + 48; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$l9 = unpack('V', $__astroCompiler_M, $t19)[1];
$l7 = 0;
$l3 = 0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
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
do {
do {
$t20 = $l1 + 56; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$l4 = unpack('V', $__astroCompiler_M, $t20)[1];
$t21 = $l1 + 52; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$t22 = ($l4 === (unpack('V', $__astroCompiler_M, $t21)[1]));
if ($t22) { break 1; }
do {
$t23 = $l4; if ($t23 < 0 || $t23 + 1 > $__astroCompiler_N) __oob($t23);
$l6 = ord($__astroCompiler_M[$t23]);
$t24 = ($l6 === 36);
if ($t24) { break 1; }
$t25 = ($l6 === 95);
if ($t25) { break 1; }
$t26 = (((($l6 + 4294967248) & 0xFFFFFFFF) & 255) < 10);
if ($t26) { break 1; }
$t27 = ((((($l6 & 223) + 4294967231) & 0xFFFFFFFF) & 255) > 25);
if ($t27) { break 2; }
} while (false);
$t28 = C3776::f3776($l1);
$l4 = 1;
$t29 = ($l6 + 4294967196) & 0xFFFFFFFF;
if ($t29 === 0) { break 7; } elseif ($t29 === 1) { break 9; } elseif ($t29 === 2) { break 9; } elseif ($t29 === 3) { break 11; } elseif ($t29 === 4) { break 9; } elseif ($t29 === 5) { break 10; } elseif ($t29 === 6) { break 9; } elseif ($t29 === 7) { break 9; } elseif ($t29 === 8) { break 9; } elseif ($t29 === 9) { break 3; } else { break 2; }
} while (false);
$t30 = $l0 + 5; $t31 = $l3; if ($t30 < 0 || $t30 + 1 > $__astroCompiler_N) __oob($t30);
$__astroCompiler_M[$t30] = chr($t31 & 255);
$t32 = $l0 + 4; $t33 = $l7; if ($t32 < 0 || $t32 + 1 > $__astroCompiler_N) __oob($t32);
$__astroCompiler_M[$t32] = chr($t33 & 255);
$t34 = $l0; $t35 = (($l9 ^ 4294967295) + $l5) & 0xFFFFFFFF; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$__astroCompiler_M[$t34] = chr($t35 & 255); $__astroCompiler_M[$t34 + 1] = chr(($t35 >> 8) & 255); $__astroCompiler_M[$t34 + 2] = chr(($t35 >> 16) & 255); $__astroCompiler_M[$t34 + 3] = chr(($t35 >> 24) & 255);
$__astroCompiler_G0 = ($l2 + 32) & 0xFFFFFFFF;
return;
} while (false);
$t36 = ($l6 + 4294967181) & 0xFFFFFFFF;
if ($t36 === 0) { break 2; } elseif ($t36 === 1) { break 7; } elseif ($t36 === 2) { break 3; } elseif ($t36 === 3) { break 6; } elseif ($t36 === 4) { break 7; } elseif ($t36 === 5) { break 7; } elseif ($t36 === 6) { break 4; } else { break 7; }
} while (false);
$l4 = 4;
break 8;
} while (false);
$l4 = 8;
break 7;
} while (false);
$l4 = 16;
break 6;
} while (false);
$l4 = 32;
break 5;
} while (false);
$l4 = 64;
break 4;
} while (false);
$l4 = 128;
break 3;
} while (false);
C3980::f3980(($l2 + 8) & 0xFFFFFFFF, $l1);
$t37 = $l2 + 8; if ($t37 < 0 || $t37 + 4 > $__astroCompiler_N) __oob($t37);
$t38 = $l2 + 12; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
C7104::f7104($l2, unpack('V', $__astroCompiler_M, $t37)[1], unpack('V', $__astroCompiler_M, $t38)[1], 1);
$t39 = $l2; if ($t39 < 0 || $t39 + 4 > $__astroCompiler_N) __oob($t39);
$t40 = $l2 + 4; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
$t41 = C4489::f4489($l6, unpack('V', $__astroCompiler_M, $t39)[1], unpack('V', $__astroCompiler_M, $t40)[1]);
$l4 = $t41;
break 3;
} while (false);
$l4 = 2;
} while (false);
do {
$t42 = $l4 & $l7;
if ($t42) { break 1; }
$l7 = $l4 | $l7;
continue 3;
} while (false);
C3980::f3980(($l2 + 24) & 0xFFFFFFFF, $l1);
$t43 = $l2 + 24; if ($t43 < 0 || $t43 + 4 > $__astroCompiler_N) __oob($t43);
$t44 = $l2 + 28; if ($t44 < 0 || $t44 + 4 > $__astroCompiler_N) __oob($t44);
C7104::f7104(($l2 + 16) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t43)[1], unpack('V', $__astroCompiler_M, $t44)[1], 1);
$t45 = $l2 + 16; if ($t45 < 0 || $t45 + 4 > $__astroCompiler_N) __oob($t45);
$t46 = $l2 + 20; if ($t46 < 0 || $t46 + 4 > $__astroCompiler_N) __oob($t46);
$t47 = C4490::f4490($l6, unpack('V', $__astroCompiler_M, $t45)[1], unpack('V', $__astroCompiler_M, $t46)[1]);
$l4 = $t47;
} while (false);
C3573::f3573($l8, $l4);
$l3 = 1;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}

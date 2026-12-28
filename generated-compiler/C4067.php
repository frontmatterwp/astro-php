<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4067 {
public static function f4067($l0, $l1, $l2, $l3, $l4) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0.0;
$l5 = ($__astroCompiler_G0 - 48) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l5;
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
do {
do {
do {
$t0 = (($l3 & 255) + 4294967147) & 0xFFFFFFFF;
if ($t0 === 0) { break 2; } elseif ($t0 === 1) { break 1; } elseif ($t0 === 2) { break 3; } elseif ($t0 === 3) { break 4; } elseif ($t0 === 4) { break 5; } else { break 1; }
} while (false);
C11753::f11753(1113514, 40, 1131408);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t1 = $l4;
if ($t1) { break 1; }
$t2 = ($l2 > 19);
if ($t2) { break 5; }
$l6 = 0;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t3 = ($l2 === 0);
if ($t3) { break 2; }
$t4 = $l1; if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$l6 = __add64((__mul64($l6, 10)), ((ord($__astroCompiler_M[$t4])) & 15));
$l2 = ($l2 + 4294967295) & 0xFFFFFFFF;
$l1 = ($l1 + 1) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l8 = __u64tof($l6);
break 14;
} while (false);
$t5 = ($l2 > 19);
if ($t5) { break 5; }
$l6 = 0;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t6 = ($l2 === 0);
if ($t6) { break 2; }
$t7 = $l1; if ($t7 < 0 || $t7 + 1 > $__astroCompiler_N) __oob($t7);
$l7 = ord($__astroCompiler_M[$t7]);
$l6 = (($l7 === 95)) ? $l6 : (__add64((__mul64($l6, 10)), ($l7 & 15)));
$l2 = ($l2 + 4294967295) & 0xFFFFFFFF;
$l1 = ($l1 + 1) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l8 = __u64tof($l6);
break 13;
} while (false);
C3784::f3784(($l5 + 8) & 0xFFFFFFFF, $l1, $l2, 2, 1131344);
$t8 = $l5 + 12; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$l2 = unpack('V', $__astroCompiler_M, $t8)[1];
$t9 = $l5 + 8; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$l1 = unpack('V', $__astroCompiler_M, $t9)[1];
do {
$t10 = $l4;
if ($t10) { break 1; }
$t11 = ($l2 > 64);
if ($t11) { break 6; }
$l6 = 0;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t12 = ($l2 === 0);
if ($t12) { break 2; }
$t13 = $l1; if ($t13 < 0 || $t13 + 1 > $__astroCompiler_N) __oob($t13);
$l6 = ($l6 << (1 & 63)) | ((ord($__astroCompiler_M[$t13])) & 1);
$l2 = ($l2 + 4294967295) & 0xFFFFFFFF;
$l1 = ($l1 + 1) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l8 = __u64tof($l6);
break 13;
} while (false);
$t14 = ($l2 > 64);
if ($t14) { break 6; }
$l6 = 0;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t15 = ($l2 === 0);
if ($t15) { break 2; }
$t16 = $l1; if ($t16 < 0 || $t16 + 1 > $__astroCompiler_N) __oob($t16);
$l7 = ord($__astroCompiler_M[$t16]);
$l6 = (($l7 === 95)) ? $l6 : (($l6 << (1 & 63)) | ($l7 & 1));
$l2 = ($l2 + 4294967295) & 0xFFFFFFFF;
$l1 = ($l1 + 1) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l8 = __u64tof($l6);
break 12;
} while (false);
do {
$t17 = ($l2 > 1);
if ($t17) { break 1; }
C11779::f11779(1, $l2, 1131360);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t18 = $l1 + 1; if ($t18 < 0 || $t18 + 1 > $__astroCompiler_N) __oob($t18);
$t19 = (((ord($__astroCompiler_M[$t18])) | 32) === 111);
if ($t19) { break 9; }
C3784::f3784(($l5 + 16) & 0xFFFFFFFF, $l1, $l2, 1, 1131376);
$t20 = $l5 + 20; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$l2 = unpack('V', $__astroCompiler_M, $t20)[1];
$t21 = $l5 + 16; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$l1 = unpack('V', $__astroCompiler_M, $t21)[1];
break 10;
} while (false);
C3784::f3784(($l5 + 24) & 0xFFFFFFFF, $l1, $l2, 2, 1131392);
$t22 = $l5 + 28; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$l1 = unpack('V', $__astroCompiler_M, $t22)[1];
$t23 = $l5 + 24; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$l2 = unpack('V', $__astroCompiler_M, $t23)[1];
do {
$t24 = $l4;
if ($t24) { break 1; }
$t25 = ($l1 > 16);
if ($t25) { break 6; }
$l6 = 0;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t26 = ($l1 === 0);
if ($t26) { break 2; }
$t27 = $l2; if ($t27 < 0 || $t27 + 1 > $__astroCompiler_N) __oob($t27);
$l3 = ord($__astroCompiler_M[$t27]);
$l4 = $l3 & 15;
$l6 = ($l6 << (4 & 63)) | (((($l3 < 65)) ? $l4 : (($l4 + 9) & 0xFFFFFFFF)));
$l1 = ($l1 + 4294967295) & 0xFFFFFFFF;
$l2 = ($l2 + 1) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l8 = __u64tof($l6);
break 11;
} while (false);
$t28 = ($l1 > 16);
if ($t28) { break 6; }
$l3 = ($l2 + $l1) & 0xFFFFFFFF;
$l6 = 0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t29 = ($l2 === $l3);
if ($t29) { break 8; }
$t30 = $l2; if ($t30 < 0 || $t30 + 1 > $__astroCompiler_N) __oob($t30);
$l1 = ord($__astroCompiler_M[$t30]);
$l4 = ($l2 + 1) & 0xFFFFFFFF;
$l2 = $l4;
$t31 = ($l1 === 95);
if ($t31) { continue 1; }
$l2 = $l1 & 15;
$l6 = ($l6 << (4 & 63)) | (((($l1 < 65)) ? $l2 : (($l2 + 9) & 0xFFFFFFFF)));
$l2 = $l4;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t32 = C4653::f4653($l1, $l2);
$l8 = $t32;
break 9;
} while (false);
C3915::f3915(($l5 + 36) & 0xFFFFFFFF, $l1, $l2, 95, 1, 0);
C3367::f3367($l5, ($l5 + 36) & 0xFFFFFFFF);
$t33 = $l5; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$t34 = $l5 + 4; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$t35 = C4653::f4653(unpack('V', $__astroCompiler_M, $t33)[1], unpack('V', $__astroCompiler_M, $t34)[1]);
$l8 = $t35;
C3759::f3759(($l5 + 36) & 0xFFFFFFFF);
break 8;
} while (false);
$t36 = C4652::f4652($l1, $l2);
$l8 = $t36;
break 7;
} while (false);
$t37 = C4656::f4656($l1, $l2);
$l8 = $t37;
break 6;
} while (false);
$t38 = C4650::f4650($l2, $l1);
$l8 = $t38;
break 5;
} while (false);
$t39 = C4654::f4654($l2, $l1);
$l8 = $t39;
break 4;
} while (false);
$l8 = __u64tof($l6);
break 3;
} while (false);
$l2 = ($l2 + 4294967294) & 0xFFFFFFFF;
$l1 = ($l1 + 2) & 0xFFFFFFFF;
} while (false);
do {
do {
do {
$t40 = $l4;
if ($t40) { break 1; }
$t41 = ($l2 > 21);
if ($t41) { break 2; }
$l6 = 0;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t42 = ($l2 === 0);
if ($t42) { break 2; }
$t43 = $l1; if ($t43 < 0 || $t43 + 1 > $__astroCompiler_N) __oob($t43);
$l6 = ($l6 << (3 & 63)) | ((ord($__astroCompiler_M[$t43])) & 7);
$l2 = ($l2 + 4294967295) & 0xFFFFFFFF;
$l1 = ($l1 + 1) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l8 = __u64tof($l6);
break 4;
} while (false);
$t44 = ($l2 > 21);
if ($t44) { break 2; }
$l6 = 0;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t45 = ($l2 === 0);
if ($t45) { break 2; }
$t46 = $l1; if ($t46 < 0 || $t46 + 1 > $__astroCompiler_N) __oob($t46);
$l7 = ord($__astroCompiler_M[$t46]);
$l6 = (($l7 === 95)) ? $l6 : (($l6 << (3 & 63)) | ($l7 & 7));
$l2 = ($l2 + 4294967295) & 0xFFFFFFFF;
$l1 = ($l1 + 1) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l8 = __u64tof($l6);
break 3;
} while (false);
$t47 = C4651::f4651($l1, $l2);
$l8 = $t47;
break 2;
} while (false);
$t48 = C4655::f4655($l1, $l2);
$l8 = $t48;
} while (false);
$t49 = $l0; $t50 = 0; if ($t49 < 0 || $t49 + 4 > $__astroCompiler_N) __oob($t49);
$__astroCompiler_M[$t49] = chr($t50 & 255); $__astroCompiler_M[$t49 + 1] = chr(($t50 >> 8) & 255); $__astroCompiler_M[$t49 + 2] = chr(($t50 >> 16) & 255); $__astroCompiler_M[$t49 + 3] = chr(($t50 >> 24) & 255);
$t51 = $l0 + 8; $t52 = $l8; if ($t51 < 0 || $t51 + 8 > $__astroCompiler_N) __oob($t51);
__stb($__astroCompiler_M, $t51, pack('e', $t52));
$__astroCompiler_G0 = ($l5 + 48) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}

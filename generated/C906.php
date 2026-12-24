<?php
namespace AstroPHP\Internal\Generated;
final class C906 {
public static function f906($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l1 = ($__astroPHP_G0 - 80) & 0xFFFFFFFF;
$__astroPHP_G0 = $l1;
$t0 = $l0 + 308; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l2 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l0 + 304; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l3 = unpack('V', $__astroPHP_M, $t1)[1];
do {
do {
$t2 = $l0 + 548; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l0 = unpack('V', $__astroPHP_M, $t2)[1];
$t3 = ($l0 === 0);
if ($t3) { break 1; }
do {
do {
$t4 = ($l2 > $l0);
if ($t4) { break 1; }
$l4 = (int)(($l2 === $l0));
break 2;
} while (false);
$t5 = (($l3 + $l0) & 0xFFFFFFFF); if ($t5 < 0 || $t5 + 1 > $__astroPHP_N) __oob($t5);
$l4 = (int)((__s32((__s8_32(ord($__astroPHP_M[$t5])))) > __s32(4294967231)));
} while (false);
$t6 = $l4;
if ($t6) { break 1; }
$l3 = 0;
break 2;
} while (false);
$l2 = ($l2 - $l0) & 0xFFFFFFFF;
$l3 = ($l3 + $l0) & 0xFFFFFFFF;
} while (false);
$l0 = $l2;
do {
do {
$l2 = $l3;
$t7 = $l2;
if ($t7) { break 1; }
$l0 = 0;
break 2;
} while (false);
do {
$t8 = C1770::f1770($l2, $l0, 1079680, 3);
$t9 = $t8;
if ($t9) { break 1; }
$l0 = 0;
break 2;
} while (false);
do {
do {
$t10 = ($l0 > 3);
if ($t10) { break 1; }
$l3 = (int)(($l0 === 3));
break 2;
} while (false);
$t11 = $l2 + 3; if ($t11 < 0 || $t11 + 1 > $__astroPHP_N) __oob($t11);
$l3 = (int)((__s32((__s8_32(ord($__astroPHP_M[$t11])))) > __s32(4294967231)));
} while (false);
do {
do {
$t12 = ($l3 === 0);
if ($t12) { break 1; }
$l2 = ($l2 + 3) & 0xFFFFFFFF;
$l3 = ($l0 + 4294967293) & 0xFFFFFFFF;
$t13 = ($l3 > 3);
if ($t13) { break 2; }
$l0 = 0;
$t14 = ($l3 !== 3);
if ($t14) { break 3; }
$t15 = $l2; if ($t15 < 0 || $t15 + 2 > $__astroPHP_N) __oob($t15);
$t16 = (($l2 + 2) & 0xFFFFFFFF); if ($t16 < 0 || $t16 + 1 > $__astroPHP_N) __oob($t16);
$l0 = (int)(((((((ord($__astroPHP_M[$t15]) | (ord($__astroPHP_M[$t15 + 1]) << 8))) ^ 11565) | ((ord($__astroPHP_M[$t16])) ^ 62)) & 65535) === 0));
break 3;
} while (false);
C1898::f1898($l2, $l0, 3, $l0, 1079684);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1896::f1896(($l1 + 16) & 0xFFFFFFFF, $l2, $l3, 1079700, 3);
C136::f136(($l1 + 4) & 0xFFFFFFFF, ($l1 + 16) & 0xFFFFFFFF);
$t17 = $l1 + 4; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$l0 = unpack('V', $__astroPHP_M, $t17)[1];
} while (false);
$__astroPHP_G0 = ($l1 + 80) & 0xFFFFFFFF;
return $l0;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}

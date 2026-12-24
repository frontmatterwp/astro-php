<?php
namespace AstroPHP\Internal\Generated;
final class C841 {
public static function f841($l0) {
\AstroPHP\Internal\Budget::enter();
try {
$l1 = 0;
do {
do {
do {
$t0 = (__s32($l0) > __s32(8238));
if ($t0) { break 1; }
do {
$t1 = (__s32($l0) > __s32(159));
if ($t1) { break 1; }
do {
$t2 = ((($l0 + 4294967285) & 0xFFFFFFFF) >= 2);
if ($t2) { break 1; }
$s0 = 1;
return $s0;
} while (false);
$l1 = 1;
$t3 = ($l0 !== 133);
if ($t3) { break 3; }
break 4;
} while (false);
do {
$t4 = ($l0 !== 160);
if ($t4) { break 1; }
$s0 = 1;
return $s0;
} while (false);
$l1 = 1;
$t5 = ($l0 !== 5760);
if ($t5) { break 2; }
break 3;
} while (false);
do {
$t6 = (__s32($l0) > __s32(12287));
if ($t6) { break 1; }
do {
$t7 = ($l0 !== 8239);
if ($t7) { break 1; }
$s0 = 1;
return $s0;
} while (false);
$l1 = 1;
$t8 = ($l0 !== 8287);
if ($t8) { break 2; }
break 3;
} while (false);
do {
$t9 = ($l0 !== 12288);
if ($t9) { break 1; }
$s0 = 1;
return $s0;
} while (false);
$l1 = 1;
$t10 = ($l0 === 65279);
if ($t10) { break 2; }
} while (false);
$l1 = (int)(((($l0 + 4294959104) & 0xFFFFFFFF) < 12));
} while (false);
return $l1;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
